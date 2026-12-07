{extends file="partials/layout.tpl"}

{block name=content}
  <p><a href="/">На главную</a></p>
  <h1>{$category.name}</h1>
  {if $category.description}
    <p>{$category.description}</p>
  {/if}

  {include file="partials/sort.tpl" sort=$sort}

  {if $posts}
    <div class="grid">
      {foreach $posts as $post}
        {include file="partials/card.tpl" post=$post}
      {/foreach}
    </div>
  {else}
    <p>В этой категории пока нет статей.</p>
  {/if}

  {include file="partials/pagination.tpl" page=$page pagesCount=$pagesCount sort=$sort}
{/block}