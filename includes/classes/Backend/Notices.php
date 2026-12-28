<?php

namespace PolyPlugins\Product_Redirection_For_WooCommerce\Backend;

if (!defined('ABSPATH')) exit;

use PolyPlugins\Product_Redirection_For_WooCommerce\Utils;

class Notices {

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
    add_action('admin_notices', array($this, 'maybe_show_notice'));
    add_action('wp_ajax_prfw_dismiss_notice_nonce', array($this, 'dismiss_notice'));
  }
  
  /**
   * Maybe show notice
   *
   * @return void
   */
  public function maybe_show_notice() {
    $is_dismissed = get_option('prfw_notice_dismissed_polyplugins');

    if ($is_dismissed) {
      return;
    }
    
    $screen = get_current_screen();

    if ($this->version == '1.2.0') {
      $this->notice_120();
    }

    if ($this->version == '1.2.1') {
      $this->notice_121();
    }

    if ($this->version == '1.3.0') {
      $this->notice_130();
    }
  }
  
  /**
   * Notice for v1.2.0
   *
   * @return void
   */
  public function notice_120() {
    ?>
    <div class="notice notice-success is-dismissible product-redirection-for-woocommerce">
      <p><?php echo esc_html__("Product Redirection for WooCommerce has been updated. We've added the ability to quick and bulk edit products per request. We've also updated translations and migrated to PSR-4 standards that we use across a majority of our plugins.", 'product-redirection-for-woocommerce'); ?></p>
      <p><?php echo esc_html__("Speaking of plugins, we have a new free plugin if you're interested called ", 'product-redirection-for-woocommerce'); ?><a href="https://wordpress.org/plugins/maintenance-mode-made-easy/" target="_blank"><?php echo esc_html__("Maintenance Mode Made Easy", 'product-redirection-for-woocommerce'); ?></a>. <?php echo esc_html__("We've discovered a lot of the free maintenance plugins don't handle stopping WooCommerce orders during downtime and many fail to alert search engines that you're temporarily unavailable, leaving your site vulnerable to SEO issues.", 'product-redirection-for-woocommerce'); ?></p>
      <p><?php echo esc_html__("We know it's been a minute since the last Product Redirection for WooCommerce update, so we'd love to hear what you think.", 'product-redirection-for-woocommerce'); ?></p>
      <p><a href="https://wordpress.org/support/plugin/product-redirection-for-woocommerce/" target="_blank"><?php echo esc_html__('Feature Request', 'product-redirection-for-woocommerce'); ?></a> | <a href="http://wordpress.org/support/plugin/product-redirection-for-woocommerce/reviews/#new-post" target="_blank"><?php echo esc_html__('Leave a Review', 'product-redirection-for-woocommerce'); ?></a></p>
    </div>
    <?php
  }
  
  /**
   * Notice for v1.2.1
   *
   * @return void
   */
  public function notice_121() {
    ?>
    <div class="notice notice-success is-dismissible product-redirection-for-woocommerce">
      <p><?php echo esc_html__("Product Redirection for WooCommerce has been updated. We've added the ability to quick and bulk edit products per request. We've also updated translations and migrated to PSR-4 standards that we use across a majority of our plugins.", 'product-redirection-for-woocommerce'); ?></p>
      <p><?php echo esc_html__("Speaking of plugins, we have a new free plugin if you're interested called ", 'product-redirection-for-woocommerce'); ?><a href="https://wordpress.org/plugins/maintenance-mode-made-easy/" target="_blank"><?php echo esc_html__("Maintenance Mode Made Easy", 'product-redirection-for-woocommerce'); ?></a>. <?php echo esc_html__("We've discovered a lot of the free maintenance plugins don't handle stopping WooCommerce orders during downtime and many fail to alert search engines that you're temporarily unavailable, leaving your site vulnerable to SEO issues.", 'product-redirection-for-woocommerce'); ?></p>
      <p><?php echo esc_html__("We know it's been a minute since the last Product Redirection for WooCommerce update, so we'd love to hear what you think.", 'product-redirection-for-woocommerce'); ?></p>
      <p><a href="https://wordpress.org/support/plugin/product-redirection-for-woocommerce/" target="_blank"><?php echo esc_html__('Feature Request', 'product-redirection-for-woocommerce'); ?></a> | <a href="http://wordpress.org/support/plugin/product-redirection-for-woocommerce/reviews/#new-post" target="_blank"><?php echo esc_html__('Leave a Review', 'product-redirection-for-woocommerce'); ?></a></p>
    </div>
    <?php
  }
  
  /**
   * Notice for v1.3.0
   *
   * @return void
   */
  public function notice_130() {
    ?>
    <div class="notice notice-success is-dismissible product-redirection-for-woocommerce">
      <h2><?php echo esc_html__('Pro Features Are Now Available for Free!', 'product-redirection-for-woocommerce'); ?></h2>
      <p><?php echo esc_html__("Thank you for your continued support. We've decided to bring the free and Pro versions of Product Redirection for WooCommerce together so we can focus on improving a single plugin while making more powerful features accessible to everyone.", 'product-redirection-for-woocommerce'); ?></p>
      <p><?php echo esc_html__('You now have access to previously premium features at no additional cost, including product notices, landing pages, automatic out-of-stock handling, and product recommendations.', 'product-redirection-for-woocommerce'); ?></p>
      <p><?php echo esc_html__('Product Redirection for WooCommerce is no longer dependent on Advanced Custom Fields. If Advanced Custom Fields was only being used by this plugin, you can safely remove it.', 'product-redirection-for-woocommerce'); ?></p>
      <p><?php echo esc_html__('Explore the updated settings and new options available on your products.', 'product-redirection-for-woocommerce'); ?></p>
      <p><a class="button" href="<?php echo esc_url(admin_url('admin.php?page=product-redirection-for-woocommerce')); ?>"><?php echo esc_html__('View Settings', 'product-redirection-for-woocommerce'); ?></a></p>
    </div>
    <?php
  }
  
  /**
   * Dismiss notice
   *
   * @return void
   */
  public function dismiss_notice() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nonce'])), 'prfw_dismiss_notice_nonce')) {
      Utils::send_error('Invalid session', 403);
    }

    if (!current_user_can('manage_options')) {
      Utils::send_error('Unauthorized', 401);
    }

    update_option('prfw_notice_dismissed_polyplugins', true);
  }

}
