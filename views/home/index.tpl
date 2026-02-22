{include file="layouts/header.tpl"}

{if empty($categories)}
    <div class="empty-state">
        <p>No categories with posts found.</p>
    </div>
{else}
    {foreach $categories as $category}
        <section class="category-section">

            <div class="category-header">
                <h2 class="category-title">{$category.name}</h2>
                <a href="{$APP_URL}/category/{$category.slug}" class="view-all">
                    All articles &rarr;
                </a>
            </div>

            {if empty($category.posts)}
                <p class="no-posts">No posts in this category yet.</p>
            {else}
                <div class="articles-grid">
                    {foreach $category.posts as $post}
                        <article class="article-card">
                            {if $post.image}
                                <a href="{$APP_URL}/post/{$post.slug}" class="card-image-link">
                                    <img
                                        src="{$post.image}"
                                        alt="{$post.title|escape}"
                                        class="card-image"
                                        loading="lazy"
                                    >
                                </a>
                            {/if}

                            <div class="card-body">
                                <h3 class="card-title">
                                    <a href="{$APP_URL}/post/{$post.slug}">{$post.title|escape}</a>
                                </h3>

                                <p class="card-meta">
                                    <time datetime="{$post.published_at}">{$post.formatted_date}</time>
                                    &bull;
                                    <span>{$post.views} views</span>
                                </p>

                                {if $post.description}
                                    <p class="card-excerpt">{$post.description|escape|truncate:120:'...'}</p>
                                {/if}

                                <a href="{$APP_URL}/post/{$post.slug}" class="card-link">
                                    Continue Reading
                                </a>
                            </div>
                        </article>
                    {/foreach}
                </div>
            {/if}

        </section>
    {/foreach}
{/if}

{include file="layouts/footer.tpl"}
