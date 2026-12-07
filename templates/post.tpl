{extends file="partials/layout.tpl"}

{block name=content}
  <p><a href="/">На главную</a></p>

  <article class="article">
    <h2>{$post.name}</h2>
    <small class="card__meta">
      Опубликовано {$post.published_at|date_format:"%d.%m.%Y"} в {$post.published_at|date_format:"%H:%m"} · 👁
      {$post.views}
    </small>

    {if $post.image}
      <img src="{$post.image}" alt="{$post.name}">
    {/if}

    <p class="lead">{$post.description}</p>

    <div class="content">{$post.content|raw}</div>
  </article>

  {if $related}
    <section class="related">
      <h2>Похожие статьи</h2>
      <div class="grid">
        {foreach $related as $post}
          {include file="partials/card.tpl" post=$post}
        {/foreach}
      </div>
    </section>
  {/if}
{/block}