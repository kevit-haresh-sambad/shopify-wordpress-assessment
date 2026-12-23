document.addEventListener("DOMContentLoaded", function () {

	/*
	 * =====================================================
	 * PRODUCT REVEAL ANIMATION
	 * =====================================================
	 */

	const products = document.querySelectorAll(
		".kevit-product-card"
	);

	if ("IntersectionObserver" in window) {

		const observer = new IntersectionObserver(
			function (entries, observer) {

				entries.forEach(function (entry) {

					if (entry.isIntersecting) {

						entry.target.classList.add(
							"is-visible"
						);

						observer.unobserve(
							entry.target
						);

					}

				});

			},
			{
				threshold: 0.12
			}
		);


		products.forEach(function (product) {

			observer.observe(product);

		});

	} else {

		products.forEach(function (product) {

			product.classList.add(
				"is-visible"
			);

		});

	}


	/*
	 * =====================================================
	 * SORTING
	 * =====================================================
	 */

	const sortSelect =
		document.querySelector(
			"#kevit-sort-select"
		);

	if (sortSelect) {

		sortSelect.addEventListener(
			"change",
			function () {

				const url =
					new URL(window.location.href);

				url.searchParams.set(
					"shop_order",
					this.value
				);

				url.searchParams.delete(
					"paged"
				);

				window.location.href =
					url.toString();

			}
		);

	}


	/*
	 * =====================================================
	 * HERO BUTTON
	 * =====================================================
	 */

	const heroButton =
		document.querySelector(
			".kevit-hero-button"
		);

	if (heroButton) {

		heroButton.addEventListener(
			"click",
			function (event) {

				const target =
					document.querySelector(
						"#kevit-shop"
					);

				if (!target) {
					return;
				}

				event.preventDefault();

				target.scrollIntoView({
					behavior: "smooth",
					block: "start"
				});

			}
		);

	}


	/*
	 * =====================================================
	 * ADD TO CART FEEDBACK
	 * =====================================================
	 *
	 * WooCommerce's wc-add-to-cart script handles
	 * the actual AJAX request.
	 *
	 * We only change the visual state.
	 */

	if (window.jQuery) {

		jQuery(document.body).on(
			"adding_to_cart",
			function (event, button) {

				if (!button) {
					return;
				}

				button.classList.add(
					"is-adding"
				);

				button.dataset.originalText =
					button.textContent;

				button.textContent =
					"Adding...";

			}
		);


		jQuery(document.body).on(
			"added_to_cart",
			function (event, fragments, cartHash, button) {

				if (!button) {
					return;
				}

				button.classList.remove(
					"is-adding"
				);

				button.classList.add(
					"is-added"
				);

				button.textContent =
					"Added ✓";


				setTimeout(function () {

					button.classList.remove(
						"is-added"
					);

					button.textContent =
						button.dataset.originalText ||
						"Add to Cart";

				}, 1600);

			}
		);

	}


	/*
	 * =====================================================
	 * IMAGE LOAD ANIMATION
	 * =====================================================
	 */

	const images =
		document.querySelectorAll(
			".kevit-product-image img"
		);

	images.forEach(function (image) {

		if (image.complete) {

			image.classList.add(
				"image-loaded"
			);

		} else {

			image.addEventListener(
				"load",
				function () {

					image.classList.add(
						"image-loaded"
					);

				}
			);

		}

	});

});