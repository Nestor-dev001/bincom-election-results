<?php
class ElectionRepository
{
    public function __construct(private PDO $db) {}

    public function pollingUnits(): array
    {
        $sql = "SELECT pu.uniqueid, pu.polling_unit_number, pu.polling_unit_name,
                       l.lga_name, w.ward_name
                FROM polling_unit pu
                INNER JOIN lga l ON l.lga_id = pu.lga_id
                LEFT JOIN ward w ON w.ward_id = pu.ward_id AND w.lga_id = pu.lga_id
                WHERE l.state_id = 25
                ORDER BY l.lga_name, pu.polling_unit_number, pu.uniqueid";
        return $this->db->query($sql)->fetchAll();
    }

    public function pollingUnitResults(int $uniqueId): array
    {
        $unitSql = "SELECT pu.uniqueid, pu.polling_unit_number, pu.polling_unit_name,
                           pu.polling_unit_description, l.lga_name, w.ward_name
                    FROM polling_unit pu
                    INNER JOIN lga l ON l.lga_id = pu.lga_id
                    LEFT JOIN ward w ON w.ward_id = pu.ward_id AND w.lga_id = pu.lga_id
                    WHERE pu.uniqueid = :id AND l.state_id = 25
                    LIMIT 1";
        $stmt = $this->db->prepare($unitSql);
        $stmt->execute(['id' => $uniqueId]);
        $unit = $stmt->fetch();

        if (!$unit) {
            return ['unit' => null, 'results' => []];
        }

        $resultSql = "SELECT party_abbreviation, SUM(party_score) AS party_score
                      FROM announced_pu_results
                      WHERE polling_unit_uniqueid = :id
                      GROUP BY party_abbreviation
                      ORDER BY party_abbreviation";
        $stmt = $this->db->prepare($resultSql);
        $stmt->execute(['id' => (string) $uniqueId]);

        return ['unit' => $unit, 'results' => $stmt->fetchAll()];
    }

    public function lgas(): array
    {
        $stmt = $this->db->query(
            "SELECT lga_id, lga_name FROM lga WHERE state_id = 25 ORDER BY lga_name"
        );
        return $stmt->fetchAll();
    }

    public function lgaTotals(int $lgaId): array
    {
        $lgaStmt = $this->db->prepare(
            "SELECT lga_id, lga_name FROM lga WHERE lga_id = :id AND state_id = 25 LIMIT 1"
        );
        $lgaStmt->execute(['id' => $lgaId]);
        $lga = $lgaStmt->fetch();

        if (!$lga) {
            return ['lga' => null, 'results' => [], 'unit_count' => 0];
        }

        // Deliberately aggregate polling-unit records; announced_lga_results is not used.
        $sql = "SELECT apr.party_abbreviation, SUM(apr.party_score) AS total_score
                FROM announced_pu_results apr
                INNER JOIN polling_unit pu
                    ON apr.polling_unit_uniqueid = CAST(pu.uniqueid AS CHAR)
                WHERE pu.lga_id = :lga_id
                GROUP BY apr.party_abbreviation
                ORDER BY total_score DESC, apr.party_abbreviation";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['lga_id' => $lgaId]);
        $results = $stmt->fetchAll();

        $countStmt = $this->db->prepare(
            "SELECT COUNT(*) FROM polling_unit WHERE lga_id = :id"
        );
        $countStmt->execute(['id' => $lgaId]);

        return ['lga' => $lga, 'results' => $results, 'unit_count' => (int) $countStmt->fetchColumn()];
    }

    public function wardsForLga(int $lgaId): array
    {
        $stmt = $this->db->prepare(
            "SELECT uniqueid, ward_id, ward_name
             FROM ward WHERE lga_id = :id ORDER BY ward_name"
        );
        $stmt->execute(['id' => $lgaId]);
        return $stmt->fetchAll();
    }

    public function parties(): array
    {
        return $this->db->query(
            "SELECT partyid, partyname FROM party ORDER BY partyname"
        )->fetchAll();
    }

    public function savePollingUnit(array $unit, array $scores): int
    {
        $this->db->beginTransaction();

        try {
            $insertUnit = $this->db->prepare(
                "INSERT INTO polling_unit
                    (polling_unit_id, ward_id, lga_id, uniquewardid,
                     polling_unit_number, polling_unit_name, polling_unit_description,
                     entered_by_user, date_entered, user_ip_address)
                 VALUES
                    (:unit_id, :ward_id, :lga_id, :ward_uniqueid,
                     :unit_number, :unit_name, :description,
                     :entered_by, NOW(), :ip)"
            );

            $insertUnit->execute([
                'unit_id' => $unit['polling_unit_id'],
                'ward_id' => $unit['ward_id'],
                'lga_id' => $unit['lga_id'],
                'ward_uniqueid' => $unit['ward_uniqueid'],
                'unit_number' => $unit['polling_unit_number'],
                'unit_name' => $unit['polling_unit_name'],
                'description' => $unit['polling_unit_description'],
                'entered_by' => 'Assessment App',
                'ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            ]);

            $newUniqueId = (int) $this->db->lastInsertId();
            $insertResult = $this->db->prepare(
                "INSERT INTO announced_pu_results
                    (polling_unit_uniqueid, party_abbreviation, party_score,
                     entered_by_user, date_entered, user_ip_address)
                 VALUES (:unit_id, :party, :score, :entered_by, NOW(), :ip)"
            );

            foreach ($scores as $party => $score) {
                $insertResult->execute([
                    'unit_id' => (string) $newUniqueId,
                    'party' => $party,
                    'score' => $score,
                    'entered_by' => 'Assessment App',
                    'ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                ]);
            }

            $this->db->commit();
            return $newUniqueId;
        } catch (Throwable $error) {
            $this->db->rollBack();
            throw $error;
        }
    }
}
