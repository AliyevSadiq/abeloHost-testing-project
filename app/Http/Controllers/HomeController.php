<?php



namespace App\Http\Controllers;

use App\Services\CategoryService;

class HomeController extends BaseController
{
    private CategoryService $categoryService;

    public function __construct()
    {
        parent::__construct();
        $this->categoryService = new CategoryService();
    }

    public function index(): void
    {
        $categories = $this->categoryService->getAllWithPosts();

        $this->render('home/index.tpl', [
            'categories' => $categories,
            'page_title' => 'Home',
        ]);
    }
}
