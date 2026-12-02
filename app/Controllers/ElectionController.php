<?php
class ElectionController
{
    private ElectionRepository $elections;

    public function __construct()
    {
        $this->elections = new ElectionRepository(Database::connection());
    }

    public function index(): void
    {
        $units = $this->elections->pollingUnits();
        $selectedId = filter_input(INPUT_GET, 'unit', FILTER_VALIDATE_INT) ?: 0;
        $data = $selectedId ? $this->elections->pollingUnitResults($selectedId) : ['unit' => null, 'results' => []];
        $this->render('home', compact('units', 'selectedId', 'data'));
    }

    public function lgaResults(): void
    {
        $lgas = $this->elections->lgas();
        $selectedLga = filter_input(INPUT_GET, 'lga', FILTER_VALIDATE_INT) ?: 0;
        $data = $selectedLga ? $this->elections->lgaTotals($selectedLga) : ['lga' => null, 'results' => [], 'unit_count' => 0];
        $this->render('lga-results', compact('lgas', 'selectedLga', 'data'));
    }

    public function create(): void
    {
        $lgas = $this->elections->lgas();
        $parties = $this->elections->parties();
        $selectedLga = filter_input(INPUT_GET, 'lga', FILTER_VALIDATE_INT) ?: 0;
        $wards = $selectedLga ? $this->elections->wardsForLga($selectedLga) : [];
        $this->render('create-unit', compact('lgas', 'parties', 'wards', 'selectedLga'));
    }

    public function wards(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        $lgaId = filter_input(INPUT_GET, 'lga', FILTER_VALIDATE_INT) ?: 0;
        echo json_encode($lgaId ? $this->elections->wardsForLga($lgaId) : []);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_is_valid($_POST['_token'] ?? '')) {
            http_response_code(419);
            exit('Your session expired. Please go back and try again.');
        }

        $lgaId = filter_input(INPUT_POST, 'lga_id', FILTER_VALIDATE_INT) ?: 0;
        $wardUniqueId = filter_input(INPUT_POST, 'ward_uniqueid', FILTER_VALIDATE_INT) ?: 0;
        $unitNumber = trim($_POST['polling_unit_number'] ?? '');
        $unitName = trim($_POST['polling_unit_name'] ?? '');
        $description = trim($_POST['polling_unit_description'] ?? '');
        $unitId = filter_input(INPUT_POST, 'polling_unit_id', FILTER_VALIDATE_INT);
        $scoreInput = $_POST['scores'] ?? [];

        $errors = [];
        if (!$lgaId || !$wardUniqueId) $errors[] = 'Choose a local government and ward.';
        if ($unitNumber === '') $errors[] = 'Enter the polling-unit number.';
        if ($unitName === '') $errors[] = 'Enter the polling-unit name.';
        if ($unitId === false || $unitId === null || $unitId < 0) $errors[] = 'Enter a valid polling-unit ID.';

        $wards = $this->elections->wardsForLga($lgaId);
        $ward = null;
        foreach ($wards as $item) {
            if ((int) $item['uniqueid'] === $wardUniqueId) {
                $ward = $item;
                break;
            }
        }
        if (!$ward) $errors[] = 'The selected ward does not belong to that local government.';

        $parties = $this->elections->parties();
        $scores = [];
        foreach ($parties as $party) {
            $code = $party['partyid'];
            $raw = $scoreInput[$code] ?? '';
            if ($raw === '' || filter_var($raw, FILTER_VALIDATE_INT) === false || (int) $raw < 0) {
                $errors[] = "Enter a non-negative whole-number score for {$code}.";
            } else {
                $scores[$code] = (int) $raw;
            }
        }

        if ($errors) {
            $_SESSION['form_errors'] = $errors;
            $_SESSION['old_input'] = $_POST;
            header('Location: ?page=create');
            exit;
        }

        try {
            $newId = $this->elections->savePollingUnit([
                'polling_unit_id' => (int) $unitId,
                'ward_id' => (int) $ward['ward_id'],
                'lga_id' => (int) $lgaId,
                'ward_uniqueid' => (int) $ward['uniqueid'],
                'polling_unit_number' => $unitNumber,
                'polling_unit_name' => $unitName,
                'polling_unit_description' => $description,
            ], $scores);

            $_SESSION['flash'] = "Polling unit and party results saved successfully (record #{$newId}).";
            header('Location: ?page=create');
            exit;
        } catch (Throwable $error) {
            error_log($error->getMessage());
            $_SESSION['form_errors'] = ['The record could not be saved. Check the database connection and try again.'];
            $_SESSION['old_input'] = $_POST;
            header('Location: ?page=create');
            exit;
        }
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        require __DIR__ . '/../Views/' . $view . '.php';
    }
}
