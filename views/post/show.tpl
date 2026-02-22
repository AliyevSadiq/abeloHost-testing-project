{include file="layouts/header.tpl"}

<article class="post-single">

    {* Post header *}
    <header class="post-header">
        {if $post.categories}
            <div class="post-categories">
                {foreach $post.categories as $cat}
                    <a href="{$APP_URL}/category/{$cat.slug}" class="post-category-tag">
                        {$cat.name|escape}
                    </a>
                {/foreach}
            </div>
        {/if}

        <h1 class="post-title">{$post.title|escape}</h1>

        <div class="post-meta">
            <time class="post-date" datetime="{$post.published_at}">
                {$post.formatted_date}
            </time>
            <span class="post-views">{$post.views} views</span>
        </div>
    </header>

    {* Featured image *}
    {if $post.image}
        <div class="post-image-wrap">
            <img
                src="{$post.image}"
                alt="{$post.title|escape}"
                class="post-image"
            >
        </div>
    {/if}

    {* Description / lead *}
    {if $post.description}
        <p class="post-description">{$post.description|escape}</p>
    {/if}

    {* Full content *}
    <div class="post-content">
        {$post.content}
    </div>

</article>

{* Similar articles *}
{if $similar_posts}
    <section class="similar-posts">
        <div class="category-header">
            <h2 class="category-title">Similar Articles</h2>
        </div>

        <div class="articles-grid">
            {foreach $similar_posts as $post}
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
                            <p class="card-excerpt">{$post.description|escape|truncate:100:'...'}</p>
                        {/if}

                        <a href="{$APP_URL}/post/{$post.slug}" class="card-link">
                            Continue Reading
                        </a>
                    </div>
                </article>
            {/foreach}
        </div>
    </section>
{/if}

{include file="layouts/footer.tpl"}
