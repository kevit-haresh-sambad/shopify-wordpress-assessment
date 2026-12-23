<?php
/**
 * Twenty Twenty-Four Child Theme
 * Custom WooCommerce Shop
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/**
 * ---------------------------------------------------------
 * 1. LOAD SHOP CSS + JS
 * ---------------------------------------------------------
 */
function kevit_shop_assets() {

	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	wp_enqueue_style(
		'kevit-shop-css',
		get_stylesheet_directory_uri() . '/assets/css/shop.css',
		array(),
		filemtime( get_stylesheet_directory() . '/assets/css/shop.css' )
	);

	wp_enqueue_script(
		'kevit-shop-js',
		get_stylesheet_directory_uri() . '/assets/js/shop.js',
		array( 'jquery' ),
		filemtime( get_stylesheet_directory() . '/assets/js/shop.js' ),
		true
	);

	/*
	 * WooCommerce AJAX add-to-cart support.
	 */
	wp_enqueue_script( 'wc-add-to-cart' );
}
add_action( 'wp_enqueue_scripts', 'kevit_shop_assets', 20 );


/**
 * ---------------------------------------------------------
 * 2. CUSTOM SHOP SHORTCODE
 * ---------------------------------------------------------
 *
 * Usage:
 *
 * [kevit_shop_products]
 *
 */
function kevit_custom_shop_products() {

	if ( ! class_exists( 'WooCommerce' ) ) {
		return '<p>WooCommerce is not active.</p>';
	}

	/*
	 * Current page.
	 */
	$paged = max(
		1,
		absint( get_query_var( 'paged' ) ),
		absint( get_query_var( 'page' ) )
	);

	/*
	 * Search.
	 */
	$search = isset( $_GET['shop_search'] )
		? sanitize_text_field( wp_unslash( $_GET['shop_search'] ) )
		: '';

	/*
	 * Sorting.
	 */
	$allowed_orders = array(
		'featured',
		'latest',
		'price-low',
		'price-high',
		'rating',
	);

	$order = isset( $_GET['shop_order'] )
		? sanitize_key( $_GET['shop_order'] )
		: 'featured';

	if ( ! in_array( $order, $allowed_orders, true ) ) {
		$order = 'featured';
	}


	/*
	 * WooCommerce product query.
	 */
	$args = array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'paged'          => $paged,
		's'              => $search,
	);


	/*
	 * Sorting.
	 */
	switch ( $order ) {

		case 'latest':
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
			break;

		case 'price-low':
			$args['meta_key'] = '_price';
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'ASC';
			break;

		case 'price-high':
			$args['meta_key'] = '_price';
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'DESC';
			break;

		case 'rating':
			$args['meta_key'] = '_wc_average_rating';
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'DESC';
			break;

		default:
			$args['orderby'] = 'menu_order title';
			$args['order']   = 'ASC';
			break;
	}


	$query = new WP_Query( $args );


	ob_start();
	?>

	<section class="kevit-shop-page" id="kevit-shop">

		<!-- ==========================================
		     SHOP HEADER
		========================================== -->

		<div class="kevit-shop-container">

			<div class="kevit-shop-heading">

				<div>
					<span class="kevit-eyebrow">
						OUR COLLECTION
					</span>

					<h2>
						Shop Products
					</h2>
				</div>

				<div class="kevit-product-count">
					<?php
					echo esc_html(
						$query->found_posts
					);
					?>
					products
				</div>

			</div>


			<!-- ==========================================
			     FILTER / SEARCH BAR
			========================================== -->

			<div class="kevit-shop-toolbar">

				<form
					class="kevit-search-form"
					method="get"
					action="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"
				>

					<div class="kevit-search-box">

						<span class="kevit-search-icon">
							⌕
						</span>

						<input
							type="search"
							name="shop_search"
							value="<?php echo esc_attr( $search ); ?>"
							placeholder="Search products..."
							aria-label="Search products"
						>

						<button type="submit">
							Search
						</button>

					</div>

				</form>


				<div class="kevit-sort">

					<label for="kevit-sort-select">
						Sort
					</label>

					<select
						id="kevit-sort-select"
						name="shop_order"
					>

						<option
							value="featured"
							<?php selected( $order, 'featured' ); ?>
						>
							Featured
						</option>

						<option
							value="latest"
							<?php selected( $order, 'latest' ); ?>
						>
							Latest
						</option>

						<option
							value="price-low"
							<?php selected( $order, 'price-low' ); ?>
						>
							Price: Low to High
						</option>

						<option
							value="price-high"
							<?php selected( $order, 'price-high' ); ?>
						>
							Price: High to Low
						</option>

						<option
							value="rating"
							<?php selected( $order, 'rating' ); ?>
						>
							Top Rated
						</option>

					</select>

				</div>

			</div>


			<!-- ==========================================
			     CATEGORY PILLS
			========================================== -->

			<div class="kevit-category-list">

				<a
					class="kevit-category-pill active"
					href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"
				>
					All Products
				</a>

				<?php

				$categories = get_terms(
					array(
						'taxonomy'   => 'product_cat',
						'hide_empty' => true,
						'parent'     => 0,
						'number'     => 8,
					)
				);

				if ( ! is_wp_error( $categories ) ) :

					foreach ( $categories as $category ) :
						?>

						<a
							class="kevit-category-pill"
							href="<?php echo esc_url( get_term_link( $category ) ); ?>"
						>
							<?php echo esc_html( $category->name ); ?>

							<span>
								<?php echo esc_html( $category->count ); ?>
							</span>
						</a>

						<?php
					endforeach;

				endif;
				?>

			</div>


			<!-- ==========================================
			     PRODUCT GRID
			========================================== -->

			<?php if ( $query->have_posts() ) : ?>

				<div class="kevit-product-grid">

					<?php
					$card_index = 0;

					while ( $query->have_posts() ) :

						$query->the_post();

						global $product;

						if ( ! $product || ! $product->is_visible() ) {
							continue;
						}

						$card_index++;

						$product_id = $product->get_id();

						$product_url = get_permalink(
							$product_id
						);

						$image_id = $product->get_image_id();

						$gallery_ids = $product->get_gallery_image_ids();

						$secondary_image_id = ! empty( $gallery_ids )
							? $gallery_ids[0]
							: 0;

						?>

						<article
							class="kevit-product-card reveal-item"
							style="--delay: <?php echo esc_attr( ( $card_index - 1 ) * 70 ); ?>ms;"
						>

							<!-- IMAGE -->

							<div class="kevit-product-media">

								<a
									href="<?php echo esc_url( $product_url ); ?>"
									class="kevit-product-image-link"
								>

									<?php if ( $product->is_on_sale() ) : ?>

										<span class="kevit-sale-badge">
											SALE
										</span>

									<?php endif; ?>


									<div class="kevit-product-image primary-image">

										<?php

										if ( $image_id ) {

											echo wp_get_attachment_image(
												$image_id,
												'woocommerce_thumbnail',
												false,
												array(
													'loading' => 'lazy',
												)
											);

										} else {

											echo wc_placeholder_img(
												'woocommerce_thumbnail'
											);

										}

										?>

									</div>


									<?php if ( $secondary_image_id ) : ?>

										<div class="kevit-product-image secondary-image">

											<?php

											echo wp_get_attachment_image(
												$secondary_image_id,
												'woocommerce_thumbnail',
												false,
												array(
													'loading' => 'lazy',
												)
											);

											?>

										</div>

									<?php endif; ?>

								</a>


								<!-- HOVER ACTIONS -->

								<div class="kevit-product-actions">

									<a
										href="<?php echo esc_url( $product_url ); ?>"
										class="kevit-view-button"
									>
										View Product
									</a>


									<?php if ( $product->is_purchasable() && $product->is_in_stock() && $product->is_type( 'simple' ) ) : ?>

										<a
											href="<?php echo esc_url( $product->add_to_cart_url() ); ?>"
											data-quantity="1"
											class="kevit-cart-button button add_to_cart_button ajax_add_to_cart"
											data-product_id="<?php echo esc_attr( $product_id ); ?>"
											data-product_sku="<?php echo esc_attr( $product->get_sku() ); ?>"
											aria-label="<?php echo esc_attr( $product->add_to_cart_description() ); ?>"
											rel="nofollow"
										>
											Add to Cart
										</a>

									<?php else : ?>

										<a
											href="<?php echo esc_url( $product_url ); ?>"
											class="kevit-cart-button"
										>
											View Options
										</a>

									<?php endif; ?>

								</div>

							</div>


							<!-- PRODUCT INFORMATION -->

							<div class="kevit-product-info">

								<?php
								$product_categories = wc_get_product_category_list(
									$product_id,
									', '
								);
								?>

								<?php if ( $product_categories ) : ?>

									<div class="kevit-product-category">

										<?php
										echo wp_kses_post(
											$product_categories
										);
										?>

									</div>

								<?php endif; ?>


								<h3 class="kevit-product-title">

									<a href="<?php echo esc_url( $product_url ); ?>">

										<?php
										echo esc_html(
											$product->get_name()
										);
										?>

									</a>

								</h3>


								<div class="kevit-product-bottom">

									<div class="kevit-product-price">

										<?php
										echo wp_kses_post(
											$product->get_price_html()
										);
										?>

									</div>


									<?php if ( $product->get_average_rating() ) : ?>

										<div class="kevit-rating">

											<span>
												★
											</span>

											<?php
											echo esc_html(
												$product->get_average_rating()
											);
											?>

										</div>

									<?php endif; ?>

								</div>

							</div>

						</article>

						<?php

					endwhile;

					wp_reset_postdata();

					?>

				</div>


				<!-- ==========================================
				     PAGINATION
				========================================== -->

				<?php

				$pagination = paginate_links(
					array(
						'base'      => str_replace(
							999999999,
							'%#%',
							esc_url(
								get_pagenum_link(
									999999999
								)
							)
						),
						'format'    => '?paged=%#%',
						'current'   => $paged,
						'total'     => $query->max_num_pages,
						'type'      => 'list',
						'prev_text' => '←',
						'next_text' => '→',
					)
				);

				if ( $pagination ) :
					?>

					<nav class="kevit-pagination">

						<?php
						echo wp_kses_post(
							$pagination
						);
						?>

					</nav>

				<?php endif; ?>


			<?php else : ?>

				<div class="kevit-no-products">

					<div class="kevit-no-products-icon">
						⌕
					</div>

					<h3>
						No products found
					</h3>

					<p>
						Try another search or browse our collection.
					</p>

					<a
						href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"
						class="kevit-primary-button"
					>
						View All Products
					</a>

				</div>

			<?php endif; ?>

		</div>

	</section>

	<?php

	return ob_get_clean();
}

add_shortcode(
	'kevit_shop_products',
	'kevit_custom_shop_products'
);


/**
 * ---------------------------------------------------------
 * 3. CLEAN SOME DEFAULT SHOP STYLES
 * ---------------------------------------------------------
 */
function kevit_remove_default_woocommerce_shop_styles() {

	if ( ! is_shop() && ! is_product_category() && ! is_product_tag() ) {
		return;
	}

	/*
	 * Remove default WooCommerce result count/sorting output
	 * because our custom shop contains its own.
	 */
	remove_action(
		'woocommerce_before_shop_loop',
		'woocommerce_result_count',
		20
	);

	remove_action(
		'woocommerce_before_shop_loop',
		'woocommerce_catalog_ordering',
		30
	);
}

add_action(
	'wp',
	'kevit_remove_default_woocommerce_shop_styles'
);


function my_add_product_material_field() {

    woocommerce_wp_text_input([
        'id'          => '_product_material',
        'label'       => 'Material',
        'description' => 'Enter product material.',
        'desc_tip'    => true,
    ]);
}

add_action(
    'woocommerce_product_options_general_product_data',
    'my_add_product_material_field'
);




function my_save_product_material_field($product_id) {

    if (isset($_POST['_product_material'])) {

        $product = wc_get_product($product_id);

        $product->update_meta_data(
            '_product_material',
            sanitize_text_field($_POST['_product_material'])
        );

        $product->save();
    }
}

add_action(
    'woocommerce_process_product_meta',
    'my_save_product_material_field'
);



function my_display_product_material() {

    global $product;

    $material = $product->get_meta('_product_material');

    if (!empty($material)) {

        echo '<p>';
        echo '<strong>Material:</strong> ';
        echo esc_html($material);
        echo '</p>';
    }
}

add_action(
    'woocommerce_single_product_summary',
    'my_display_product_material',
    50
);

function custom_enqueue_product_page_css() {
    if ( function_exists( 'is_product' ) && is_product() ) {
        wp_enqueue_style(
            'custom-product-style',
            get_stylesheet_directory_uri() . '/css/product-page.css',
            array(),
            '1.0.0'
        );
    }
}
add_action( 'wp_enqueue_scripts', 'custom_enqueue_product_page_css' );
