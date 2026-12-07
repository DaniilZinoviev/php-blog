<!doctype html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{block name=title}{$blogName}{/block}</title>
    <link rel="stylesheet" href="/assets/css/app.css">
</head>

<body>
    <header class="container">
        <a href="/"><strong>{$blogName}</strong></a>
    </header>

    <main class="container">
        {block name=content}{/block}
    </main>

    <footer class="container">
        <small>Создано Зиновьевым Даниилом Максимовичем (<a
                href="https://telegram.me/DaniilZinoviev">@DaniilZinoviev</a>, <a
                href="mailto:da.nzino@yandex.ru">da.nzino@yandex.ru</a>) · © {$smarty.now|date_format:'%Y'}</small>
    </footer>
</body>

</html>