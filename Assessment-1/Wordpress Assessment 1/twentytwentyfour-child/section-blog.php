<?php

$count = $args['count'] ?? 3;

$blogs = new WP_Query([
    'post_type'      => 'post',
    'posts_per_page' => $count,
]);

while ($blogs->have_posts()) {
    $blogs->the_post();
    ?>

<article>
    <h2><?php the_title(); ?></h2>
    <div class="description">
        <?php the_content(); ?>
    </div>
</article>

    <?php
}

wp_reset_postdata();