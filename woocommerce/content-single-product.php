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
<div id="product-<?php get_the_ID(); ?>">
  <?php
  // Wordpress notices stay in between pages so lets call our custom static method.
  Utils::woocommerce_notice(get_post_meta(get_the_ID(), 'page_prfw', true));

  // Handle out of stock products, for now this is only for simple products
  $cat_exists = false;
  $get_categories = get_the_terms(get_the_ID(), 'product_cat');

  // Grab the parent category
  foreach ($get_categories as $category) {
    if ($category->parent == 0 && !$cat_exists) {
      $cat = $category->term_id;
      $cat_exists = true;
    }
  }
  
  // Parent category isn't selected, let's choose the first in the stack
  if (!$cat_exists) {
    $cat = $get_categories[0]->term_id;
  }

  echo do_shortcode('[products limit="4" columns="4" category=' . $cat . ']');
  ?>
</div>
