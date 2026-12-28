<?php

namespace PolyPlugins\Product_Redirection_For_WooCommerce;

if (!defined('ABSPATH')) exit;

class Utils {

  /**
   * Get product redirection for woocommerce options
   *
   * @return array $options The product redirection for woocommerce options
   */
  public static function get_options() {
    $options = get_option('product_redirection_for_woocommerce_settings_polyplugins');

    return $options;
  }
  
  /**
   * Get product redirection for woocommerce option from options array
   *
   * @param  string $option The option to retrieve from options
   * @return mixed  $option The retrieved option value
   */
  public static function get_option($option) {
    $options = self::get_options();
    $option  = isset($options[$option]) ? $options[$option] : false;

    return $option;
  }
  
  /**
   * Update an option
   *
   * @param  string $option The option name
   * @param  mixed  $value  The option value
   * @return void
   */
  public static function update_option($option, $value) {
    $options          = self::get_options();
    $options[$option] = $value;

    update_option('product_redirection_for_woocommerce_settings_polyplugins', $options);
  }
  
  /**
   * Send success json
   *
   * @param  string $message The message to send
   * @param  int    $code    The status code
   * @return void
   */
  public static function send_success($message, $code = 200) {
    $message = $message ? sanitize_text_field($message) : __('Success', 'product-redirection-for-woocommerce');
    $code    = is_numeric($code) ? (int) $code : 200;

    wp_send_json_success(array(
      'message' => sanitize_text_field($message),
      'status' => $code
    ), $code);
  }
  
  /**
   * Send error json
   *
   * @param  mixed $message
   * @param  mixed $code
   * @return void
   */
  public static function send_error($message, $code = 400) {
    $message = $message ? sanitize_text_field($message) : __('Error', 'product-redirection-for-woocommerce');
    $code    = is_numeric($code) ? (int) $code : 400;

    wp_send_json_error(array(
      'message' => sanitize_text_field($message),
      'status' => $code
    ), $code);
  }
  
  /**
   * Perform activation check
   *
   * @return void
   */
  public static function activation_check() {
    if (is_multisite()) {
      return false;
    } else {
      return true;
    }
  }
  
  /**
   * Performs compatibility check
   *
   * @return void
   */
  public static function check_compatibility() {
    if (!in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {
      return false;
    } else if (is_multisite()) {
      return false;
    } else {
      return true;
    }
  }
  
  /**
   * WooCommerce Notice
   *
   * @param  mixed $message
   * @return void
   */
  public static function woocommerce_notice($message) {
    printf('<div class="woocommerce-notices-wrapper"><ul class="woocommerce-error" role="alert">%1$s</ul></div>', wp_kses_post($message));
  }

  /**
   * Notice and Landing Page products should not be purchasable.
   *
   * @param  mixed $product_id
   * @return bool
   */
  public static function blocks_purchase($product_id) {
    $product_id = absint($product_id);

    if (!$product_id) {
      return false;
    }

    $product = wc_get_product($product_id);

    // Variations store the plugin setting on the parent product.
    if ($product && $product->is_type('variation')) {
      $product_id = $product->get_parent_id();
    }

    $setting = get_post_meta($product_id, 'enable_prfw', true);

    return ($setting == 'Notice' || $setting == 'Landing Page');
  }

  /**
   * Exclude the current product from recommendation shortcodes.
   *
   * @param  mixed $query_args
   * @param  mixed $atts
   * @param  mixed $loop_name
   * @return array
   */
  public static function exclude_current_product_from_recommendations($query_args, $atts, $loop_name) {
    if ($loop_name == 'products' && is_product()) {
      if (!isset($query_args['post__not_in']) || !is_array($query_args['post__not_in'])) {
        $query_args['post__not_in'] = array();
      }

      $query_args['post__not_in'][] = get_the_ID();
    }

    return $query_args;
  }

  /**
   * Hide out of stock products from PRFW recommendation shortcodes.
   *
   * @param  mixed $query_args
   * @param  mixed $atts
   * @param  mixed $loop_name
   * @return array
   */
  public static function hide_out_of_stock_from_recommendations($query_args, $atts, $loop_name) {
    if ($loop_name == 'products') {
      $query_args['meta_query'] = array( array(
        'key'     => '_stock_status',
        'value'   => 'outofstock',
        'compare' => 'NOT LIKE',
      ) );
    }

    return $query_args;
  }

  /**
   * Convert Hex color to RGBA
   *
   * @param  mixed $hex
   * @param  mixed $alpha
   * @return void
   */
  public static function hex_to_rgba($hex, $alpha = null) {
    // Remove the '#' if present
    $hex = ltrim($hex, '#');
    
    // Get the red, green, and blue values
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));

    // If alpha is provided, return rgba format, otherwise return rgb
    if ($alpha !== null) {
      if ($alpha > 1) {
        $alpha = $alpha / 100; // Convert percentage to decimal
      }

      return "rgba($r, $g, $b, $alpha)";
    } else {
      return "rgb($r, $g, $b)";
    }
  }

}