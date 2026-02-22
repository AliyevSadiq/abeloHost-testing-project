<?php



namespace App\Services;

use App\Repositories\CategoryRepository;

class CategoryService
{
    public function __construct(
        private readonly CategoryRepository $categoryRepository = new CategoryRepository()
    ) {}

    
    public function getAllWithPosts(): array
    {
        $categories = $this->categoryRepository->getAll(3);

        return array_map(fn($cat) => $cat->toArray(), $categories);
    }

    public function getBySlug(string $slug): ?array
    {
        $category = $this->categoryRepository->getBySlug($slug);
        return $category ? $category->toArray() : null;
    }
}
