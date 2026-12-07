<article class="card">
  <div class="card__body">
    <h3 class="card__title">
      <a href="/post/{$post.slug}">{$post.name}</a>
    </h3>

    <p class="card__desc">{$post.description}</p>

    <small class="card__meta">
      {$post.published_at|date_format:'%d.%m.%Y'} · 👁 {$post.views}
    </small>
  </div>
</article>