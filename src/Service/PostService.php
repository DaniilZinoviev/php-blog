<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\PostRepository;
use App\Utils\HTMLSanitizer;

class PostService
{
  public function __construct(
    private PostRepository $postRepository = new PostRepository(),
  ) {}

  public function build(string $slug): array | null
  {
    $post = $this->postRepository->findBySlug($slug);
    if (!$post) {
      return null;
    }
    $postId = (int) $post['post_id'];

    $related = $this->postRepository->related($postId);

    $this->postRepository->incrementViews($postId);
    $post['views'] = ((int) $post['views']) + 1;

    $post['content'] = isset($post['content']) ? HTMLSanitizer::sanitize($post['content']) : '';

    return [
      'post' => $post,
      'related' => $related,
    ];
  }
}
