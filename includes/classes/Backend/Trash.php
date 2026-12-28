<?php

namespace PolyPlugins\Product_Redirection_For_WooCommerce\Backend;

if (!defined('ABSPATH')) exit;

class Trash {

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
		if (get_option('trash_disable_prfw')) {
      add_action('wp_trash_post', array($this, 'trash_check'), 1);
      add_action('admin_notices', array($this, 'trash_blocked_notice'));
    }
  }
    
  /**
   * Checks if trashing
   *
   * @param  mixed $post_id
   * @return void
   */
  public function trash_check($post_id)
  {
    // wp_trash_post can run when no admin screen is set, so use the post type instead.
    if (get_post_type($post_id) == 'product') {
      set_transient('prfw_trash_blocked_' . get_current_user_id(), 1, 30);
      wp_redirect(admin_url('edit.php?post_type=product'));
      
      exit;
    }
  }

  /**
   * Show the blocked trash notice after the redirect.
   *
   * @return void
   */
  public function trash_blocked_notice() {
    $user_id = get_current_user_id();

    if (!get_transient('prfw_trash_blocked_' . $user_id)) {
      return;
    }

    delete_transient('prfw_trash_blocked_' . $user_id);
    echo '<div class="notice notice-error"><p>' . esc_html__('Deleting products is not allowed, please see the Redirection section on this page.', 'product-redirection-for-woocommerce') . '</p></div>';
  }

}
