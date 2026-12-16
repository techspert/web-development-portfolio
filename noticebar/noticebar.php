
<?php
/**
 * Plugin Name: NoticeBar
 * Description: A simple and responsive announcement bar for WordPress websites.
 * Version: 1.0.0
 * Author: Techspert
 * Requires at least: 5.2
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * Text Domain: noticebar
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Add default plugin settings.
function noticebar_default_settings() {
    return array(
        'enabled'     => '1',
        'message'     => 'Welcome! Check out our latest updates.',
        'button_text' => 'Learn More',
        'button_url'  => '',
        'bg_color'    => '#087e78',
        'text_color'  => '#ffffff',
    );
}

// Register plugin settings.
function noticebar_register_settings() {
    register_setting(
        'noticebar_settings_group',
        'noticebar_settings',
        array(
            'sanitize_callback' => 'noticebar_sanitize_settings',
        )
    );
}
add_action( 'admin_init', 'noticebar_register_settings' );

// Sanitize settings before saving.
function noticebar_sanitize_settings( $input ) {
    $defaults = noticebar_default_settings();
    $input = is_array( $input ) ? $input : array();

    return array(
        'enabled' => isset( $input['enabled'] ) ? '1' : '0',
        'message' => isset( $input['message'] )
            ? sanitize_text_field( $input['message'] )
            : $defaults['message'],
        'button_text' => isset( $input['button_text'] )
            ? sanitize_text_field( $input['button_text'] )
            : $defaults['button_text'],
        'button_url' => isset( $input['button_url'] )
            ? esc_url_raw( $input['button_url'] )
            : '',
        'bg_color' => isset( $input['bg_color'] )
            ? sanitize_hex_color( $input['bg_color'] )
            : $defaults['bg_color'],
        'text_color' => isset( $input['text_color'] )
            ? sanitize_hex_color( $input['text_color'] )
            : $defaults['text_color'],
    );
}

// Add settings page to WordPress admin.
function noticebar_add_admin_menu() {
    add_options_page(
        'NoticeBar Settings',
        'NoticeBar',
        'manage_options',
        'noticebar',
        'noticebar_settings_page'
    );
}
add_action( 'admin_menu', 'noticebar_add_admin_menu' );

// Display plugin settings page.
function noticebar_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    $defaults = noticebar_default_settings();
    $saved = get_option( 'noticebar_settings', array() );
    $settings = wp_parse_args( $saved, $defaults );
    ?>

    <div class="wrap">
        <h1>NoticeBar Settings</h1>

        <form method="post" action="options.php">
            <?php settings_fields( 'noticebar_settings_group' ); ?>

            <table class="form-table">

                <tr>
                    <th scope="row">Enable Announcement Bar</th>
                    <td>
                        <label>
                            <input type="checkbox"
                                name="noticebar_settings[enabled]"
                                value="1"
                                <?php checked( $settings['enabled'], '1' ); ?>>
                            Show announcement bar
                        </label>
                    </td>
                </tr>

                <tr>
                    <th scope="row">Announcement Message</th>
                    <td>
                        <input type="text"
                            class="regular-text"
                            name="noticebar_settings[message]"
                            value="<?php echo esc_attr( $settings['message'] ); ?>">
                    </td>
                </tr>

                <tr>
                    <th scope="row">Button Text</th>
                    <td>
                        <input type="text"
                            class="regular-text"
                            name="noticebar_settings[button_text]"
                            value="<?php echo esc_attr( $settings['button_text'] ); ?>">
                    </td>
                </tr>

                <tr>
                    <th scope="row">Button URL</th>
                    <td>
                        <input type="url"
                            class="regular-text"
                            name="noticebar_settings[button_url]"
                            value="<?php echo esc_attr( $settings['button_url'] ); ?>">
                    </td>
                </tr>

                <tr>
                    <th scope="row">Background Color</th>
                    <td>
                        <input type="color"
                            name="noticebar_settings[bg_color]"
                            value="<?php echo esc_attr( $settings['bg_color'] ); ?>">
                    </td>
                </tr>

                <tr>
                    <th scope="row">Text Color</th>
                    <td>
                        <input type="color"
                            name="noticebar_settings[text_color]"
                            value="<?php echo esc_attr( $settings['text_color'] ); ?>">
                    </td>
                </tr>

            </table>

            <?php submit_button( 'Save NoticeBar Settings' ); ?>
        </form>
    </div>

    <?php
}

// Display announcement bar on the website.
function noticebar_display_bar() {
        static $displayed = false;

    if ( $displayed ) {
        return;
    }
    

    $defaults = noticebar_default_settings();
    $saved = get_option( 'noticebar_settings', array() );
    $settings = wp_parse_args( $saved, $defaults );

    if ( '1' !== $settings['enabled'] ) {
        return;
    }

    if ( empty( $settings['message'] ) ) {
        return;
    }

    $displayed = true;

    $bg_color = sanitize_hex_color( $settings['bg_color'] );
    $text_color = sanitize_hex_color( $settings['text_color'] );

    $bg_color = $bg_color ? $bg_color : '#087e78';
    $text_color = $text_color ? $text_color : '#ffffff';

    ?>
    <div class="noticebar-wrapper"
        style="background-color:<?php echo esc_attr( $bg_color ); ?>;
        color:<?php echo esc_attr( $text_color ); ?>;">

        <span class="noticebar-message">
            <?php echo esc_html( $settings['message'] ); ?>
        </span>

        <?php if ( ! empty( $settings['button_text'] ) && ! empty( $settings['button_url'] ) ) : ?>
            <a class="noticebar-button"
                href="<?php echo esc_url( $settings['button_url'] ); ?>">
                <?php echo esc_html( $settings['button_text'] ); ?>
            </a>
        <?php endif; ?>

    </div>
    <?php
}


// Load NoticeBar stylesheet on the frontend.
function noticebar_enqueue_styles() {
    wp_enqueue_style(
        'noticebar-style',
        plugin_dir_url( __FILE__ ) . 'style.css',
        array(),
        '1.0.0'
    );
}
add_action( 'wp_enqueue_scripts', 'noticebar_enqueue_styles' );


add_action( 'wp_body_open', 'noticebar_display_bar' );

// Register NoticeBar shortcode.
function noticebar_shortcode() {
    ob_start();
    noticebar_display_bar();
    return ob_get_clean();
}
add_shortcode( 'noticebar', 'noticebar_shortcode' );


// Clean up plugin settings when uninstalled.
function noticebar_uninstall() {
    delete_option( 'noticebar_settings' );
}

register_uninstall_hook( __FILE__, 'noticebar_uninstall' );
