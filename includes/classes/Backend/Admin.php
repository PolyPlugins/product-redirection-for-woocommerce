<?php

namespace PolyPlugins\Product_Redirection_For_WooCommerce\Backend;

if (!defined('ABSPATH')) exit;

class Admin {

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
    add_action('admin_init', array($this, 'register_fields'));
    add_action('admin_menu', array($this, 'register_settings_page'));
    // Display cta links on plugin page
    add_action('plugin_action_links_' . plugin_basename($this->plugin), array($this, 'plugin_action_links_prfw'));
    add_action('plugin_row_meta', array($this, 'plugin_meta_links_prfw'), 10, 4);
  }
    
  /**
   * Register settings page
   *
   * @return void
   */
  public function register_settings_page() {
    add_submenu_page('woocommerce', __('Product Redirection for WooCommerce Settings', 'product-redirection-for-woocommerce'), __('Redirection', 'product-redirection-for-woocommerce'), 'administrator', 'product-redirection-for-woocommerce', array($this, 'settings_page'));
  }
  
  /**
   * Settings page
   *
   * @return void
   */
  public function settings_page() {
    ?>
    <div class="wrap prfw-settings">
      <?php settings_errors(); ?>
      <?php // Core moves admin notices after this. The title lives inside the header row, so without this marker notices sit beside Save Changes. ?>
      <hr class="wp-header-end" />
      <form action="options.php" method="post">
        <?php settings_fields('prfw-settings'); ?>
        <div class="prfw-settings__layout">
          <div class="prfw-settings__workspace">
            <div class="prfw-settings__header">
              <div class="prfw-settings__logo">
                <img class="prfw-settings__logo-img" src="<?php echo esc_url(plugins_url('/assets/img/icon.png', $this->plugin)); ?>" alt="<?php esc_attr_e('Product Redirection for WooCommerce', 'product-redirection-for-woocommerce'); ?>" width="48" height="48" />
                <img class="prfw-settings__logo-icon" src="<?php echo esc_url(plugins_url('/assets/img/icon.png', $this->plugin)); ?>" alt="" width="48" height="48" />
              </div>
              <div class="prfw-settings__heading">
                <div class="prfw-settings__heading-text">
                  <h1 class="prfw-settings__title" id="prfw-active-title"><?php esc_html_e('General', 'product-redirection-for-woocommerce'); ?></h1>
                  <p class="prfw-settings__summary" id="prfw-active-summary"><?php esc_html_e('Control trash warnings and product deletion.', 'product-redirection-for-woocommerce'); ?></p>
                </div>
                <button type="submit" class="prfw-save"><?php esc_html_e('Save Changes', 'product-redirection-for-woocommerce'); ?></button>
              </div>
            </div>
            <div class="prfw-settings__body">
              <nav class="prfw-nav" aria-label="<?php esc_attr_e('Settings sections', 'product-redirection-for-woocommerce'); ?>">
                <div class="prfw-nav__list" role="tablist">
                  <button type="button" class="prfw-nav__tab is-active" id="prfw-tab-general" role="tab" data-tab="#prfw-panel-general" data-description="<?php esc_attr_e('Control trash warnings and product deletion.', 'product-redirection-for-woocommerce'); ?>" aria-controls="prfw-panel-general" aria-selected="true">
                    <span class="dashicons dashicons-admin-settings" aria-hidden="true"></span>
                    <span class="prfw-nav__label"><?php esc_html_e('General', 'product-redirection-for-woocommerce'); ?></span>
                  </button>
                  <button type="button" class="prfw-nav__tab" id="prfw-tab-out-of-stock" role="tab" data-tab="#prfw-panel-out-of-stock" data-description="<?php esc_attr_e('Handle out of stock products and recommendations.', 'product-redirection-for-woocommerce'); ?>" aria-controls="prfw-panel-out-of-stock" aria-selected="false">
                    <span class="dashicons dashicons-archive" aria-hidden="true"></span>
                    <span class="prfw-nav__label"><?php esc_html_e('Out of Stock', 'product-redirection-for-woocommerce'); ?></span>
                  </button>
                  <button type="button" class="prfw-nav__tab" id="prfw-tab-support" role="tab" data-tab="#prfw-panel-support" data-description="<?php esc_attr_e('Get help, report issues, or share feedback.', 'product-redirection-for-woocommerce'); ?>" aria-controls="prfw-panel-support" aria-selected="false">
                    <span class="dashicons dashicons-sos" aria-hidden="true"></span>
                    <span class="prfw-nav__label"><?php esc_html_e('Support', 'product-redirection-for-woocommerce'); ?></span>
                  </button>
                </div>
              </nav>
              <div class="prfw-main">
                <section id="prfw-panel-general" class="prfw-panel is-active" role="tabpanel" aria-labelledby="prfw-active-title">
                  <div class="prfw-general__settings">
                    <?php $this->render_toggle_card('trash_warning_prfw', __('Popup', 'product-redirection-for-woocommerce'), __('Enable the popup that displays when you click trash or delete on a product?', 'product-redirection-for-woocommerce')); ?>
                    <?php $this->render_toggle_card('trash_disable_prfw', __('Disable Trash / Deletion', 'product-redirection-for-woocommerce'), __('Disable deleting products?', 'product-redirection-for-woocommerce')); ?>
                  </div>
                </section>
                <section id="prfw-panel-out-of-stock" class="prfw-panel" role="tabpanel" aria-labelledby="prfw-active-title" hidden>
                  <div class="prfw-general__settings">
                    <?php $this->render_toggle_card('stock_notice_toggle_prfw', __('Out of Stock', 'product-redirection-for-woocommerce'), __('This will enable handling for out of stock products.', 'product-redirection-for-woocommerce')); ?>
                    <article class="prfw-general__card">
                      <h3 class="prfw-general__card-title"><?php esc_html_e('Out of Stock Notice', 'product-redirection-for-woocommerce'); ?></h3>
                      <textarea name="stock_notice_prfw" id="stock_notice_prfw" rows="7"><?php echo esc_textarea(get_option('stock_notice_prfw')); ?></textarea>
                      <p class="prfw-general__help"><?php esc_html_e('This notice will display for out of stock products. The end is completed by PRFW.', 'product-redirection-for-woocommerce'); ?></p>
                      <p class="prfw-general__help"><?php esc_html_e('Example: This product is out of stock, you can find similar products in our Glasses category.', 'product-redirection-for-woocommerce'); ?></p>
                    </article>
                    <?php $this->render_toggle_card('stock_recommendations_toggle_prfw', __('Out of Stock Recommendations', 'product-redirection-for-woocommerce'), __('This uses WooCommerce Product Shortcode to display products from the parent category for out of stock products.', 'product-redirection-for-woocommerce')); ?>
                    <article class="prfw-general__card">
                      <h3 class="prfw-general__card-title"><?php esc_html_e('Out of Stock Recommendations Product Count', 'product-redirection-for-woocommerce'); ?></h3>
                      <input type="number" name="stock_recommendations_count_prfw" id="stock_recommendations_count_prfw" value="<?php echo esc_attr(get_option('stock_recommendations_count_prfw')); ?>" />
                      <p class="prfw-general__help"><?php esc_html_e('How many recommended products do you wish to display.', 'product-redirection-for-woocommerce'); ?></p>
                    </article>
                    <article class="prfw-general__card">
                      <h3 class="prfw-general__card-title"><?php esc_html_e('Out of Stock Recommendations Location', 'product-redirection-for-woocommerce'); ?></h3>
                      <?php $this->render_location_field(); ?>
                      <p class="prfw-general__help"><?php esc_html_e('Choose the hook you want the Product Recommendations to use.', 'product-redirection-for-woocommerce'); ?></p>
                    </article>
                  </div>
                </section>
                <section id="prfw-panel-support" class="prfw-panel" role="tabpanel" aria-labelledby="prfw-active-title" hidden>
                  <?php $this->support_panel_render(); ?>
                </section>
              </div>
              <div class="prfw-settings__savebar">
                <button type="submit" class="prfw-save"><?php esc_html_e('Save Changes', 'product-redirection-for-woocommerce'); ?></button>
              </div>
            </div>
          </div>
          <div class="prfw-cta-stack">
            <?php $this->cta_card_render(); ?>
            <?php $this->plugin_slider_render(); ?>
          </div>
        </div>
      </form>
    </div>
    <?php
  }

  /**
   * Render a toggle setting card.
   *
   * @param  string $id    Option name and field id.
   * @param  string $label Visible label.
   * @param  string $help  Description.
   * @return void
   */
  private function render_toggle_card($id, $label, $help) {
    ?>
    <article class="prfw-general__card">
      <div class="prfw-general__card-head">
        <div>
          <h3 class="prfw-general__card-title"><?php echo esc_html($label); ?></h3>
          <p class="prfw-general__help"><?php echo esc_html($help); ?></p>
        </div>
        <label class="prfw-toggle" for="<?php echo esc_attr($id); ?>">
          <input type="hidden" name="<?php echo esc_attr($id); ?>" value="0" />
          <input type="checkbox" name="<?php echo esc_attr($id); ?>" id="<?php echo esc_attr($id); ?>" value="1" <?php checked(1, get_option($id), true); ?> />
          <span class="prfw-toggle__switch" aria-hidden="true"></span>
          <span class="screen-reader-text"><?php echo esc_html($label); ?></span>
        </label>
      </div>
    </article>
    <?php
  }

  /**
   * Render the recommendations location field.
   *
   * @return void
   */
  private function render_location_field() {
    $selected = get_option('stock_recommendations_location_prfw');
    $options  = $this->get_location_options();
    ?>
    <select name="stock_recommendations_location_prfw" id="stock_recommendations_location_prfw">
      <?php foreach ($options as $value => $label) { ?>
        <option value="<?php echo esc_attr($value); ?>" <?php selected($selected, $value); ?>><?php echo esc_html($label); ?></option>
      <?php } ?>
    </select>
    <?php
  }

  /**
   * Allowed recommendation locations.
   *
   * @return array
   */
  private function get_location_options() {
    return array(
      'woocommerce_before_single_product'         => __('Before Product', 'product-redirection-for-woocommerce'),
      'woocommerce_before_single_product_summary' => __('Before Product Summary', 'product-redirection-for-woocommerce'),
      'woocommerce_single_product_summary'        => __('Product Summary', 'product-redirection-for-woocommerce'),
      'woocommerce_before_add_to_cart_form'       => __('Before Add to Cart Form', 'product-redirection-for-woocommerce'),
      'woocommerce_after_add_to_cart_quantity'    => __('Before Add to Cart Button', 'product-redirection-for-woocommerce'),
      'woocommerce_after_add_to_cart_button'      => __('After Add to Cart Button', 'product-redirection-for-woocommerce'),
      'woocommerce_after_add_to_cart_form'        => __('After Add to Cart Form', 'product-redirection-for-woocommerce'),
      'woocommerce_after_single_product_summary'  => __('After Product Summary', 'product-redirection-for-woocommerce'),
      'woocommerce_product_thumbnails'            => __('After Product Thumbnails', 'product-redirection-for-woocommerce'),
    );
  }

  /**
   * Render the support tab.
   *
   * @return void
   */
  private function support_panel_render() {
    $plugin_version    = $this->version;
    $wordpress_version = get_bloginfo('version');
    $php_version       = PHP_VERSION;
    $copy_text         = 'Product Redirection for WooCommerce version: ' . $plugin_version . "\n" . 'WordPress version: ' . $wordpress_version . "\n" . 'PHP version: ' . $php_version;
    $forum_url         = 'https://wordpress.org/support/plugin/product-redirection-for-woocommerce/';
    $new_topic_url     = 'https://wordpress.org/support/plugin/product-redirection-for-woocommerce/#new-post';
    $review_url        = 'https://wordpress.org/support/plugin/product-redirection-for-woocommerce/reviews/#new-post';
    ?>
    <div class="prfw-support">
      <h2 class="prfw-support__title"><?php esc_html_e('How can we help?', 'product-redirection-for-woocommerce'); ?></h2>
      <p class="prfw-support__intro"><?php esc_html_e('Get help with Product Redirection for WooCommerce, report issues, or share your feedback.', 'product-redirection-for-woocommerce'); ?></p>
      <div class="prfw-support__cards">
        <article class="prfw-support__card">
          <h3 class="prfw-support__card-title"><span class="dashicons dashicons-sos" aria-hidden="true"></span><?php esc_html_e('Get Support', 'product-redirection-for-woocommerce'); ?></h3>
          <p class="prfw-support__card-text"><?php esc_html_e('Visit the WordPress support forum to ask questions or get help.', 'product-redirection-for-woocommerce'); ?></p>
          <a class="prfw-support__button" href="<?php echo esc_url($forum_url); ?>" target="_blank" rel="noopener noreferrer">
            <?php esc_html_e('Visit Support Forum', 'product-redirection-for-woocommerce'); ?>
          </a>
        </article>
        <article class="prfw-support__card">
          <h3 class="prfw-support__card-title"><span class="dashicons dashicons-warning" aria-hidden="true"></span><?php esc_html_e('Report a Bug', 'product-redirection-for-woocommerce'); ?></h3>
          <p class="prfw-support__card-text"><?php esc_html_e('Found something that isn\'t working as expected? Let us know.', 'product-redirection-for-woocommerce'); ?></p>
          <a class="prfw-support__button" href="<?php echo esc_url($new_topic_url); ?>" target="_blank" rel="noopener noreferrer">
            <?php esc_html_e('Report an Issue', 'product-redirection-for-woocommerce'); ?>
          </a>
        </article>
        <article class="prfw-support__card">
          <h3 class="prfw-support__card-title"><span class="dashicons dashicons-lightbulb" aria-hidden="true"></span><?php esc_html_e('Request a Feature', 'product-redirection-for-woocommerce'); ?></h3>
          <p class="prfw-support__card-text"><?php esc_html_e('Have an idea to make Product Redirection for WooCommerce better?', 'product-redirection-for-woocommerce'); ?></p>
          <a class="prfw-support__button" href="<?php echo esc_url($new_topic_url); ?>" target="_blank" rel="noopener noreferrer">
            <?php esc_html_e('Share an Idea', 'product-redirection-for-woocommerce'); ?>
          </a>
        </article>
      </div>
      <div class="prfw-support__lower">
        <article class="prfw-support__card">
          <h3 class="prfw-support__card-title"><span class="dashicons dashicons-editor-ul" aria-hidden="true"></span><?php esc_html_e('System Information', 'product-redirection-for-woocommerce'); ?></h3>
          <dl class="prfw-support__info">
            <div class="prfw-support__row">
              <dt><?php esc_html_e('Product Redirection for WooCommerce version', 'product-redirection-for-woocommerce'); ?></dt>
              <dd><?php echo esc_html($plugin_version); ?></dd>
            </div>
            <div class="prfw-support__row">
              <dt><?php esc_html_e('WordPress version', 'product-redirection-for-woocommerce'); ?></dt>
              <dd><?php echo esc_html($wordpress_version); ?></dd>
            </div>
            <div class="prfw-support__row">
              <dt><?php esc_html_e('PHP version', 'product-redirection-for-woocommerce'); ?></dt>
              <dd><?php echo esc_html($php_version); ?></dd>
            </div>
          </dl>
          <button type="button" class="prfw-support__button prfw-support__button--ghost prfw-support__copy" data-copy="<?php echo esc_attr($copy_text); ?>" data-copied="<?php esc_attr_e('Copied', 'product-redirection-for-woocommerce'); ?>">
            <span class="prfw-support__copy-label"><?php esc_html_e('Copy System Info', 'product-redirection-for-woocommerce'); ?></span>
          </button>
        </article>
        <article class="prfw-support__card prfw-support__card--review">
          <h3 class="prfw-support__card-title"><span class="dashicons dashicons-heart" aria-hidden="true"></span><?php esc_html_e('Enjoying Product Redirection for WooCommerce?', 'product-redirection-for-woocommerce'); ?></h3>
          <div class="prfw-support__stars" role="group" aria-label="<?php esc_attr_e('Rate Product Redirection for WooCommerce', 'product-redirection-for-woocommerce'); ?>">
            <button type="button" class="prfw-support__star dashicons dashicons-star-empty" data-rating="1" aria-haspopup="dialog">
              <span class="screen-reader-text"><?php esc_html_e('1 star', 'product-redirection-for-woocommerce'); ?></span>
            </button>
            <button type="button" class="prfw-support__star dashicons dashicons-star-empty" data-rating="2" aria-haspopup="dialog">
              <span class="screen-reader-text"><?php esc_html_e('2 stars', 'product-redirection-for-woocommerce'); ?></span>
            </button>
            <button type="button" class="prfw-support__star dashicons dashicons-star-empty" data-rating="3" aria-haspopup="dialog">
              <span class="screen-reader-text"><?php esc_html_e('3 stars', 'product-redirection-for-woocommerce'); ?></span>
            </button>
            <a class="prfw-support__star dashicons dashicons-star-empty" data-rating="4" href="<?php echo esc_url($review_url); ?>" target="_blank" rel="noopener noreferrer">
              <span class="screen-reader-text"><?php esc_html_e('4 stars', 'product-redirection-for-woocommerce'); ?></span>
            </a>
            <a class="prfw-support__star dashicons dashicons-star-empty" data-rating="5" href="<?php echo esc_url($review_url); ?>" target="_blank" rel="noopener noreferrer">
              <span class="screen-reader-text"><?php esc_html_e('5 stars', 'product-redirection-for-woocommerce'); ?></span>
            </a>
          </div>
          <a class="prfw-support__button" href="<?php echo esc_url($review_url); ?>" target="_blank" rel="noopener noreferrer">
            <?php esc_html_e('Leave a Review', 'product-redirection-for-woocommerce'); ?>
          </a>
        </article>
      </div>
      <dialog class="prfw-review-prompt" aria-labelledby="prfw-review-prompt-title" aria-describedby="prfw-review-prompt-text">
        <h2 class="prfw-review-prompt__title" id="prfw-review-prompt-title"><?php esc_html_e('We strive to provide top-notch plugins', 'product-redirection-for-woocommerce'); ?></h2>
        <p class="prfw-review-prompt__text" id="prfw-review-prompt-text"><?php esc_html_e("We'd love to try to make your experience better. Would you be willing to reach out directly to us for help?", 'product-redirection-for-woocommerce'); ?></p>
        <div class="prfw-review-prompt__actions">
          <a class="prfw-support__button prfw-review-prompt__close" href="<?php echo esc_url($review_url); ?>" target="_blank" rel="noopener noreferrer">
            <?php esc_html_e('Not Now', 'product-redirection-for-woocommerce'); ?>
          </a>
          <a class="prfw-support__button prfw-review-prompt__reach" href="<?php echo esc_url('https://www.polyplugins.com/contact/'); ?>" target="_blank" rel="noopener noreferrer">
            <?php esc_html_e('Reach Out', 'product-redirection-for-woocommerce'); ?>
          </a>
        </div>
      </dialog>
    </div>
    <?php
  }

  /**
   * Render the Poly Plugins card.
   *
   * @return void
   */
  private function cta_card_render() {
    ?>
    <aside class="prfw-cta">
      <div class="prfw-cta__brand">
        <div class="prfw-cta__brand-top">
          <img class="prfw-cta__logo" src="<?php echo esc_url(plugins_url('/assets/img/logo.png', $this->plugin)); ?>" alt="<?php esc_attr_e('Poly Plugins', 'product-redirection-for-woocommerce'); ?>" width="60" />
        </div>
        <h2 class="prfw-cta__title"><?php esc_html_e('Need Custom WordPress Work?', 'product-redirection-for-woocommerce'); ?></h2>
        <p class="prfw-cta__desc"><?php esc_html_e('Poly Plugins builds WordPress and WooCommerce plugins and can help with custom development, setup, and support.', 'product-redirection-for-woocommerce'); ?></p>
      </div>
      <div class="prfw-cta__body">
        <ul class="prfw-cta__benefits">
          <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('Custom WordPress and WooCommerce development', 'product-redirection-for-woocommerce'); ?></li>
          <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('Plugin setup and troubleshooting', 'product-redirection-for-woocommerce'); ?></li>
          <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('Support from a USA based team', 'product-redirection-for-woocommerce'); ?></li>
        </ul>
        <a class="prfw-cta__button" href="<?php echo esc_url('https://www.polyplugins.com/contact/'); ?>" target="_blank" rel="noopener noreferrer">
          <?php esc_html_e('Contact Poly Plugins', 'product-redirection-for-woocommerce'); ?>
          <span class="dashicons dashicons-arrow-right-alt" aria-hidden="true"></span>
        </a>
        <hr class="prfw-cta__rule" />
        <p class="prfw-cta__location"><?php esc_html_e('Based in Chattanooga, Tennessee', 'product-redirection-for-woocommerce'); ?></p>
      </div>
    </aside>
    <?php
  }

  /**
   * Render the recommended plugins slider.
   *
   * @return void
   */
  private function plugin_slider_render() {
    ?>
    <aside class="prfw-plugins" aria-roledescription="carousel" aria-label="<?php esc_attr_e('Other plugins', 'product-redirection-for-woocommerce'); ?>">
      <div class="prfw-cta__brand prfw-plugins__header">
        <h2 class="prfw-cta__title"><?php esc_html_e('Explore Our Other Plugins', 'product-redirection-for-woocommerce'); ?></h2>
      </div>
      <div class="prfw-plugins__viewport">
        <div class="prfw-plugins__track">
          <div class="prfw-plugins__slide">
            <img class="prfw-plugins__icon" src="<?php echo esc_url(plugins_url('/assets/img/plugins/speedy-search.png', $this->plugin)); ?>" alt="" width="72" height="72" />
            <h3 class="prfw-plugins__name"><?php esc_html_e('Snappy Search', 'product-redirection-for-woocommerce'); ?></h3>
            <p class="prfw-plugins__summary"><?php esc_html_e('A fast, lightweight search plugin powered by TNTSearch, indexing posts for near instant, accurate results.', 'product-redirection-for-woocommerce'); ?></p>
            <ul class="prfw-cta__benefits">
              <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('Near instant AJAX search results', 'product-redirection-for-woocommerce'); ?></li>
              <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('Indexes posts for accurate matching', 'product-redirection-for-woocommerce'); ?></li>
              <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('Lightweight and easy to add', 'product-redirection-for-woocommerce'); ?></li>
            </ul>
            <a class="prfw-cta__button" href="https://wordpress.org/plugins/speedy-search/" target="_blank" rel="noopener noreferrer">
              <?php esc_html_e('Check Out Plugin', 'product-redirection-for-woocommerce'); ?>
              <span class="dashicons dashicons-arrow-right-alt" aria-hidden="true"></span>
            </a>
          </div>
          <div class="prfw-plugins__slide">
            <img class="prfw-plugins__icon" src="<?php echo esc_url(plugins_url('/assets/img/plugins/maintenance-mode-made-easy.png', $this->plugin)); ?>" alt="" width="72" height="72" />
            <h3 class="prfw-plugins__name"><?php esc_html_e('Maintenance Mode Made Easy', 'product-redirection-for-woocommerce'); ?></h3>
            <p class="prfw-plugins__summary"><?php esc_html_e('A lightweight plugin that makes managing site downtime easy. Send 503 headers, track with Google Analytics, prevent WooCommerce orders, and more.', 'product-redirection-for-woocommerce'); ?></p>
            <ul class="prfw-cta__benefits">
              <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('Send 503 headers during downtime', 'product-redirection-for-woocommerce'); ?></li>
              <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('Prevent WooCommerce orders', 'product-redirection-for-woocommerce'); ?></li>
              <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('Toggle maintenance from the admin bar', 'product-redirection-for-woocommerce'); ?></li>
            </ul>
            <a class="prfw-cta__button" href="https://wordpress.org/plugins/maintenance-mode-made-easy/" target="_blank" rel="noopener noreferrer">
              <?php esc_html_e('Check Out Plugin', 'product-redirection-for-woocommerce'); ?>
              <span class="dashicons dashicons-arrow-right-alt" aria-hidden="true"></span>
            </a>
          </div>
          <div class="prfw-plugins__slide">
            <img class="prfw-plugins__icon" src="<?php echo esc_url(plugins_url('/assets/img/plugins/sync-mautic.png', $this->plugin)); ?>" alt="" width="72" height="72" />
            <h3 class="prfw-plugins__name"><?php esc_html_e('Sync Mautic', 'product-redirection-for-woocommerce'); ?></h3>
            <p class="prfw-plugins__summary"><?php esc_html_e('Bridge Mautic with WordPress, WooCommerce, and OptinMonster, automatically tagging contacts with their purchases, categories, and brands.', 'product-redirection-for-woocommerce'); ?></p>
            <ul class="prfw-cta__benefits">
              <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('Tag contacts from WooCommerce orders', 'product-redirection-for-woocommerce'); ?></li>
              <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('Works with WordPress and WooCommerce', 'product-redirection-for-woocommerce'); ?></li>
              <li><span class="dashicons dashicons-yes" aria-hidden="true"></span><?php esc_html_e('Collect leads with OptinMonster or a shortcode', 'product-redirection-for-woocommerce'); ?></li>
            </ul>
            <a class="prfw-cta__button" href="https://wordpress.org/plugins/sync-mautic/" target="_blank" rel="noopener noreferrer">
              <?php esc_html_e('Check Out Plugin', 'product-redirection-for-woocommerce'); ?>
              <span class="dashicons dashicons-arrow-right-alt" aria-hidden="true"></span>
            </a>
          </div>
        </div>
      </div>
      <div class="prfw-plugins__dots">
        <button type="button" class="prfw-plugins__dot is-active" aria-label="<?php esc_attr_e('Show Snappy Search', 'product-redirection-for-woocommerce'); ?>" aria-selected="true"></button>
        <button type="button" class="prfw-plugins__dot" aria-label="<?php esc_attr_e('Show Maintenance Mode Made Easy', 'product-redirection-for-woocommerce'); ?>" aria-selected="false"></button>
        <button type="button" class="prfw-plugins__dot" aria-label="<?php esc_attr_e('Show Sync Mautic', 'product-redirection-for-woocommerce'); ?>" aria-selected="false"></button>
      </div>
      <div class="prfw-plugins__foot">
        <hr class="prfw-cta__rule" />
        <p class="prfw-cta__location"><?php esc_html_e('Free & Open Source · WordPress.org', 'product-redirection-for-woocommerce'); ?></p>
      </div>
    </aside>
    <?php
  }
  
  /**
   * Register fields
   *
   * @return void
   */
  public function register_fields() {
    $checkbox = array(
      'type' => 'boolean',
      'sanitize_callback' => array($this, 'sanitize_checkbox'),
      'default' => 0,
    );

    $oos_notice = array(
      'type' => 'string',
      'sanitize_callback' => 'sanitize_text_field',
      'default' => __('This product is out of stock, you can find similar products in our', 'product-redirection-for-woocommerce'),
    );

    $recommendation_count = array(
      'type' => 'integer',
      'sanitize_callback' => array($this, 'sanitize_recommendation_count'),
      'default' => 4,
    );

    $location = array(
      'type' => 'string',
      'sanitize_callback' => array($this, 'sanitize_location'),
      'default' => 'woocommerce_before_single_product_summary',
    );

    register_setting('prfw-settings', 'trash_warning_prfw', $checkbox);
    register_setting('prfw-settings', 'trash_disable_prfw', $checkbox);
    register_setting('prfw-settings', 'stock_notice_toggle_prfw', $checkbox);
    register_setting('prfw-settings', 'stock_notice_prfw', $oos_notice);
    register_setting('prfw-settings', 'stock_recommendations_toggle_prfw', $checkbox);
    register_setting('prfw-settings', 'stock_recommendations_count_prfw', $recommendation_count);
    register_setting('prfw-settings', 'stock_recommendations_location_prfw', $location);
  }

  /**
   * Sanitize a checkbox option.
   *
   * @param  mixed $value Submitted value.
   * @return int
   */
  public function sanitize_checkbox($value) {
    return !empty($value) ? 1 : 0;
  }

  /**
   * Sanitize the recommendation count.
   *
   * @param  mixed $value Submitted value.
   * @return int
   */
  public function sanitize_recommendation_count($value) {
    $count = intval($value);

    if ($count < 1) {
      return 4;
    }

    return $count;
  }

  /**
   * Sanitize the recommendation location.
   *
   * @param  mixed $value Submitted value.
   * @return string
   */
  public function sanitize_location($value) {
    $value   = sanitize_text_field($value);
    $options = $this->get_location_options();

    if (!isset($options[$value])) {
      return 'woocommerce_before_single_product_summary';
    }

    return $value;
  }
  
  /**
   * Plugin action links
   *
   * @param  mixed $links
   * @return array
   */
  public function plugin_action_links_prfw($links) {
    $settings_cta = '<a class="prfw-plugin-settings" href="' . esc_url(admin_url('admin.php?page=product-redirection-for-woocommerce')) . '">' . esc_html__("Settings", "product-redirection-for-woocommerce") . '</a>';
    array_unshift($links, $settings_cta);
    return $links;
  }
  
  /**
   * Plugin meta links
   *
   * @param  mixed $links
   * @param  mixed $plugin_base_name
   * @return array
   */
  public function plugin_meta_links_prfw($links, $plugin_base_name) {
    if ($plugin_base_name === plugin_basename($this->plugin)) {
      $links[] = '<a href="https://github.com/users/PolyPlugins/projects/2/" style="color: purple; font-weight: 700;" target="_blank">' . __("Roadmap", "product-redirection-for-woocommerce") . '</a>';
      $links[] = '<a href="https://wordpress.org/support/plugin/product-redirection-for-woocommerce/" style="font-weight: 700;" target="_blank">' . __("Support", "product-redirection-for-woocommerce") . '</a>';
    }
    return $links;
  }

}
