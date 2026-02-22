<?php



namespace App\Repositories;

use App\Models\Post;
use App\Models\Category;

class PostRepository extends BaseRepository
{
    private const PER_PAGE = 6;

   
    public function paginate(int $categoryId, int $page = 1, string $sort = 'date'): array
    {
        $offset = ($page - 1) * self::PER_PAGE;
        $orderBy = $sort === 'views' ? 'p.views DESC' : 'p.published_at DESC';

        $countSql = "SELECT COUNT(*) AS total FROM posts p
            INNER JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id = :category_id";

        $stmt = $this->db->prepare($countSql);
        $stmt->execute(['category_id' => $categoryId]);
        $total = (int) $stmt->fetchColumn();

        $sql = "SELECT p.* FROM posts p
            INNER JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id = :category_id
            ORDER BY {$orderBy}
            LIMIT :limit OFFSET :offset";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':category_id', $categoryId, \PDO::PARAM_INT);
        $stmt->bindValue(':limit', self::PER_PAGE, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();

        $posts = array_map(
            fn(array $row) => $this->loadCategories(Post::fromArray($row)),
            $stmt->fetchAll()
        );

        return [
            'posts' => $posts,
            'total' => $total,
            'per_page' => self::PER_PAGE,
        ];
    }

    public function getBySlug(string $slug): ?Post
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM posts WHERE slug = :slug LIMIT 1'
        );
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        $post = Post::fromArray($row);
        return $this->loadCategories($post);
    }

    
    public function addView(int $id): void
    {
        $this->db->prepare('UPDATE posts SET views = views + 1 WHERE id = :id')
                 ->execute(['id' => $id]);
    }

    
    public function getSimilar(int $postId, array $categoryIds, int $limit = 3): array
    {
        if (empty($categoryIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));

        $sql = "
            SELECT DISTINCT p.*
            FROM posts p
            INNER JOIN post_categories pc ON p.id = pc.post_id
            WHERE pc.category_id IN ({$placeholders})
              AND p.id != ?
            ORDER BY p.published_at DESC
            LIMIT {$limit}
        ";

        $params = [...$categoryIds, $postId];
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return array_map(
            fn(array $row) => Post::fromArray($row),
            $stmt->fetchAll()
        );
    }

    private function loadCategories(Post $post): Post
    {
        $sql = "
            SELECT c.*
            FROM categories c
            INNER JOIN post_categories pc ON c.id = pc.category_id
            WHERE pc.post_id = :post_id
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['post_id' => $post->id]);

        $post->categories = array_map(
            fn(array $row) => Category::fromArray($row),
            $stmt->fetchAll()
        );

        return $post;
    }
}
