<?php
declare(strict_types=1);

session_start();
require __DIR__ . '/../app/helpers.php';
require __DIR__ . '/../app/Database.php';
require __DIR__ . '/../app/Models/ElectionRepository.php';
require __DIR__ . '/../app/Controllers/ElectionController.php';

try {
    $controller = new ElectionController();
    $page = $_GET['page'] ?? 'home';

    switch ($page) {
        case 'lga':
            $controller->lgaResults();
            break;
        case 'create':
            $controller->create();
            break;
        case 'wards':
            $controller->wards();
            break;
        case 'store':
            $controller->store();
            break;
        default:
            $controller->index();
            break;
    }
} catch (PDOException $error) {
    http_response_code(500);
    error_log($error->getMessage());
    echo '<!doctype html><html><head><meta charset="utf-8"><title>Database connection</title><link rel="stylesheet" href="assets/app.css"></head><body><main class="container main"><div class="notice warning"><h2>Could not connect to the database</h2><p>Check that MySQL is running and that the database settings in <code>config/database.php</code> match your WAMP setup.</p><p>Database name: <strong>bincomphptest</strong></p></div></main></body></html>';
}
