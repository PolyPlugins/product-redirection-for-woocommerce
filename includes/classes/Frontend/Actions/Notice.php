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
   * Whether recommendations already printed on this request.
   *
   * @var bool $recommendations_rendered
   */
  private $recommendations_rendered = false;

  /**
   * Whether recommendations are currently being built.
   *
   * @var bool $recommendations_running
   */
  private $recommendations_running = false;
  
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
    // Add to cart hooks do not fire when the form is missing, so fall back after the summary.
    if (in_array($location, $this->get_add_to_cart_locations(), true)) {
      add_action('woocommerce_after_single_product_summary', array($this, 'notice_recommendations_fallback'), 5);
    }
    // Cart requests can happen off the product page, so purchase blocking cannot live in the notice handler.
    add_filter('woocommerce_is_purchasable', array($this, 'block_unavailable_product_purchase'), 10, 2);
    add_filter('woocommerce_variation_is_purchasable', array($this, 'block_unavailable_product_purchase'), 10, 2);
    add_filter('woocommerce_add_to_cart_validation', array($this, 'block_unavailable_product_add_to_cart'), 10, 2);
  }

  /**
   * Keep Notice and Landing Page products from being purchasable.
   *
   * @param  mixed $purchasable
   * @param  mixed $product
   * @return bool
   */
  public function block_unavailable_product_purchase($purchasable, $product) {
    if ($product && Utils::blocks_purchase($product->get_id())) {
      return false;
    }

    return $purchasable;
  }

  /**
   * Reject add to cart for Notice and Landing Page products.
   *
   * @param  mixed $passed
   * @param  mixed $product_id
   * @return bool
   */
  public function block_unavailable_product_add_to_cart($passed, $product_id) {
    if (Utils::blocks_purchase($product_id)) {
      return false;
    }

    return $passed;
  }
  
  public function notice()
  {
    if (is_product()) {
      global $product;
      $setting = get_post_meta(get_the_ID(), 'enable_prfw', true);
      if ($setting == "Notice") {
        $cat_exists = false;
        $get_categories = get_the_terms(get_the_ID(), 'product_cat');
        $notice = get_post_meta(get_the_ID(), 'notice_prfw', true);

        // Quick edit and bulk edit can leave this empty, so fall back to the default sentence.
        if (!$notice) {
          $notice = __('This product is no longer available, you can find similar products in our', 'product-redirection-for-woocommerce');
        }

        // Category is only needed for the notice link. Notice mode still applies without one.
        if (!empty($get_categories) && !is_wp_error($get_categories)) {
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
          $notice .= ' <strong><a href="' . esc_url($cat_url) . '">' . esc_html($cat_name) . '</a></strong> category.';
        } elseif (preg_match('/in our\s*$/i', $notice)) {
          // Default notice text ends with "in our", so finish it with the shop when there is no category.
          $shop_url = wc_get_page_permalink('shop');
          if ($shop_url) {
            $notice .= ' <strong><a href="' . esc_url($shop_url) . '">' . esc_html__('shop', 'product-redirection-for-woocommerce') . '</a></strong>.';
          }
        }

        remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart');
        remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);
        // Themes can print add to cart without the summary hook, so also remove the type-specific actions.
        remove_action('woocommerce_simple_add_to_cart', 'woocommerce_simple_add_to_cart', 30);
        remove_action('woocommerce_grouped_add_to_cart', 'woocommerce_grouped_add_to_cart', 30);
        remove_action('woocommerce_variable_add_to_cart', 'woocommerce_variable_add_to_cart', 30);
        remove_action('woocommerce_external_add_to_cart', 'woocommerce_external_add_to_cart', 30);
        // Wordpress notices stay in between page loads, so lets call our custom static method.
        Utils::woocommerce_notice($notice);
      } elseif (get_option('stock_notice_toggle_prfw') == TRUE && $product->is_type('simple') && !$product->is_in_stock()) {
        // Handle out of stock simple products
        $cat_exists = false;
        $get_categories = get_the_terms(get_the_ID(), 'product_cat');
        $notice = get_option('stock_notice_prfw');
        if (!empty($get_categories) && !is_wp_error($get_categories)) {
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
          $notice .= ' <strong><a href="' . esc_url($cat_url) . '">' . esc_html($cat_name) . '</a></strong> category.';
        } elseif (preg_match('/in our\s*$/i', $notice)) {
          // Default notice text ends with "in our", so finish it with the shop when there is no category.
          $shop_url = wc_get_page_permalink('shop');
          if ($shop_url) {
            $notice .= ' <strong><a href="' . esc_url($shop_url) . '">' . esc_html__('shop', 'product-redirection-for-woocommerce') . '</a></strong>.';
          }
        }
        // Wordpress notices stay in between pages so lets call our custom static method.
        Utils::woocommerce_notice($notice);
      } elseif (get_option('stock_notice_toggle_prfw') == TRUE && $product->is_type('variable')) {
        // Handle out of stock variable products
        $is_soldout = true;
        foreach ($product->get_available_variations() as $variation) {
          if ($variation['is_in_stock']) {
            $is_soldout = false;
          }
        }
        // Only show the notice if all variations are out of stock
        if ($is_soldout) {
          $cat_exists = false;
          $get_categories = get_the_terms(get_the_ID(), 'product_cat');
          $notice = get_option('stock_notice_prfw');
          // Category is only needed for the notice link. The notice still applies without one.
          if (!empty($get_categories) && !is_wp_error($get_categories)) {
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
            $notice .= ' <strong><a href="' . esc_url($cat_url) . '">' . esc_html($cat_name) . '</a></strong> category.';
          } elseif (preg_match('/in our\s*$/i', $notice)) {
            // Default notice text ends with "in our", so finish it with the shop when there is no category.
            $shop_url = wc_get_page_permalink('shop');
            if ($shop_url) {
              $notice .= ' <strong><a href="' . esc_url($shop_url) . '">' . esc_html__('shop', 'product-redirection-for-woocommerce') . '</a></strong>.';
            }
          }
          Utils::woocommerce_notice($notice);
        }
      } elseif (get_option('stock_notice_toggle_prfw') == TRUE && $product->is_type('grouped') && $this->grouped_is_out_of_stock($product)) {
        // Handle out of stock grouped products
        $cat_exists = false;
        $get_categories = get_the_terms(get_the_ID(), 'product_cat');
        $notice = get_option('stock_notice_prfw');
        // Category is only needed for the notice link. The notice still applies without one.
        if (!empty($get_categories) && !is_wp_error($get_categories)) {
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
          $notice .= ' <strong><a href="' . esc_url($cat_url) . '">' . esc_html($cat_name) . '</a></strong> category.';
        } elseif (preg_match('/in our\s*$/i', $notice)) {
          // Default notice text ends with "in our", so finish it with the shop when there is no category.
          $shop_url = wc_get_page_permalink('shop');
          if ($shop_url) {
            $notice .= ' <strong><a href="' . esc_url($shop_url) . '">' . esc_html__('shop', 'product-redirection-for-woocommerce') . '</a></strong>.';
          }
        }
        // Wordpress notices stay in between pages so lets call our custom static method.
        Utils::woocommerce_notice($notice);
      }
    }
  }

  // Notice Product Recommendations
  public function notice_recommendations()
  {
    if ($this->recommendations_rendered || $this->recommendations_running) {
      return;
    }

    // Variable products rebuild the gallery after the main image, which fires this hook again.
    if ($this->is_extra_thumbnail_gallery_render()) {
      return;
    }

    $this->recommendations_running = true;

    if (is_product()) {
      global $product;
      $setting = get_post_meta(get_the_ID(), 'enable_prfw', true);
      $recommendations = get_post_meta(get_the_ID(), 'notice_recommended_prfw', true);
      if ($setting == "Notice" && $recommendations == "enabled") {
        $cat = 0;
        $cat_exists = false;
        $get_categories = get_the_terms(get_the_ID(), 'product_cat');
        if (!empty($get_categories) && !is_wp_error($get_categories)) {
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
        }
        // No category still needs recommendations, so fall back to shop products.
        $this->render_recommendations($cat);
      } elseif (get_option('stock_recommendations_toggle_prfw') == TRUE && $product->is_type('simple') && !$product->is_in_stock()) {
        // Handle out of stock products, for now this is only for simple products
        $cat = 0;
        $cat_exists = false;
        $get_categories = get_the_terms(get_the_ID(), 'product_cat');
        if (!empty($get_categories) && !is_wp_error($get_categories)) {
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
        }
        // No category still needs recommendations, so fall back to shop products.
        $this->render_recommendations($cat);
      } elseif (get_option('stock_recommendations_toggle_prfw') == TRUE && $product->is_type('variable')) {
        // Handle out of stock variable products
        $is_soldout = true;
        foreach ($product->get_available_variations() as $variation) {
          if ($variation['is_in_stock']) {
            $is_soldout = false;
          }
        }
        // Only show product recommendations if all variations are out of stock
        if ($is_soldout) {
          $cat = 0;
          $cat_exists = false;
          $get_categories = get_the_terms(get_the_ID(), 'product_cat');
          if (!empty($get_categories) && !is_wp_error($get_categories)) {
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
          }
          // No category still needs recommendations, so fall back to shop products.
          $this->render_recommendations($cat);
        }
      } elseif (get_option('stock_recommendations_toggle_prfw') == TRUE && $product->is_type('grouped') && $this->grouped_is_out_of_stock($product)) {
        // Handle out of stock grouped products
        $cat = 0;
        $cat_exists = false;
        $get_categories = get_the_terms(get_the_ID(), 'product_cat');
        if (!empty($get_categories) && !is_wp_error($get_categories)) {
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
        }
        // No category still needs recommendations, so fall back to shop products.
        $this->render_recommendations($cat);
      }
    }

    $this->recommendations_running = false;
  }

  /**
   * Print recommendations when the selected add to cart hook never ran.
   *
   * @return void
   */
  public function notice_recommendations_fallback() {
    if ($this->recommendations_rendered) {
      return;
    }

    $this->notice_recommendations();
  }

  /**
   * Variable product gallery snapshots fire the thumbnail hook outside the main gallery.
   *
   * @return bool
   */
  private function is_extra_thumbnail_gallery_render() {
    $location_option = get_option('stock_recommendations_location_prfw');
    $location = (isset($location_option)) ? $location_option : 'woocommerce_before_single_product_summary';

    if ($location != 'woocommerce_product_thumbnails') {
      return false;
    }

    return ! doing_action('woocommerce_before_single_product_summary');
  }

  /**
   * Locations that live inside the add to cart form.
   *
   * @return array
   */
  private function get_add_to_cart_locations() {
    return array(
      'woocommerce_before_add_to_cart_form',
      'woocommerce_after_add_to_cart_quantity',
      'woocommerce_after_add_to_cart_button',
      'woocommerce_after_add_to_cart_form',
    );
  }

  /**
   * Grouped products stay in stock in WooCommerce even when every child is out of stock.
   *
   * @param  mixed $product
   * @return bool
   */
  private function grouped_is_out_of_stock($product) {
    $children = $product->get_children();

    if (empty($children)) {
      return false;
    }

    foreach ($children as $child_id) {
      $child = wc_get_product($child_id);

      if ($child && $child->is_in_stock()) {
        return false;
      }
    }

    return true;
  }

  /**
   * Render recommendation products
   *
   * @param  mixed $cat
   * @return void
   */
  private function render_recommendations($cat) {
    $this->recommendations_rendered = true;
    add_filter('woocommerce_shortcode_products_query', array(Utils::class, 'exclude_current_product_from_recommendations'), 10, 3);
    // Hide out of stock products only for this recommendation shortcode.
    add_filter('woocommerce_shortcode_products_query', array(Utils::class, 'hide_out_of_stock_from_recommendations'), 10, 3);
    $shortcode = '[products limit="' . get_option('stock_recommendations_count_prfw') . '" columns="4"';
    if ($cat) {
      $shortcode .= ' category=' . absint($cat);
    }
    $shortcode .= ']';
    echo do_shortcode($shortcode);
    remove_filter('woocommerce_shortcode_products_query', array(Utils::class, 'exclude_current_product_from_recommendations'), 10);
    remove_filter('woocommerce_shortcode_products_query', array(Utils::class, 'hide_out_of_stock_from_recommendations'), 10);
  }

}
