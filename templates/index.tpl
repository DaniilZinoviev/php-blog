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
    {foreach $blocks as $block}
      <h2>#{$block.category.name}</h2>

      <div>
        {foreach $block.posts as $post}
        <article>
          <h3>{$post.name}</h3>

          <p>{$post.description}</p>
        </article>
        {/foreach}
      </div>

      <div>
        <button>Все статьи</button>
      </div>
    {/foreach}
  </main>
</body>

</html>