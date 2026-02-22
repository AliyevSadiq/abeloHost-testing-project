<?php



namespace App\Services;

use App\Repositories\PostRepository;

class PostService
{
    private PostRepository $postRepository;

    public function __construct()
    {
        $this->postRepository = new PostRepository();
    }

    
    public function getByCategory(int $categoryId, int $page, string $sort): array
    {
        $result = $this->postRepository->paginate($categoryId, $page, $sort);

        return [
            'posts' => array_map(fn($p) => $p->toArray(), $result['posts']),
            'total' => $result['total'],
            'per_page' => $result['per_page'],
        ];
    }

   
    public function getBySlug(string $slug): ?array
    {
        $post = $this->postRepository->getBySlug($slug);

        if (!$post) {
            return null;
        }

        $this->postRepository->addView($post->id);
        $post->views++;

        return $post->toArray();
    }

    
    public function getSimilar(int $postId, array $categoryIds): array
    {
        $similar = $this->postRepository->getSimilar($postId, $categoryIds, 3);

        return array_map(fn($p) => $p->toArray(), $similar);
    }
}
