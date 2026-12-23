<?php
echo '<p>PRODUCT TEMPLATE IS LOADING</p>';

$category = $args['category'] ?? '';

echo '<p>Category: ' . esc_html($category) . '</p>';

$products = wc_get_products([
    'limit'    => 5,
    'category' => [$category],
]);

echo '<p>Products found: ' . count($products) . '</p>';


foreach ($products as $product) {
    ?>

    <tr>
        <td><?php echo esc_html($product->get_name()); ?></td>
        <td><?php echo esc_html($product->get_price()); ?></td>
        <td><?php echo esc_html($product->get_sku()); ?></td>
    </tr>

    <?php
}