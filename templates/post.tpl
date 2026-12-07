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

    <article>
      <h2>{$post.name}</h2>

      {if $post.image}
        <p>
          <img src="{$post.image}" />
        </p>
      {/if}
      <p>{$post.description}</p>
      <p>{$post.content|raw}</p>
      <p>Просмотров: {$post.views}</p>
      <p>Опубликовано {$post.published_at|date_format:"%d.%m.%Y"} в {$post.published_at|date_format:"%H:%m"}</p>
    </article>

    <hr />
    <div>
      <h3>Похожие статьи</h4>

      {if $related|count === 0}
        <p>Похожих статей не найдено</p>
      {/if}

      {foreach $related as $relatedPost}
        <h4>{$relatedPost.name}</h6>

        <p>{$relatedPost.description}</p>
      {/foreach}
    </div>
  </main>
</body>

</html>