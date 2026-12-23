<?php get_header(); ?>

<?php

$product_category = 'tshirts';
$blog_count = 3;

?>

<h1>Products</h1>

<table>
    <thead>
        <tr>
            <th>Product</th>
            <th>Price</th>
            <th>SKU</th>
        </tr>
    </thead>

    <tbody>
        <?php
        get_template_part('section', 'product', [
            'category' => $product_category
        ]);
        ?>
    </tbody>
</table>

<h1>Latest Blogs</h1>

<?php
get_template_part('section', 'blog', [
    'count' => $blog_count
]);
?>

<?php get_footer(); ?>