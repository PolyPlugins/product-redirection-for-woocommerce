<?php

namespace PolyPlugins\Product_Redirection_For_WooCommerce\Backend;

if (!defined('ABSPATH')) exit;

class Fields {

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
    add_action('add_meta_boxes', array($this, 'add_meta_box'));
    add_action('save_post_product', array($this, 'save_fields'), 10, 2);
  }
  
  /**
   * Add product fields meta box
   *
   * @return void
   */
  public function add_meta_box() {
    add_meta_box(
      'prfw-product-fields',
      __('Redirection and Notices', 'product-redirection-for-woocommerce'),
      array($this, 'render_meta_box'),
      'product',
      'normal',
      'default'
    );
  }
  
  /**
   * Render product fields
   *
   * @param  mixed $post
   * @return void
   */
  public function render_meta_box($post) {
    $enable_prfw              = get_post_meta($post->ID, 'enable_prfw', true);
    $notice_prfw              = get_post_meta($post->ID, 'notice_prfw', true);
    $notice_recommended_prfw  = get_post_meta($post->ID, 'notice_recommended_prfw', true);
    $page_prfw                = get_post_meta($post->ID, 'page_prfw', true);
    $redirect_type_prfw       = get_post_meta($post->ID, 'redirect_type_prfw', true);
    $redirect_to_prfw         = get_post_meta($post->ID, 'redirect_to_prfw', true);
    $redirect_url_prfw        = get_post_meta($post->ID, 'redirect_url_prfw', true);

    if (!$enable_prfw) {
      $enable_prfw = 'Disabled';
    }

    if (!$notice_prfw) {
      $notice_prfw = __('This product is no longer available, you can find similar products in our', 'product-redirection-for-woocommerce');
    }

    if (!$notice_recommended_prfw) {
      $notice_recommended_prfw = 'disabled';
    }

    if (!$page_prfw) {
      $page_prfw = __('This product is no longer available, you can find similar products below.', 'product-redirection-for-woocommerce');
    }

    if (!$redirect_type_prfw) {
      $redirect_type_prfw = '301';
    }

    if (!$redirect_to_prfw) {
      $redirect_to_prfw = "This Product's Category";
    }

    wp_nonce_field('prfw_product_fields', 'prfw_product_fields_nonce');
    ?>
    <div class="prfw-product-fields">
      <p class="prfw-product-fields__help"><?php esc_html_e('To retain SEO it is recommended to use a notice or page instead of a straight redirect. Potential customers may not understand why they were redirected and assume the website is broken, thus returning to the search engine and affecting bounce rates.', 'product-redirection-for-woocommerce'); ?></p>
      <div class="prfw-product-fields__row">
        <span class="prfw-product-fields__label"><?php esc_html_e('Enable', 'product-redirection-for-woocommerce'); ?></span>
        <div class="prfw-product-fields__choices">
          <label><input type="radio" name="enable_prfw" value="Disabled" <?php checked($enable_prfw, 'Disabled'); ?> /> <?php esc_html_e('Disabled', 'product-redirection-for-woocommerce'); ?></label>
          <label><input type="radio" name="enable_prfw" value="Notice" <?php checked($enable_prfw, 'Notice'); ?> /> <?php esc_html_e('Notice', 'product-redirection-for-woocommerce'); ?></label>
          <label><input type="radio" name="enable_prfw" value="Redirect" <?php checked($enable_prfw, 'Redirect'); ?> /> <?php esc_html_e('Redirect', 'product-redirection-for-woocommerce'); ?></label>
          <label><input type="radio" name="enable_prfw" value="Landing Page" <?php checked($enable_prfw, 'Landing Page'); ?> /> <?php esc_html_e('Landing Page', 'product-redirection-for-woocommerce'); ?></label>
        </div>
      </div>
      <div class="prfw-product-fields__row prfw-field-notice<?php echo ($enable_prfw === 'Notice') ? ' is-visible' : ''; ?>">
        <label class="prfw-product-fields__label" for="notice_prfw"><?php esc_html_e('Notice', 'product-redirection-for-woocommerce'); ?></label>
        <textarea name="notice_prfw" id="notice_prfw" rows="4"><?php echo esc_textarea($notice_prfw); ?></textarea>
        <p class="prfw-product-fields__help"><?php esc_html_e('This sentence is purposely cut off. Default it will render as "This product is no longer available, you can find similar products in our GLASSES category" with GLASSES being replaced with the name and link to this current product\'s category.', 'product-redirection-for-woocommerce'); ?></p>
      </div>
      <div class="prfw-product-fields__row prfw-field-notice<?php echo ($enable_prfw === 'Notice') ? ' is-visible' : ''; ?>">
        <span class="prfw-product-fields__label"><?php esc_html_e('Recommended Products', 'product-redirection-for-woocommerce'); ?></span>
        <div class="prfw-product-fields__choices">
          <label><input type="radio" name="notice_recommended_prfw" value="enabled" <?php checked($notice_recommended_prfw, 'enabled'); ?> /> <?php esc_html_e('Enabled', 'product-redirection-for-woocommerce'); ?></label>
          <label><input type="radio" name="notice_recommended_prfw" value="disabled" <?php checked($notice_recommended_prfw, 'disabled'); ?> /> <?php esc_html_e('Disabled', 'product-redirection-for-woocommerce'); ?></label>
        </div>
        <p class="prfw-product-fields__help"><?php esc_html_e('This will pull products from the parent category and display them below the notice.', 'product-redirection-for-woocommerce'); ?></p>
      </div>
      <div class="prfw-product-fields__row prfw-field-landing<?php echo ($enable_prfw === 'Landing Page') ? ' is-visible' : ''; ?>">
        <label class="prfw-product-fields__label" for="page_prfw"><?php esc_html_e('Page', 'product-redirection-for-woocommerce'); ?></label>
        <textarea name="page_prfw" id="page_prfw" rows="4"><?php echo esc_textarea($page_prfw); ?></textarea>
        <p class="prfw-product-fields__help"><?php esc_html_e('This is similar to a 404 page, but giving customers options for recommended products using the WooCommerce category shortcode. This should hopefully help with bounce rates if you simply can\'t add a notice. The logic here is if a customer comes to a 404 page from a search engine, they will return to the search engine to continue their search, thus resulting in increased bounce rates.', 'product-redirection-for-woocommerce'); ?></p>
      </div>
      <div class="prfw-product-fields__row prfw-field-redirect<?php echo ($enable_prfw === 'Redirect') ? ' is-visible' : ''; ?>">
        <label class="prfw-product-fields__label" for="redirect_type_prfw"><?php esc_html_e('Redirect Type', 'product-redirection-for-woocommerce'); ?></label>
        <select name="redirect_type_prfw" id="redirect_type_prfw">
          <option value="301" <?php selected($redirect_type_prfw, '301'); ?>><?php esc_html_e('Permanent', 'product-redirection-for-woocommerce'); ?></option>
          <option value="302" <?php selected($redirect_type_prfw, '302'); ?>><?php esc_html_e('Temporary', 'product-redirection-for-woocommerce'); ?></option>
        </select>
        <p class="prfw-product-fields__help"><?php esc_html_e('It is recommended to use Permanent if this product is never coming back and Temporary if the product is coming back.', 'product-redirection-for-woocommerce'); ?></p>
      </div>
      <div class="prfw-product-fields__row prfw-field-redirect<?php echo ($enable_prfw === 'Redirect') ? ' is-visible' : ''; ?>">
        <label class="prfw-product-fields__label" for="redirect_to_prfw"><?php esc_html_e('Redirect To', 'product-redirection-for-woocommerce'); ?></label>
        <select name="redirect_to_prfw" id="redirect_to_prfw">
          <option value="This Product's Category" <?php selected($redirect_to_prfw, "This Product's Category"); ?>><?php esc_html_e("This Product's Category", 'product-redirection-for-woocommerce'); ?></option>
          <option value="Custom" <?php selected($redirect_to_prfw, 'Custom'); ?>><?php esc_html_e('Custom', 'product-redirection-for-woocommerce'); ?></option>
        </select>
      </div>
      <div class="prfw-product-fields__row prfw-field-redirect-url<?php echo ($enable_prfw === 'Redirect' && $redirect_to_prfw === 'Custom') ? ' is-visible' : ''; ?>">
        <label class="prfw-product-fields__label" for="redirect_url_prfw"><?php esc_html_e('Redirect URL', 'product-redirection-for-woocommerce'); ?></label>
        <input type="url" name="redirect_url_prfw" id="redirect_url_prfw" value="<?php echo esc_attr($redirect_url_prfw); ?>" />
      </div>
    </div>
    <?php
  }
  
  /**
   * Save product fields
   *
   * @param  mixed $post_id
   * @param  mixed $post
   * @return void
   */
  public function save_fields($post_id, $post) {
    $nonce = isset($_POST['prfw_product_fields_nonce']) ? sanitize_text_field(wp_unslash($_POST['prfw_product_fields_nonce'])) : '';

    if (!wp_verify_nonce($nonce, 'prfw_product_fields')) {
      return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
      return;
    }

    if (!current_user_can('edit_product', $post_id)) {
      return;
    }

    $enable_prfw             = isset($_POST['enable_prfw']) ? sanitize_text_field(wp_unslash($_POST['enable_prfw'])) : 'Disabled';
    $notice_prfw             = isset($_POST['notice_prfw']) ? wp_kses_post(wp_unslash($_POST['notice_prfw'])) : '';
    $notice_recommended_prfw = isset($_POST['notice_recommended_prfw']) ? sanitize_text_field(wp_unslash($_POST['notice_recommended_prfw'])) : 'disabled';
    $page_prfw               = isset($_POST['page_prfw']) ? wp_kses_post(wp_unslash($_POST['page_prfw'])) : '';
    $redirect_type_prfw      = isset($_POST['redirect_type_prfw']) ? sanitize_text_field(wp_unslash($_POST['redirect_type_prfw'])) : '301';
    $redirect_to_prfw        = isset($_POST['redirect_to_prfw']) ? sanitize_text_field(wp_unslash($_POST['redirect_to_prfw'])) : "This Product's Category";
    $redirect_url_prfw       = isset($_POST['redirect_url_prfw']) ? sanitize_url(wp_unslash($_POST['redirect_url_prfw'])) : '';

    update_post_meta($post_id, 'enable_prfw', $this->sanitize_enable($enable_prfw));
    update_post_meta($post_id, 'notice_prfw', $notice_prfw);
    update_post_meta($post_id, 'notice_recommended_prfw', $this->sanitize_recommended($notice_recommended_prfw));
    update_post_meta($post_id, 'page_prfw', $page_prfw);
    update_post_meta($post_id, 'redirect_type_prfw', $this->sanitize_redirect_type($redirect_type_prfw));
    update_post_meta($post_id, 'redirect_to_prfw', $this->sanitize_redirect_to($redirect_to_prfw));
    update_post_meta($post_id, 'redirect_url_prfw', $redirect_url_prfw);
  }
  
  /**
   * Sanitize enable value
   *
   * @param  mixed $value
   * @return string
   */
  private function sanitize_enable($value) {
    $allowed = array('Disabled', 'Notice', 'Redirect', 'Landing Page');

    if (!in_array($value, $allowed, true)) {
      return 'Disabled';
    }

    return $value;
  }
  
  /**
   * Sanitize recommended products value
   *
   * @param  mixed $value
   * @return string
   */
  private function sanitize_recommended($value) {
    if ($value !== 'enabled') {
      return 'disabled';
    }

    return 'enabled';
  }
  
  /**
   * Sanitize redirect type
   *
   * @param  mixed $value
   * @return string
   */
  private function sanitize_redirect_type($value) {
    if ($value !== '302') {
      return '301';
    }

    return '302';
  }
  
  /**
   * Sanitize redirect to value
   *
   * @param  mixed $value
   * @return string
   */
  private function sanitize_redirect_to($value) {
    if ($value !== 'Custom') {
      return "This Product's Category";
    }

    return 'Custom';
  }

}
