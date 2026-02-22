<?php



namespace App\Models;

class Post
{
    public int $id;
    public string $title;
    public string $slug;
    public string $description;
    public string $content;
    public string $image;
    public int $views;
    public string $published_at;
    public string $created_at;
    public string $updated_at;

    /** @var Category[] */
    public array $categories = [];

    public static function fromArray(array $data): self
    {
        $post = new self();
        $post->id = (int) $data['id'];
        $post->title = $data['title'];
        $post->slug = $data['slug'];
        $post->description = $data['description'] ?? '';
        $post->content = $data['content'] ?? '';
        $post->image = $data['image'] ?? '';
        $post->views = (int) ($data['views'] ?? 0);
        $post->published_at = $data['published_at'] ?? '';
        $post->created_at = $data['created_at'] ?? '';
        $post->updated_at = $data['updated_at'] ?? '';

        return $post;
    }

    public function formattedDate(string $format = 'F j, Y'): string
    {
        if (empty($this->published_at)) {
            return '';
        }
        return date($format, strtotime($this->published_at));
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'content' => $this->content,
            'image' => $this->image,
            'views' => $this->views,
            'published_at' => $this->published_at,
            'formatted_date' => $this->formattedDate(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'categories' => array_map(fn(Category $c) => $c->toArray(), $this->categories),
        ];
    }
}
