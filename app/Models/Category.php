<?php



namespace App\Models;

class Category
{
    public int $id;
    public string $name;
    public string $slug;
    public string $description;
    public string $created_at;
    public string $updated_at;

    /** @var Post[] */
    public array $posts = [];

    public int $post_count = 0;

    public static function fromArray(array $data): self
    {
        $category = new self();
        $category->id = (int) $data['id'];
        $category->name = $data['name'];
        $category->slug = $data['slug'];
        $category->description = $data['description'] ?? '';
        $category->created_at = $data['created_at'] ?? '';
        $category->updated_at = $data['updated_at'] ?? '';
        $category->post_count = (int) ($data['post_count'] ?? 0);

        return $category;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'post_count' => $this->post_count,
            'posts' => array_map(fn(Post $p) => $p->toArray(), $this->posts),
        ];
    }
}
