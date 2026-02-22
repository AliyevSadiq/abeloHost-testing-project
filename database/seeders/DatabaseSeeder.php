<?php



require_once dirname(__DIR__, 2) . '/vendor/autoload.php';
require_once dirname(__DIR__, 2) . '/bootstrap/app.php';

use App\Core\Database;
use Database\Seeders\Contracts\SeederInterface;
use Database\Seeders\CategorySeeder;
use Database\Seeders\PostSeeder;

$db = Database::getInstance();


echo "Clearing existing data...\n";
$db->exec('SET FOREIGN_KEY_CHECKS = 0');
$db->exec('TRUNCATE TABLE post_categories');
$db->exec('TRUNCATE TABLE posts');
$db->exec('TRUNCATE TABLE categories');
$db->exec('SET FOREIGN_KEY_CHECKS = 1');

$seeders = [
    CategorySeeder::class,
    PostSeeder::class,
];

foreach ($seeders as $seederClass) {
    echo "\nRunning {$seederClass}...\n";

    /** @var SeederInterface $seeder */
    $seeder = new $seederClass($db);
    $seeder->run();
}

echo "\nDatabase seeded successfully.\n";
