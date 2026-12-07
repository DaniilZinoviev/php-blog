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
    <h2>#{$category.name}</h2>

    <p>
      {$category.description}
    </p>

    <div>
      Сортировка:
      <a href="?sort=date&page=1">по дате</a>
      <a href="?sort=views&page=1">по просмотрам</a>
    </div>
    <div>
      {foreach $posts as $post}
        <article>
          <h3>{$post.name}</h3>

          <p>{$post.description}</p>
        </article>
      {/foreach}
    </div>

    {if $pagesCount > 1}
      <nav>
        {for $i=1 to $pagesCount}
          {if $i === $page}
            <span>{$i}</span>
          {else}
            <a href="?sort={$sort}&page={$i}">{$i}</a>
          {/if}
        {/for}
      </nav>
    {/if}

  </main>
</body>

</html>