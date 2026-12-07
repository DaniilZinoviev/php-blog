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

    <h2>404 ошибка</h2>

    {if $message}
      <p>{$message}</p>
    {else}
      <p>Такой страницы не существует</p>
    {/if}

    <p>
      <a href="/">Вернуться на главную</a>
    </p>

  </main>
</body>

</html>