<?php



namespace Database\Seeders;

use Database\Seeders\Contracts\SeederInterface;
use PDO;

class CategorySeeder implements SeederInterface
{
    public function __construct(private readonly PDO $db) {}

    public function run(): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO categories (name, slug, description) VALUES (:name, :slug, :description)'
        );

        foreach ($this->data() as $category) {
            $stmt->execute($category);
            echo "  [Category] {$category['name']}\n";
        }
    }

    private function data(): array
    {
        return require __DIR__ . '/data/categories.php';
    }
}
