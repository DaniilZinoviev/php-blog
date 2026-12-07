{extends file="partials/layout.tpl"}

{block name=content}
  <h1>{$blogName}</h1>

  <br />

  {foreach $blocks as $block}
    <section class="category-block">
      <h2>{$block.category.name}</h2>
      {if $block.category.description}
        <p>{$block.category.description}</p>
      {/if}

      <div class="grid">
        {foreach $block.posts as $post}
          {include file="partials/card.tpl" post=$post}
        {/foreach}
      </div>

      <a class="btn" href="/category/{$block.category.slug}">Все статьи</a>
    </section>
  {foreachelse}
    <p>Пока нет статей.</p>
  {/foreach}
{/block}