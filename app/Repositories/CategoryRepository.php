<?php



namespace App\Repositories;

use App\Models\Category;

class CategoryRepository extends BaseRepository
{
    
    public function getAll(int $postsPerCategory = 3): array
    {
        $sql = "SELECT c.id, c.name, c.slug, c.description, COUNT(DISTINCT pc.post_id) AS post_count
            FROM categories c
            INNER JOIN post_categories pc ON c.id = pc.category_id
            INNER JOIN posts p ON p.id = pc.post_id
            GROUP BY c.id
            ORDER BY c.name ASC";

        $stmt = $this->db->query($sql);
        $rows = $stmt->fetchAll();

        $categories = [];
        foreach ($rows as $row) {
            $category = Category::fromArray($row);
            $category->posts = $this->latestByCategory($category->id, $postsPerCategory);
            $categories[] = $category;
        }

        return $categories;
    }

    public function getBySlug(string $slug): ?Category
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM categories WHERE slug = :slug LIMIT 1'
        );
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();

        return $row ? Category::fromArray($row) : null;
    }

   
    private function latestByCategory(int $categoryId, int $limit): array
    {
        $sql = "SELECT p.* FROM posts p
            INNER JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id = :category_id
            ORDER BY p.published_at DESC
            LIMIT :limit";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':category_id', $categoryId, \PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return array_map(
            fn(array $row) => \App\Models\Post::fromArray($row),
            $stmt->fetchAll()
        );
    }
}
