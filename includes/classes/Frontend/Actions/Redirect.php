<?php

namespace PolyPlugins\Product_Redirection_For_WooCommerce\Frontend\Actions;

if (!defined('ABSPATH')) exit;

class Redirect {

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
		add_action('template_redirect', array($this, 'redirect'));
  }
  
  /**
   * Redirect action
   *
   * @return void
   */
  public function redirect() {
    if (is_product()) {
      $setting = get_post_meta(get_the_ID(), 'enable_prfw', true);
      if ($setting == "Redirect") {
        $redirect_type = get_post_meta(get_the_ID(), 'redirect_type_prfw', true);
        $redirect_to = get_post_meta(get_the_ID(), 'redirect_to_prfw', true);
        if ($redirect_to == "This Product's Category") {
          $cat_exists = false;
          $get_categories = get_the_terms(get_the_ID(), 'product_cat');

          // No category to redirect to, so send the shopper to the shop instead of leaving the product page.
          if (empty($get_categories) || is_wp_error($get_categories)) {
            $shop_url = wc_get_page_permalink('shop');

            if (empty($shop_url) || is_wp_error($shop_url)) {
              return;
            }

            wp_redirect($shop_url, (int) $redirect_type, __('Product Redirection For WooCommerce', 'product-redirection-for-woocommerce'));
            exit;
          }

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

          $cat_url = get_term_link($cat, 'product_cat');
          
          wp_redirect($cat_url, (int) $redirect_type, __('Product Redirection For WooCommerce', 'product-redirection-for-woocommerce'));
          
          exit;
        } else {
          $redirect_url = sanitize_url(get_post_meta(get_the_ID(), 'redirect_url_prfw', true));

          // Empty custom URL still needs a destination, so fall back to the category or shop.
          if (empty($redirect_url)) {
            $cat_exists = false;
            $get_categories = get_the_terms(get_the_ID(), 'product_cat');

            if (!empty($get_categories) && !is_wp_error($get_categories)) {
              foreach ($get_categories as $category) {
                if ($category->parent == 0 && !$cat_exists) {
                  $cat = $category->term_id;
                  $cat_exists = true;
                }
              }

              if (!$cat_exists) {
                $cat = $get_categories[0]->term_id;
              }

              $redirect_url = get_term_link($cat, 'product_cat');
            } else {
              $redirect_url = wc_get_page_permalink('shop');
            }
          }

          if (empty($redirect_url) || is_wp_error($redirect_url)) {
            return;
          }

          wp_redirect($redirect_url, (int) $redirect_type, __('Product Redirection For WooCommerce', 'product-redirection-for-woocommerce'));
          
          exit;
        }
      }
    }
  }

}