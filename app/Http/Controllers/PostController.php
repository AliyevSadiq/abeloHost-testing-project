<?php



namespace App\Http\Controllers;

use App\Services\PostService;

class PostController extends BaseController
{
    public function __construct(
        private readonly PostService $postService = new PostService()
    ) {
        parent::__construct();
    }

    public function show(string $slug): void
    {
        $post = $this->postService->getBySlug($slug);

        if (!$post) {
            $this->abort(404);
        }

        $categoryIds = array_column($post['categories'], 'id');
        $similarPosts = $this->postService->getSimilar($post['id'], $categoryIds);

        $this->render('post/show.tpl', [
            'post' => $post,
            'similar_posts' => $similarPosts,
            'page_title' => $post['title'],
        ]);
    }
}
