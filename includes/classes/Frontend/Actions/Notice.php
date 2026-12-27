<?php

namespace PolyPlugins\Product_Redirection_For_WooCommerce\Frontend\Actions;

if (!defined('ABSPATH')) exit;

use PolyPlugins\Product_Redirection_For_WooCommerce\Utils;

class Notice {

  /**
	 * Full path and filename of plugin.
	 *
	 * @var string $version Full path and filename of plugin.
	 */
  private $plugin;

	/**
	 * The version of this plugin.
	 *
	 * @var   string $version The current version of this plugin.
	 */
	private $version;

  /**
   * The plugin directory.
   *
   * @var string $plugin_dir The plugin directory.
   */
	private $plugin_dir;
  
  /**
   * __construct
   *
   * @return void
   */
  public function __construct($plugin, $version, $plugin_dir) {
    $this->plugin     = $plugin;
    $this->version    = $version;
    $this->plugin_dir = $plugin_dir;
  }
  
  /**
   * Init
   *
   * @return void
   */
  public function init() {
    $location_option = get_option('stock_recommendations_location_prfw');
    $location = (isset($location_option)) ? get_option('stock_recommendations_location_prfw') : 'woocommerce_before_single_product_summary';
    
    add_action('woocommerce_before_single_product', array($this, 'notice')); // Handle Notices
    add_action($location, array($this, 'notice_recommendations')); // Handle Notice Redirections
    add_filter('woocommerce_shortcode_products_query', array($this, 'product_shortcode_stock'), 10, 3);
  }
  
  public function notice()
  {
    if (is_product()) {
      global $product;
      $setting = get_post_meta(get_the_ID(), 'enable_prfw', true);
      if ($setting == "Notice") {
        $cat_exists = false;
        $get_categories = get_the_terms(get_the_ID(), 'product_cat');
        if (!empty($get_categories)) {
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
          $term = get_term_by('id', $cat, 'product_cat');
          $cat_name = $term->name;
          $cat_url = get_term_link($cat, 'product_cat');
          $notice = get_post_meta(get_the_ID(), 'notice_prfw', true) . ' <strong><a href="' . esc_url($cat_url) . '">' . esc_html($cat_name) . '</a></strong> category.';
          remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart');
          remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);
          // Themes can print add to cart without the summary hook, so also remove the type-specific actions.
          remove_action('woocommerce_simple_add_to_cart', 'woocommerce_simple_add_to_cart', 30);
          remove_action('woocommerce_grouped_add_to_cart', 'woocommerce_grouped_add_to_cart', 30);
          remove_action('woocommerce_variable_add_to_cart', 'woocommerce_variable_add_to_cart', 30);
          remove_action('woocommerce_external_add_to_cart', 'woocommerce_external_add_to_cart', 30);
          // Wordpress notices stay in between page loads, so lets call our custom static method.
          Utils::woocommerce_notice($notice);
        }
      } elseif (get_option('stock_notice_toggle_prfw') == TRUE && $product->is_type('simple') && !$product->is_in_stock()) {
        // Handle out of stock simple products
        $cat_exists = false;
        $get_categories = get_the_terms(get_the_ID(), 'product_cat');
        if (!empty($get_categories)) {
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
          $term = get_term_by('id', $cat, 'product_cat');
          $cat_name = $term->name;
          $cat_url = get_term_link($cat, 'product_cat');
          $notice = get_option('stock_notice_prfw') . ' <strong><a href="' . esc_url($cat_url) . '">' . esc_html($cat_name) . '</a></strong> category.';
          // Wordpress notices stay in between pages so lets call our custom static method.
          Utils::woocommerce_notice($notice);
        }
      } elseif (get_option('stock_notice_toggle_prfw') == TRUE && $product->is_type('variable')) {
        // Handle out of stock variable products
        $cat_exists = false;
        $get_categories = get_the_terms(get_the_ID(), 'product_cat');
        if (!empty($get_categories)) {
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
          $term = get_term_by('id', $cat, 'product_cat');
          $cat_name = $term->name;
          $cat_url = get_term_link($cat, 'product_cat');
          $notice = get_option('stock_notice_prfw') . ' <strong><a href="' . esc_url($cat_url) . '">' . esc_html($cat_name) . '</a></strong> category.';
          $is_soldout = true;
          foreach ($product->get_available_variations() as $variation) {
            if ($variation['is_in_stock']) {
              $is_soldout = false;
            }
          }
          // Only show product recommendations if all variations are out of stock
          if ($is_soldout) {
            Utils::woocommerce_notice($notice);
          }
        }
      }
    }
  }

  // Notice Product Recommendations
  public function notice_recommendations()
  {
    if (is_product()) {
      global $product;
      $setting = get_post_meta(get_the_ID(), 'enable_prfw', true);
      $recommendations = get_post_meta(get_the_ID(), 'notice_recommended_prfw', true);
      if ($setting == "Notice" && $recommendations == "enabled") {
        $cat_exists = false;
        $get_categories = get_the_terms(get_the_ID(), 'product_cat');
        if (!empty($get_categories)) {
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
          echo do_shortcode('[products limit="' . get_option('stock_recommendations_count_prfw') . '" columns="4" category=' . $cat . ']');
        }
      } elseif (get_option('stock_recommendations_toggle_prfw') == TRUE && $product->is_type('simple') && !$product->is_in_stock()) {
        // Handle out of stock products, for now this is only for simple products
        $cat_exists = false;
        $get_categories = get_the_terms(get_the_ID(), 'product_cat');
        if (!empty($get_categories)) {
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
          echo do_shortcode('[products limit="' . get_option('stock_recommendations_count_prfw') . '" columns="4" category=' . $cat . ']');
        }
      } elseif (get_option('stock_recommendations_toggle_prfw') == TRUE && $product->is_type('variable')) {
        // Handle out of stock variable products
        $cat_exists = false;
        $get_categories = get_the_terms(get_the_ID(), 'product_cat');
        if (!empty($get_categories)) {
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
          $is_soldout = true;
          foreach ($product->get_available_variations() as $variation) {
            if ($variation['is_in_stock']) {
              $is_soldout = false;
            }
          }
          // Only show product recommendations if all variations are out of stock
          if ($is_soldout) {
            echo do_shortcode('[products limit="' . get_option('stock_recommendations_count_prfw') . '" columns="4" category=' . $cat . ']');
          }
        }
      }
    }
  }
  
  /**
   * Product shortcode stock
   *
   * @param  mixed $query_args
   * @param  mixed $atts
   * @param  mixed $loop_name
   * @return void
   */
  public function product_shortcode_stock($query_args, $atts, $loop_name) {
    if( $loop_name == 'products' ){
      $query_args['meta_query'] = array( array(
        'key'     => '_stock_status',
        'value'   => 'outofstock',
        'compare' => 'NOT LIKE',
      ) );
    }
    
    return $query_args;
  }

}
