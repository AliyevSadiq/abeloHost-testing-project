<?php



namespace App\Http\Controllers;

use App\Services\CategoryService;
use App\Services\PostService;

class CategoryController extends BaseController
{
    public function __construct(
        private readonly CategoryService $categoryService = new CategoryService(),
        private readonly PostService     $postService     = new PostService()
    ) {
        parent::__construct();
    }

    public function show(string $slug): void
    {
        $category = $this->categoryService->getBySlug($slug);

        if (!$category) {
            $this->abort(404);
        }

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $sort = in_array($_GET['sort'] ?? '', ['date', 'views']) ? $_GET['sort'] : 'date';

        $result = $this->postService->getByCategory($category['id'], $page, $sort);

        $totalPages = (int) ceil($result['total'] / $result['per_page']);

        $this->render('category/show.tpl', [
            'category' => $category,
            'posts' => $result['posts'],
            'total' => $result['total'],
            'page' => $page,
            'total_pages' => $totalPages,
            'sort' => $sort,
            'page_title' => $category['name'],
        ]);
    }
}
