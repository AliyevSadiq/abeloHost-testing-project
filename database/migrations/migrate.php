<?php



require_once dirname(__DIR__, 2) . '/vendor/autoload.php';
require_once dirname(__DIR__, 2) . '/bootstrap/app.php';

use App\Core\Database;

$pdo = Database::getInstance();

$files = glob(__DIR__ . '/sql/*.sql');
sort($files);

foreach ($files as $file) {
    $name = basename($file);
    try {
        $pdo->exec(file_get_contents($file));
        echo "Migrated: {$name}\n";
    } catch (\PDOException $e) {
        echo "Failed:   {$name} — " . $e->getMessage() . "\n";
        exit(1);
    }
}

echo "\nAll migrations ran successfully.\n";
