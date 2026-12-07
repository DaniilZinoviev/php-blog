<!doctype html>
<html lang="ru">

<head>
  <meta charset="utf-8">
  <title>{$title}</title>
</head>

<body>

  <main>
    <h1>{$title}</h1>
    <hr />

    {if $blocks|count === 0}
      <p>Блог пока ещё не имеет категорий</p>
    {/if}

    {foreach $blocks as $block}
      <h2>#{$block.category.name}</h2>

      <div>
        <a href="./category/{$block.category.slug}">Все статьи</a>
      </div>

      <div>
        {foreach $block.posts as $post}
          <article>
            <h3>
            <a href="/post/{$post.slug}">{$post.name}</a>
            </h3>

            <p>{$post.description}</p>
          </article>
        {/foreach}
      </div>

    {/foreach}
  </main>
</body>

</html>