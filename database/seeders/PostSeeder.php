<?php



namespace Database\Seeders;

use Database\Seeders\Contracts\SeederInterface;
use PDO;

class PostSeeder implements SeederInterface
{
    public function __construct(private readonly PDO $db) {}

    public function run(): void
    {
        $categoryIds = $this->loadCategoryIds();

        $insertPost = $this->db->prepare(
            'INSERT INTO posts (title, slug, description, content, image, views, published_at)
             VALUES (:title, :slug, :description, :content, :image, :views, :published_at)'
        );

        $insertPivot = $this->db->prepare(
            'INSERT INTO post_categories (post_id, category_id) VALUES (:post_id, :category_id)'
        );

        foreach ($this->data() as $post) {
            $categorySlugs = $post['categories'];
            unset($post['categories']);

            $insertPost->execute($post);
            $postId = (int) $this->db->lastInsertId();

            foreach ($categorySlugs as $slug) {
                if (isset($categoryIds[$slug])) {
                    $insertPivot->execute([
                        'post_id'     => $postId,
                        'category_id' => $categoryIds[$slug],
                    ]);
                }
            }

            echo "  [Post] {$post['title']}\n";
        }
    }

   
    private function loadCategoryIds(): array
    {
        $rows = $this->db->query('SELECT id, slug FROM categories')->fetchAll();

        return array_column($rows, 'id', 'slug');
    }

    private function data(): array
    {
        return require __DIR__ . '/data/posts.php';
    }
}
