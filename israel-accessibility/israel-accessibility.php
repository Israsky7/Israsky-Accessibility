<?php
/**
 * Plugin Name: Israel Accessibility Compliance Toolkit
 * Description: Adds accessibility controls and best-practice enhancements aligned with Israeli accessibility regulations.
 * Version: 1.0.0
 * Author: Accessibility Team
 * Text Domain: israel-accessibility
 * Domain Path: /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

final class Israel_Accessibility_Compliance_Toolkit {
    const OPTION_KEY = 'iact_settings';

    public function __construct() {
        add_action('admin_menu', array($this, 'register_settings_page'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('wp_footer', array($this, 'render_toolbar'));
        add_action('wp_body_open', array($this, 'render_skip_link'));
    }

    public static function default_settings() {
        return array(
            'enable_toolbar' => 1,
            'statement_url' => '',
            'skip_target' => '#main',
            'min_font_size' => 90,
            'max_font_size' => 130,
            'contrast_class' => 'iact-contrast',
        );
    }

    public function register_settings_page() {
        add_options_page(
            __('Accessibility (Israel)', 'israel-accessibility'),
            __('Accessibility (Israel)', 'israel-accessibility'),
            'manage_options',
            'israel-accessibility',
            array($this, 'render_settings_page')
        );
    }

    public function register_settings() {
        register_setting('iact_settings_group', self::OPTION_KEY, array($this, 'sanitize_settings'));

        add_settings_section(
            'iact_main_section',
            __('Accessibility Controls', 'israel-accessibility'),
            array($this, 'render_section_intro'),
            'israel-accessibility'
        );

        add_settings_field(
            'enable_toolbar',
            __('Enable Accessibility Toolbar', 'israel-accessibility'),
            array($this, 'render_toggle_field'),
            'israel-accessibility',
            'iact_main_section'
        );

        add_settings_field(
            'statement_url',
            __('Accessibility Statement URL', 'israel-accessibility'),
            array($this, 'render_statement_field'),
            'israel-accessibility',
            'iact_main_section'
        );

        add_settings_field(
            'skip_target',
            __('Skip Link Target', 'israel-accessibility'),
            array($this, 'render_skip_target_field'),
            'israel-accessibility',
            'iact_main_section'
        );

        add_settings_field(
            'min_font_size',
            __('Minimum Font Size (%)', 'israel-accessibility'),
            array($this, 'render_min_font_field'),
            'israel-accessibility',
            'iact_main_section'
        );

        add_settings_field(
            'max_font_size',
            __('Maximum Font Size (%)', 'israel-accessibility'),
            array($this, 'render_max_font_field'),
            'israel-accessibility',
            'iact_main_section'
        );
    }

    public function sanitize_settings($input) {
        $defaults = self::default_settings();
        $output = array();
        $output['enable_toolbar'] = isset($input['enable_toolbar']) ? 1 : 0;
        $output['statement_url'] = isset($input['statement_url']) ? esc_url_raw($input['statement_url']) : '';
        $output['skip_target'] = isset($input['skip_target']) ? sanitize_text_field($input['skip_target']) : $defaults['skip_target'];
        $output['min_font_size'] = isset($input['min_font_size']) ? max(70, min(100, intval($input['min_font_size']))) : $defaults['min_font_size'];
        $output['max_font_size'] = isset($input['max_font_size']) ? max(110, min(200, intval($input['max_font_size']))) : $defaults['max_font_size'];
        $output['contrast_class'] = $defaults['contrast_class'];

        return $output;
    }

    public function get_settings() {
        return wp_parse_args(get_option(self::OPTION_KEY, array()), self::default_settings());
    }

    public function render_section_intro() {
        echo '<p>' . esc_html__('These controls help meet Israeli accessibility requirements by providing keyboard, contrast, and text-size adjustments plus a visible accessibility statement link.', 'israel-accessibility') . '</p>';
    }

    public function render_toggle_field() {
        $settings = $this->get_settings();
        printf(
            '<label><input type="checkbox" name="%1$s[enable_toolbar]" value="1" %2$s> %3$s</label>',
            esc_attr(self::OPTION_KEY),
            checked(1, $settings['enable_toolbar'], false),
            esc_html__('Display accessibility toolbar on the front-end.', 'israel-accessibility')
        );
    }

    public function render_statement_field() {
        $settings = $this->get_settings();
        printf(
            '<input type="url" class="regular-text" name="%1$s[statement_url]" value="%2$s" placeholder="https://example.com/accessibility">',
            esc_attr(self::OPTION_KEY),
            esc_attr($settings['statement_url'])
        );
        echo '<p class="description">' . esc_html__('Link to your official accessibility statement as required by Israeli regulation.', 'israel-accessibility') . '</p>';
    }

    public function render_skip_target_field() {
        $settings = $this->get_settings();
        printf(
            '<input type="text" class="regular-text" name="%1$s[skip_target]" value="%2$s" placeholder="#main">',
            esc_attr(self::OPTION_KEY),
            esc_attr($settings['skip_target'])
        );
        echo '<p class="description">' . esc_html__('CSS selector for the main content container used by the skip link.', 'israel-accessibility') . '</p>';
    }

    public function render_min_font_field() {
        $settings = $this->get_settings();
        printf(
            '<input type="number" min="70" max="100" name="%1$s[min_font_size]" value="%2$d">',
            esc_attr(self::OPTION_KEY),
            intval($settings['min_font_size'])
        );
    }

    public function render_max_font_field() {
        $settings = $this->get_settings();
        printf(
            '<input type="number" min="110" max="200" name="%1$s[max_font_size]" value="%2$d">',
            esc_attr(self::OPTION_KEY),
            intval($settings['max_font_size'])
        );
    }

    public function render_settings_page() {
        echo '<div class="wrap">';
        echo '<h1>' . esc_html__('Accessibility (Israel)', 'israel-accessibility') . '</h1>';
        echo '<form method="post" action="options.php">';
        settings_fields('iact_settings_group');
        do_settings_sections('israel-accessibility');
        submit_button();
        echo '</form>';
        echo '</div>';
    }

    public function enqueue_assets() {
        $settings = $this->get_settings();
        if (empty($settings['enable_toolbar'])) {
            return;
        }

        wp_enqueue_style(
            'iact-styles',
            plugins_url('assets/css/iact-styles.css', __FILE__),
            array(),
            '1.0.0'
        );

        wp_enqueue_script(
            'iact-scripts',
            plugins_url('assets/js/iact-toolbar.js', __FILE__),
            array(),
            '1.0.0',
            true
        );

        wp_localize_script('iact-scripts', 'iactSettings', array(
            'minFont' => intval($settings['min_font_size']),
            'maxFont' => intval($settings['max_font_size']),
            'contrastClass' => sanitize_key($settings['contrast_class']),
        ));
    }

    public function render_skip_link() {
        $settings = $this->get_settings();
        if (empty($settings['enable_toolbar'])) {
            return;
        }

        $target = $settings['skip_target'];
        echo '<a class="iact-skip-link" href="' . esc_url($target) . '">' . esc_html__('Skip to main content', 'israel-accessibility') . '</a>';
    }

    public function render_toolbar() {
        $settings = $this->get_settings();
        if (empty($settings['enable_toolbar'])) {
            return;
        }

        $statement_url = $settings['statement_url'];
        ?>
        <div class="iact-toolbar" role="region" aria-label="<?php echo esc_attr__('Accessibility toolbar', 'israel-accessibility'); ?>">
            <button type="button" class="iact-btn" data-iact-action="increase">
                <?php echo esc_html__('A+', 'israel-accessibility'); ?>
            </button>
            <button type="button" class="iact-btn" data-iact-action="decrease">
                <?php echo esc_html__('A-', 'israel-accessibility'); ?>
            </button>
            <button type="button" class="iact-btn" data-iact-action="reset">
                <?php echo esc_html__('Reset text', 'israel-accessibility'); ?>
            </button>
            <button type="button" class="iact-btn" data-iact-action="contrast">
                <?php echo esc_html__('High contrast', 'israel-accessibility'); ?>
            </button>
            <button type="button" class="iact-btn" data-iact-action="underline">
                <?php echo esc_html__('Underline links', 'israel-accessibility'); ?>
            </button>
            <?php if (!empty($statement_url)) : ?>
                <a class="iact-btn iact-link" href="<?php echo esc_url($statement_url); ?>">
                    <?php echo esc_html__('Accessibility statement', 'israel-accessibility'); ?>
                </a>
            <?php endif; ?>
        </div>
        <?php
    }
}

new Israel_Accessibility_Compliance_Toolkit();
