<?php

namespace PolyPlugins\Product_Redirection_For_WooCommerce\Backend;

if (!defined('ABSPATH')) exit;

class Enqueue {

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
    add_action('admin_enqueue_scripts', array($this, 'enqueue'));
  }
  
  /**
   * Enqueue scripts and styles
   *
   * @return void
   */
  public function enqueue($hook_suffix) {
    $this->enqueue_styles();
    $this->enqueue_scripts();
    $this->enqueue_dismiss_notices();
    $this->enqueue_settings($hook_suffix);
  }
  
  /**
   * Enqueue styles
   *
   * @return void
   */
  private function enqueue_styles() {
    $screen = get_current_screen();

    if ($screen->post_type == 'product' && is_admin()) {
      wp_enqueue_style('product-admin-prfw', plugins_url('/assets/css/backend/product-admin.css', $this->plugin), array(), $this->version, false);
      wp_enqueue_style('sweet-alert-2', plugins_url('/assets/css/backend/sweetalert2.min.css', $this->plugin), array(), $this->version, false);
    }

    if ($screen->id == 'edit-product' && is_admin()) {
      wp_enqueue_style('quick-edit-prfw', plugins_url('/assets/css/backend/quick-edit.css', $this->plugin), array(), $this->version, false);
    }
  }
  
  /**
   * Enqueue scripts
   *
   * @return void
   */
  private function enqueue_scripts() {
    $screen = get_current_screen();

    if ($screen->post_type == 'product' && is_admin()) {
      $status             = get_query_var('post_status');
      $trash_disable_prfw = get_option('trash_disable_prfw') ? false : true;
      $trash_warning_prfw = get_option('trash_warning_prfw') ? true : false;

      wp_enqueue_script('product-admin-prfw', plugins_url('/assets/js/backend/product-admin.js', $this->plugin), array('jquery'), $this->version, true);
      wp_localize_script('product-admin-prfw', 'prfw_object',
        array(
          'siteurl'      => get_option('siteurl'),
          'trashdisable' => $trash_disable_prfw,
          'trashwarning' => $trash_warning_prfw,
          'poststatus'   => $status
        )
      );
      wp_set_script_translations('product-admin-prfw', 'product-redirection-for-woocommerce', plugin_dir_path($this->plugin) . '/languages/');

      wp_enqueue_script('sweet-alert-2', plugins_url('/assets/js/backend/sweetalert2.min.js', $this->plugin), array('jquery'), $this->version, false);
    }

    
    if ($screen->id == 'edit-product' && is_admin()) {
      wp_enqueue_script('quick-edit-prfw', plugins_url('/assets/js/backend/quick-edit.js', $this->plugin), array('jquery'), $this->version, true);
    }
  }

  /**
   * Enqueue scripts
   *
   * @return void
   */
  private function enqueue_dismiss_notices() {
    wp_enqueue_style('product-admin-prfw', plugins_url('/assets/css/backend/product-admin.css', $this->plugin), array(), $this->version, false);
    wp_enqueue_script('dismiss-notices-prfw', plugins_url('/assets/js/backend/dismiss-notices.js', $this->plugin), array('jquery'), $this->version, true);
    // Use a separate object name so this does not overwrite product admin trash settings.
    wp_localize_script(
      'dismiss-notices-prfw',
      'prfw_dismiss_object',
      array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('prfw_dismiss_notice_nonce')
      )
    );
  }

  /**
   * Enqueue settings screen assets
   *
   * @param  string $hook_suffix The current admin page hook.
   * @return void
   */
  private function enqueue_settings($hook_suffix) {
    $is_settings = ($hook_suffix === 'woocommerce_page_product-redirection-for-woocommerce');
    $is_plugins  = ($hook_suffix === 'plugins.php');

    if (!$is_settings && !$is_plugins) {
      return;
    }

    wp_enqueue_style('prfw-settings', plugins_url('/assets/css/backend/settings.css', $this->plugin), array(), $this->version, false);

    if (!$is_settings) {
      return;
    }

    wp_enqueue_script('prfw-settings', plugins_url('/assets/js/backend/settings.js', $this->plugin), array('jquery'), $this->version, true);
  }

}
