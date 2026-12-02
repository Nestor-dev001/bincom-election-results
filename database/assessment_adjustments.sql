-- The supplied party table includes LABOUR (6 characters), while the
-- original results column is CHAR(4). Widen the results column so every
-- party listed in the supplied party table can be saved without truncation.
ALTER TABLE announced_pu_results
    MODIFY party_abbreviation VARCHAR(11) NOT NULL;
