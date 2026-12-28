<?php

/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.6.0
 */

use PolyPlugins\Product_Redirection_For_WooCommerce\Utils;

defined('ABSPATH') || exit;

global $product;

if (post_password_required()) {
  echo wp_kses_post(get_the_password_form()); // WPCS: XSS ok.
  return;
}
?>
<div id="product-<?php the_ID(); ?>">
  <?php
  // Wordpress notices stay in between pages so lets call our custom static method.
  Utils::woocommerce_notice(get_post_meta(get_the_ID(), 'page_prfw', true));

  // Handle out of stock products, for now this is only for simple products
  $cat = 0;
  $cat_exists = false;
  $get_categories = get_the_terms(get_the_ID(), 'product_cat');

  if (!empty($get_categories) && !is_wp_error($get_categories)) {
    $default_cat = absint(get_option('default_product_cat'));

    // Grab the parent category
    foreach ($get_categories as $category) {
      // WooCommerce keeps Uncategorized when every other category is removed.
      if ((int) $category->term_id === $default_cat) {
        continue;
      }

      if ($category->parent == 0 && !$cat_exists) {
        $cat = $category->term_id;
        $cat_exists = true;
      }
    }
    
    // Parent category isn't selected, let's choose the first in the stack
    if (!$cat_exists) {
      foreach ($get_categories as $category) {
        if ((int) $category->term_id === $default_cat) {
          continue;
        }

        $cat = $category->term_id;
        $cat_exists = true;
        break;
      }
    }
  }

  $limit = absint(get_option('stock_recommendations_count_prfw'));
  if (!$limit) {
    $limit = 4;
  }

  $shortcode = '[products limit="' . $limit . '" columns="4"';
  if ($cat) {
    $shortcode .= ' category=' . absint($cat);
  }
  $shortcode .= ']';

  // No category still needs recommendations, so fall back to shop products.
  echo do_shortcode($shortcode);
  ?>
</div>
