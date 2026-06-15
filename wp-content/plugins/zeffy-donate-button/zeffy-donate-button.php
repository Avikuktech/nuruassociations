<?php
/*
Plugin Name: Zeffy Donate Button
Plugin URI: https://support.zeffy.com/wordpress-donate-button-plugin
Description: Embed Zeffy donation forms on your WordPress site using simple shortcodes. Easy setup with customizable donation buttons and popups. No coding required.
Author: Zeffy
Author URI: https://www.zeffy.com/
Tags: donation, donations, nonprofit, nonprofits, fundraising, payment, payments, crowdfunding, campaign, campaigns, social causes, causes
Version: 1.2.3
Text Domain: zeffy-donate-button
Tested up to: 7.0
Requires at least: 5.0
Requires PHP: 7.4
License: GPLv2 or later.
License URI: http://www.gnu.org/licenses/gpl-2.0.html
*/

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('ZEFFY_DONATE_BUTTON_VERSION')) {
    define('ZEFFY_DONATE_BUTTON_VERSION', '1.2.3');
}

/** 
 * Zeffy class
 */
class Zeffy_donation_form {
    public $options; // variable to hold the options values
    
    /** 
     * Class constructor
     */
    public function __construct() {
        $this->options = get_option('zeffy_embed_campaign_options'); // get the existing plugin options
        $this->zeffy_register_settings_and_fields(); // invoke to register the plugin settings and admin sections
    }

    /** 
     * Generate the admin settings page
     */
    public static function zeffy_display_options_page() { ?>
        <div class="wrap">
            <h2>Zeffy Settings</h2>
            <form method="post" action="options.php">
                <?php 
                settings_fields('zeffy_embed_campaign_options');
                do_settings_sections('zeffy-donation-settings');
                ?>
                <p class="submit">
                    <input name="submit" type="submit" class="button-primary" value="Save Changes" />
                </p>
            </form>
        </div><?php
    }

    /** 
     * Add menu page
     */
    public static function zeffy_add_menu_page() {
        add_options_page('Zeffy', 'Zeffy', 'administrator', 'zeffy-donation-settings', array('Zeffy_donation_form','zeffy_display_options_page'));
    }

    /** 
     * Sanitize plugin options
     */
    public function zeffy_sanitize_options($input) {
        $sanitized = array();
        
        if (isset($input['zeffy_embed_campaign_id'])) {
            $sanitized['zeffy_embed_campaign_id'] = esc_url_raw($input['zeffy_embed_campaign_id']);
        }
        
        if (isset($input['zeffy_hide_logo'])) {
            $sanitized['zeffy_hide_logo'] = ($input['zeffy_hide_logo'] === 'yes') ? 'yes' : 'no';
        }
        
        if (isset($input['zeffy_hide_description'])) {
            $sanitized['zeffy_hide_description'] = ($input['zeffy_hide_description'] === 'yes') ? 'yes' : 'no';
        }
        
        if (isset($input['zeffy_default_width'])) {
            $width = intval($input['zeffy_default_width']);
            $sanitized['zeffy_default_width'] = ($width > 0) ? $width : 700;
        }
        
        if (isset($input['zeffy_default_height'])) {
            $height = intval($input['zeffy_default_height']);
            $sanitized['zeffy_default_height'] = ($height > 0) ? $height : 1000;
        }

        // Track the first time a campaign URL is saved (for review prompt clock)
        if (!empty($sanitized['zeffy_embed_campaign_id']) && !get_option('zeffy_first_campaign_saved')) {
            $existing = get_option('zeffy_embed_campaign_options');
            if (empty($existing['zeffy_embed_campaign_id'])) {
                update_option('zeffy_first_campaign_saved', time(), false);
            }
        }

        return $sanitized;
    }

    /** 
     * Register fields and sections
     */
    public function zeffy_register_settings_and_fields() {
        register_setting('zeffy_embed_campaign_options', 'zeffy_embed_campaign_options', array($this, 'zeffy_sanitize_options'));
        add_settings_section('zeffy_campaign_settings_section', 'Campaign Settings', array($this, 'zeffy_embed_campaign_callback'), 'zeffy-donation-settings');
        add_settings_field('zeffy_embed_campaign_instructions', 'Instructions', array($this, 'zeffy_embed_campaign_instructions_text'), 'zeffy-donation-settings', 'zeffy_campaign_settings_section');
        add_settings_field('zeffy_embed_campaign_id', 'Campaign URL', array($this, 'zeffy_embed_campaign_id_settings'), 'zeffy-donation-settings', 'zeffy_campaign_settings_section');
    }

    /** 
     * Callback - can be used for extending features
     */
    public function zeffy_embed_campaign_callback() {}

    /** 
     * Campaign instructions
     */
    public function zeffy_embed_campaign_instructions_text() { ?>
        <p class="description">1. After signing up on <a href="https://www.zeffy.com" target="_blank">Zeffy.com</a>, create a donation campaign from the dashboard.</p>
        <p class="description">2. Paste the full Zeffy campaign url e.g. https://www.zeffy.com/en-US/donation-form/campaign-id.</p>
        <div style="margin: 16px 0;">
            <strong>Watch the setup video:</strong>
            <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 8px; box-shadow: 0 2px 12px rgba(0,0,0,0.12);">
                <iframe
                    src="https://www.youtube.com/embed/MK17hdBJ7D4"
                    title="Zeffy WordPress Donation Plugin Setup"
                    style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen
                ></iframe>
            </div>
        </div>
        <hr style="margin: 15px 0;">
        <p class="description"><strong>📌 Default Campaign URL:</strong> Both shortcodes below will use the campaign URL configured above. You can override it using the <strong>url</strong> parameter.</p>
        <hr style="margin: 15px 0;">
        <p class="description"><strong>🔹 Shortcode #1: [zeffy-donate]</strong> - Embeds the donation form as an iframe</p>
        <p class="description" style="margin-left: 20px;">• <strong>width</strong> and <strong>height</strong> (700x1000 by default). Example: <strong>[zeffy-donate width=800 height=1200]</strong></p>
        <p class="description" style="margin-left: 20px;">• <strong>fullwidth</strong> (true/false - false by default). Example: <strong>[zeffy-donate fullwidth=true]</strong></p>
        <p class="description" style="margin-left: 20px;">• <strong>align</strong> (left/center/right - center by default). Example: <strong>[zeffy-donate align=left]</strong></p>
        <p class="description" style="margin-left: 20px;">• <strong>url</strong> (optional - overrides the default campaign URL). Example: <strong>[zeffy-donate url="https://www.zeffy.com/en-US/donation-form/xyz789"]</strong></p>
        <hr style="margin: 15px 0;">
        <p class="description"><strong>🔹 Shortcode #2: [zeffy-donate-button]</strong> - Displays a button that opens the form in a popup</p>
        <p class="description" style="margin-left: 20px;">• <strong>text</strong> ("Donate Now" by default). Example: <strong>[zeffy-donate-button text="Support Us"]</strong></p>
        <p class="description" style="margin-left: 20px;">• <strong>bg-color</strong> ("#007bff" by default). Example: <strong>[zeffy-donate-button bg-color="#28a745"]</strong></p>
        <p class="description" style="margin-left: 20px;">• <strong>text-color</strong> ("#ffffff" by default). Example: <strong>[zeffy-donate-button text-color="#000000"]</strong></p>
        <p class="description" style="margin-left: 20px;">• <strong>url</strong> (optional - overrides the default campaign URL). Example: <strong>[zeffy-donate-button url="https://www.zeffy.com/en-US/donation-form/xyz789"]</strong></p>
        <?php
    }

    /** 
     * Campaign details input
     */
    public function zeffy_embed_campaign_id_settings() { ?>
        <input name="zeffy_embed_campaign_options[zeffy_embed_campaign_id]" type="text" value="<?php echo isset($this->options['zeffy_embed_campaign_id']) ? esc_url($this->options['zeffy_embed_campaign_id']) : ''; ?>" class="regular-text" />
        <?php
    }
}

/** 
 * Add to admin menu
 */
function zeffy_add_options_page_function() {
    Zeffy_donation_form::zeffy_add_menu_page();
}

/** 
 * Class object creation
 */
function zeffy_initiate_class() {
    new Zeffy_donation_form();
}

/** 
 * Get the meta options file and set settings accordingly
 */
function zeffy_embed_campaign_set_plugin_meta($links, $file) {
    $plugin = plugin_basename(__FILE__);
    if ($file == $plugin) {
        return array_merge(
            $links,
            array( sprintf( '<a href="options-general.php?page=%s">%s</a>', 'zeffy-donation-settings', __('Settings', 'zeffy-donate-button') ) )
        );
    }
    return $links;
}

/** 
 * Generalized function to generate iframe code
 * Returns iframe embed code
 */
function zeffy_donate_button_generate_iframe_src($override_url, $is_popup = false, $custom_width = '', $custom_height = '', $fullwidth = false, $align = 'center') {
    // get the existing options entries for the plugin
    $options = get_option('zeffy_embed_campaign_options');

    // Check if options exist and campaign URL is set
    if (empty($options) || empty($options['zeffy_embed_campaign_id'])) {
        return '<div class="zeffy-error">Please configure your Zeffy campaign URL in Settings > Zeffy</div>';
    }

    $zeffy_campaign_input = $options['zeffy_embed_campaign_id']; // get the campaign URL

    // check if an override url was provided
    if ($override_url != "") {
        $zeffy_campaign_input = $override_url; // if shortcode provides an URL then use that instead
    }
    
    $zeffy_campaign_input = esc_url_raw($zeffy_campaign_input);
    if (empty($zeffy_campaign_input)) {
        return '<div class="zeffy-error">Invalid Zeffy campaign URL</div>';
    }

        // append query parameters if present or if info details is required
        $pars = Array();
        $hide_logo = $options['zeffy_hide_logo'] ?? 'no';
        $hide_description = $options['zeffy_hide_description'] ?? 'no';

        // UI options
        $iframe_scroll = 'yes'; 
        
        // Use custom dimensions if provided, otherwise use default settings from admin
        $default_width = isset($options['zeffy_default_width']) ? intval($options['zeffy_default_width']) : 700;
        $default_height = isset($options['zeffy_default_height']) ? intval($options['zeffy_default_height']) : 1000;
        
        // If fullwidth is true, set width to 100%, otherwise use custom or default width
        if ($fullwidth === true || $fullwidth === 'true' || $fullwidth === '1') {
            $width = '100%';
        } else {
            $width = !empty($custom_width) ? $custom_width . 'px' : $default_width . 'px';
        }
        $height = !empty($custom_height) ? $custom_height . 'px' : $default_height . 'px';
        
        // Set margin based on align parameter
        $margin = 'margin: 0 auto;'; // default center
        if ($align === 'left') {
            $margin = 'margin-left: 0 !important;';
        } elseif ($align === 'right') {
            $margin = 'margin-right: 0 !important;';
        }
        if (!empty($pars)) {
            $zeffy_campaign_input .= '?' . implode('&', $pars);
        }

    // Add debug information if WP_DEBUG is enabled
    $debug_info = '';
    if (defined('WP_DEBUG') && WP_DEBUG) {
        $debug_info = '<!-- Zeffy Debug: URL: ' . esc_html($zeffy_campaign_input) . ' -->' . "\n";
    }

    // generate the iframe code using the full URL provided by the user
    $iframe_src = $zeffy_campaign_input;
    
    $scrolling = ($iframe_scroll === 'yes') ? 'yes' : 'no';
    $style_attr = 'display: block; ' . $margin . ' max-width:100%;' . 'width:' . $width . ';' . 'height:' . $height . ';';
    
    // Assurez-vous que l'URL de l'iframe est correctement construite et échappée
    $iframe_src_escaped = esc_url($iframe_src);
    $style_attr_escaped = esc_attr($style_attr);
    $scrolling_escaped = esc_attr($scrolling);
    
    $zeffy_iframe_embed_code = $debug_info . '<iframe src="' . $iframe_src_escaped . '" style="' . $style_attr_escaped . '" id="zeffy-form-embed" name="zeffy" frameborder="0" allowpaymentrequest scrolling="' . $scrolling_escaped . '"></iframe>';
    
    return $zeffy_iframe_embed_code; 
}

/** 
 * Replace the shortcode with the embed code
 */
function zeffy_donate_button_display_iframe($atts) {
    $atts = shortcode_atts(array(
        'url' => '',
        'width' => '',
        'height' => '',
        'fullwidth' => 'false',
        'align' => 'center',
    ), $atts, 'zeffy-donate');
    
    $set_url = $atts['url'];
    $width = !empty($atts['width']) && is_numeric($atts['width']) ? intval($atts['width']) : '';
    $height = !empty($atts['height']) && is_numeric($atts['height']) ? intval($atts['height']) : '';
    $fullwidth = strtolower($atts['fullwidth']) === 'true';
    $align = in_array($atts['align'], array('left', 'center', 'right')) ? $atts['align'] : 'center';
    
    return zeffy_donate_button_generate_iframe_src($set_url, false, $width, $height, $fullwidth, $align);
}

/** 
 * Display button that opens donation form in a popup
 */
function zeffy_donate_button_display_button($atts) {
    $atts = shortcode_atts(array(
        'url' => '',
        'text' => 'Donate Now',
        'bg-color' => '#007bff',
        'text-color' => '#ffffff',
    ), $atts, 'zeffy-donate-button');
    
    $set_url = $atts['url'];
    $button_text = sanitize_text_field($atts['text']);
    $button_bg_color = sanitize_hex_color($atts['bg-color']);
    $button_text_color = sanitize_hex_color($atts['text-color']);
    
    return zeffy_donate_button_generate_button_with_popup($set_url, $button_text, $button_bg_color, $button_text_color);
}

/** 
 * Generate button with popup modal
 */
function zeffy_donate_button_generate_button_with_popup($override_url, $button_text, $button_bg_color, $button_text_color) {
    $modal_id = 'zeffy-modal-' . uniqid();
    $button_id = 'zeffy-button-' . uniqid();
    
    $iframe_content = zeffy_donate_button_generate_iframe_src($override_url, true, '', '', false, 'center');
    
    if (strpos($iframe_content, 'zeffy-error') !== false) {
        return $iframe_content;
    }
    
    $button_style = sprintf(
        'background-color: %s; color: %s; border: none; padding: 12px 32px; font-size: 16px; border-radius: 4px; cursor: pointer; transition: all 0.3s; line-height: 1.5;',
        esc_attr($button_bg_color),
        esc_attr($button_text_color)
    );
    
    // Autoriser les iframes avec les attributs nécessaires
    $allowed_html = wp_kses_allowed_html('post');
    $allowed_html['iframe'] = array(
        'src'                   => true,
        'style'                 => true,
        'id'                    => true,
        'name'                  => true,
        'frameborder'           => true,
        'allowpaymentrequest'   => true,
        'scrolling'             => true,
        'width'                 => true,
        'height'                => true,
    );
    
    $html = '<div class="zeffy-button-wrapper">';
    $html .= '<button id="' . esc_attr($button_id) . '" class="zeffy-donate-btn" style="' . esc_attr($button_style) . '">' . esc_html($button_text) . '</button>';
    $html .= '<div id="' . esc_attr($modal_id) . '" class="zeffy-modal" style="display:none;">';
    $html .= '  <div class="zeffy-modal-content">';
    $html .= '    <span class="zeffy-modal-close" data-modal="' . esc_attr($modal_id) . '">&times;</span>';
    $html .= '    <div class="zeffy-modal-body">' . wp_kses($iframe_content, $allowed_html) . '</div>';
    $html .= '  </div>';
    $html .= '</div>';
    $html .= '</div>';
    
    // Script pour gérer la modal
    $html .= '<script>
        (function() {
            var btn = document.getElementById("' . esc_js($button_id) . '");
            var modal = document.getElementById("' . esc_js($modal_id) . '");
            var closeBtn = modal.querySelector(".zeffy-modal-close");
            
            if (btn && modal) {
                btn.onclick = function(e) {
                    e.preventDefault();
                    modal.style.display = "block";
                    document.body.style.overflow = "hidden";
                }
                
                closeBtn.onclick = function() {
                    modal.style.display = "none";
                    document.body.style.overflow = "auto";
                }
                
                window.onclick = function(event) {
                    if (event.target == modal) {
                        modal.style.display = "none";
                        document.body.style.overflow = "auto";
                    }
                }
                
                document.addEventListener("keydown", function(event) {
                    if (event.key === "Escape" && modal.style.display === "block") {
                        modal.style.display = "none";
                        document.body.style.overflow = "auto";
                    }
                });
            }
        })();
    </script>';
    
    return $html;
}

// Add CSS for error messages, iframe styling and modal
function zeffy_add_inline_styles() {
    $custom_css = "
        .zeffy-error {
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #f5c6cb;
            background-color: #f8d7da;
            color: #721c24;
            border-radius: 4px;
        }
        #zeffy-form-embed {
            border-radius: 8px;
        }
        .zeffy-button-wrapper {
            text-align: center;
            margin: 20px 0;
        }
        .zeffy-modal {
            display: none;
            position: fixed;
            z-index: 99999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background-color: rgba(0, 0, 0, 0.75);
        }
        .zeffy-modal-content {
            position: relative;
            background-color: #fff;
            margin: 0;
            padding: 0;
            border-radius: 8px;
            width: 90%;
            max-width: 800px;
            height: 90vh;
            max-height: 90vh;
            box-shadow: 0 5px 30px rgba(0,0,0,0.5);
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            overflow: hidden;
        }
        .zeffy-modal-close {
            position: absolute;
            top: 15px;
            right: 20px;
            color: #666;
            font-size: 32px;
            font-weight: bold;
            cursor: pointer;
            z-index: 100000;
            background: white;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
            line-height: 1;
        }
        .zeffy-modal-body {
            width: 100%;
            height: 100%;
            overflow-y: auto;
            padding: 20px;
            box-sizing: border-box;
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* IE and Edge */
        }
        .zeffy-modal-body::-webkit-scrollbar {
            display: none; /* Chrome, Safari, Opera */
        }
        .zeffy-modal-body #zeffy-form-embed {
            width: 100%;
            height: calc(90vh - 40px);
            min-height: 600px;
            border: none;
            box-shadow: none;
        }
        @media (max-width: 768px) {
            .zeffy-modal-content {
                width: 95%;
                height: 95vh;
                max-height: 95vh;
            }
            .zeffy-modal-body #zeffy-form-embed {
                height: calc(95vh - 40px);
            }
        }
    ";
    wp_register_style('zeffy-donate-button-style', false, array(), ZEFFY_DONATE_BUTTON_VERSION);
    wp_enqueue_style('zeffy-donate-button-style');
    wp_add_inline_style('zeffy-donate-button-style', $custom_css);
}

add_shortcode('zeffy-donate', 'zeffy_donate_button_display_iframe');
add_shortcode('zeffy-donate-button', 'zeffy_donate_button_display_button');
add_action('wp_enqueue_scripts', 'zeffy_add_inline_styles');
add_action('admin_menu', 'zeffy_add_options_page_function');
add_action('admin_init', 'zeffy_initiate_class');
add_filter('plugin_row_meta', 'zeffy_embed_campaign_set_plugin_meta', 10, 2);

/**
 * On admin_init: if a campaign URL is already saved but the review clock hasn't been set,
 * backdate the clock so existing users see the prompt on their next admin visit.
 */
function zeffy_track_first_campaign_save_on_init() {
    if (get_option('zeffy_first_campaign_saved')) {
        return;
    }
    $options = get_option('zeffy_embed_campaign_options');
    if (empty($options['zeffy_embed_campaign_id'])) {
        return;
    }
    // Existing user upgrading to this version: backdate so prompt shows immediately.
    update_option('zeffy_first_campaign_saved', time() - (7 * DAY_IN_SECONDS), false);
}
add_action('admin_init', 'zeffy_track_first_campaign_save_on_init');

/**
 * Handle review notice dismissal via GET param + nonce.
 */
function zeffy_handle_review_dismiss() {
    if (!isset($_GET['zeffy_dismiss_review'])) {
        return;
    }
    if (!current_user_can('manage_options')) {
        return;
    }
    if (!isset($_GET['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])), 'zeffy_dismiss_review')) {
        return;
    }
    update_user_meta(get_current_user_id(), 'zeffy_review_dismissed', '1');
    wp_safe_redirect(remove_query_arg(array('zeffy_dismiss_review', '_wpnonce')));
    exit;
}
add_action('admin_init', 'zeffy_handle_review_dismiss');

/**
 * Display a one-time dismissible review prompt in the WP admin.
 * Shows 7 days after first campaign URL save (0 days for existing users at upgrade).
 */
function zeffy_admin_review_notice() {
    if (!current_user_can('manage_options')) {
        return;
    }
    if (get_user_meta(get_current_user_id(), 'zeffy_review_dismissed', true) === '1') {
        return;
    }
    $first_saved = get_option('zeffy_first_campaign_saved');
    if (!$first_saved) {
        return;
    }
    if (time() - intval($first_saved) < 7 * DAY_IN_SECONDS) {
        return;
    }
    $dismiss_url  = esc_url(wp_nonce_url(add_query_arg('zeffy_dismiss_review', '1'), 'zeffy_dismiss_review'));
    $review_url   = 'https://wordpress.org/support/plugin/zeffy-donate-button/reviews/#new-post';
    ?>
    <div class="notice notice-info" style="display:flex;align-items:center;gap:14px;padding:12px 16px;">
        <span style="font-size:26px;line-height:1;">⭐</span>
        <div>
            <strong>Enjoying Zeffy?</strong>
            A quick review helps other nonprofits discover a 100% free donation plugin.
            &nbsp;&nbsp;
            <a href="<?php echo $dismiss_url; ?>"
               onclick="window.open('<?php echo esc_js($review_url); ?>','_blank');"
               style="color:#2271b1;font-weight:600;">Leave a review</a>
            &nbsp;&middot;&nbsp;
            <a href="<?php echo $dismiss_url; ?>" style="color:#666;">I already did</a>
            &nbsp;&middot;&nbsp;
            <a href="<?php echo $dismiss_url; ?>" style="color:#666;">No thanks</a>
        </div>
    </div>
    <?php
}
add_action('admin_notices', 'zeffy_admin_review_notice');