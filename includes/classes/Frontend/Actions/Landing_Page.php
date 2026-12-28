<?php

namespace PolyPlugins\Product_Redirection_For_WooCommerce\Frontend\Actions;

if (!defined('ABSPATH')) exit;

use PolyPlugins\Product_Redirection_For_WooCommerce\Utils;

class Landing_Page {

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
    add_filter('wc_get_template_part', array($this, 'landing_page_handler'), 10, 5);
  }
  
  public function landing_page_handler($template, $slug, $name) {
    if (is_product()) {
      $setting = get_post_meta(get_the_ID(), 'enable_prfw', true);
      
      if ($setting == "Landing Page") {
        $product_id = get_the_ID();

        // The custom template file name
        $custom_template_name = 'content-single-product.php';

        // For a specific product ID and content-single-product.php template
        if (get_the_ID() == $product_id && $slug == 'content' && $name == 'single-product') {
          $template = $this->plugin_dir . '/woocommerce/' . $custom_template_name;
          add_filter('woocommerce_shortcode_products_query', array(Utils::class, 'exclude_current_product_from_recommendations'), 10, 3);
          // Hide out of stock products only for this landing page shortcode.
          add_filter('woocommerce_shortcode_products_query', array(Utils::class, 'hide_out_of_stock_from_recommendations'), 10, 3);
        }
      }
    }

    return $template;
  }

}
