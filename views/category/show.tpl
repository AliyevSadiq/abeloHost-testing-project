{include file="layouts/header.tpl"}

<div class="page-header">
    <h1 class="page-title">{$category.name|escape}</h1>
    {if $category.description}
        <p class="page-description">{$category.description|escape}</p>
    {/if}
</div>

{* Sort controls *}
<div class="sort-bar">
    <span class="sort-label">Sort by:</span>

    <a href="?sort=date{if $page > 1}&page={$page}{/if}"
       class="sort-link {if $sort === 'date'}active{/if}">
        Publication date
    </a>

    <a href="?sort=views{if $page > 1}&page={$page}{/if}"
       class="sort-link {if $sort === 'views'}active{/if}">
        Views
    </a>

    <span class="sort-total">{$total} article{if $total !== 1}s{/if}</span>
</div>

{* Articles grid *}
{if empty($posts)}
    <div class="empty-state">
        <p>No articles found in this category.</p>
    </div>
{else}
    <div class="articles-grid">
        {foreach $posts as $post}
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

    {* Pagination *}
    {if $total_pages > 1}
        <nav class="pagination" aria-label="Page navigation">
            {if $page > 1}
                <a href="?sort={$sort}&page={$page - 1}" class="pagination-link pagination-prev">
                    &larr; Previous
                </a>
            {/if}

            {section name=p loop=$total_pages}
                {assign var="p_num" value=$smarty.section.p.index + 1}
                <a href="?sort={$sort}&page={$p_num}"
                   class="pagination-link {if $p_num === $page}active{/if}">
                    {$p_num}
                </a>
            {/section}

            {if $page < $total_pages}
                <a href="?sort={$sort}&page={$page + 1}" class="pagination-link pagination-next">
                    Next &rarr;
                </a>
            {/if}
        </nav>
    {/if}

{/if}

{include file="layouts/footer.tpl"}
