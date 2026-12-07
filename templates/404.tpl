{extends file="partials/layout.tpl"}

{block name=content}

  <h2>404 ошибка</h2>

  {if $message}
    <p>{$message}</p>
  {else}
    <p>Такой страницы не существует</p>
  {/if}

  <p>
    <a href="/">Вернуться на главную</a>
  </p>

{/block}