
<?php
require_once __DIR__ . '/database.php';

try {
    $database = new Database();
    $connection = $database->connect();

    echo "SUCCESS: PostgreSQL database connected!";
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage();
}
