<?php
/**
 * Plugin Name: 2D太陽系ウィジェット
 * Plugin URI: https://example.com/solar-system-widget
 * Description: 1日 = 0.1秒のスケールで惑星の公転を表示する2D太陽系シミュレーションをウィジェットとして追加します
 * Version: 2.2.0
 * Author: Ikkido-den (一揆堂田)
 * Author URI: https://data.firenium.com
 * License: GPL v2 or later
 * Text Domain: solar-system-widget
 */

// 直接アクセスを防ぐ
if (!defined('ABSPATH')) {
    exit;
}

define('SOLAR_SYSTEM_WIDGET_VERSION', '2.2.0');

/**
 * 太陽系HTMLの共通レンダリング
 *
 * @param string $style インラインスタイル文字列（エスケープ済みであること）
 * @return string HTML文字列
 */
function solar_system_render_html($style = '') {
    $planets = array(
        'mercury' => '水星',
        'venus'   => '金星',
        'earth'   => '地球',
        'mars'    => '火星',
        'jupiter' => '木星',
        'saturn'  => '土星',
        'uranus'  => '天王星',
        'neptune' => '海王星',
    );

    $style_attr = $style ? ' style="' . esc_attr($style) . '"' : '';

    $html  = '<div class="solar-system-widget-wrapper"' . $style_attr . '>';
    $html .= '<div class="stars-container"></div>';
    $html .= '<div class="solar-system-widget-container">';
    $html .= '<div class="solar-system">';
    $html .= '<div class="sun" data-label="太陽"></div>';

    foreach ($planets as $key => $label) {
        $html .= '<div class="orbit" data-planet="' . esc_attr($key) . '">'
               . '<div class="planet" data-planet="' . esc_attr($key) . '" data-label="' . esc_attr($label) . '"></div>'
               . '</div>';
    }

    $html .= '</div>';
    $html .= '<div class="solar-system-tooltip"></div>';
    $html .= '</div>';
    $html .= '</div>';

    return $html;
}

/**
 * 太陽系ウィジェットクラス
 */
class Solar_System_Widget extends WP_Widget {

    /**
     * コンストラクタ
     */
    public function __construct() {
        parent::__construct(
            'solar_system_widget',
            __('リアルタイム2D太陽系', 'solar-system-widget'),
            array(
                'description' => __('リアルタイムで惑星の公転を表示する太陽系シミュレーション', 'solar-system-widget'),
                'classname' => 'solar-system-widget'
            )
        );

        // フロントエンドでのみスタイルとスクリプトを読み込む
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
    }

    /**
     * スタイルとスクリプトの読み込み
     */
    public function enqueue_scripts() {
        if (is_active_widget(false, false, $this->id_base)) {
            wp_enqueue_style(
                'solar-system-widget-style',
                plugins_url('assets/solar-system.css', __FILE__),
                array(),
                SOLAR_SYSTEM_WIDGET_VERSION
            );

            wp_enqueue_script(
                'solar-system-widget-script',
                plugins_url('assets/solar-system.js', __FILE__),
                array(),
                SOLAR_SYSTEM_WIDGET_VERSION,
                true
            );
        }
    }

    /**
     * ウィジェットのフロントエンド表示
     */
    public function widget($args, $instance) {
        echo $args['before_widget'];

        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }

        $width = !empty($instance['width']) ? absint($instance['width']) : 400;
        $height = !empty($instance['height']) ? absint($instance['height']) : 400;
        $style = 'width: ' . $width . 'px; height: ' . $height . 'px;';

        echo solar_system_render_html($style);

        echo $args['after_widget'];
    }

    /**
     * ウィジェット設定フォーム
     */
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : '';
        $width = !empty($instance['width']) ? $instance['width'] : '400';
        $height = !empty($instance['height']) ? $instance['height'] : '400';
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                <?php _e('タイトル:', 'solar-system-widget'); ?>
            </label>
            <input class="widefat"
                   id="<?php echo esc_attr($this->get_field_id('title')); ?>"
                   name="<?php echo esc_attr($this->get_field_name('title')); ?>"
                   type="text"
                   value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('width')); ?>">
                <?php _e('幅 (px):', 'solar-system-widget'); ?>
            </label>
            <input class="widefat"
                   id="<?php echo esc_attr($this->get_field_id('width')); ?>"
                   name="<?php echo esc_attr($this->get_field_name('width')); ?>"
                   type="number"
                   value="<?php echo esc_attr($width); ?>"
                   min="200"
                   max="1000">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('height')); ?>">
                <?php _e('高さ (px):', 'solar-system-widget'); ?>
            </label>
            <input class="widefat"
                   id="<?php echo esc_attr($this->get_field_id('height')); ?>"
                   name="<?php echo esc_attr($this->get_field_name('height')); ?>"
                   type="number"
                   value="<?php echo esc_attr($height); ?>"
                   min="200"
                   max="1000">
        </p>
        <?php
    }

    /**
     * ウィジェット設定の保存
     */
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        $instance['width'] = (!empty($new_instance['width'])) ? absint($new_instance['width']) : 400;
        $instance['height'] = (!empty($new_instance['height'])) ? absint($new_instance['height']) : 400;
        return $instance;
    }
}

/**
 * ウィジェットの登録
 */
function register_solar_system_widget() {
    register_widget('Solar_System_Widget');
}
add_action('widgets_init', 'register_solar_system_widget');

/**
 * プラグインアクティベーション時の処理
 */
function solar_system_widget_activate() {
    $assets_dir = plugin_dir_path(__FILE__) . 'assets';

    if (!file_exists($assets_dir)) {
        wp_mkdir_p($assets_dir);
    }

    // バージョン情報を保存
    update_option('solar_system_widget_version', SOLAR_SYSTEM_WIDGET_VERSION);
}
register_activation_hook(__FILE__, 'solar_system_widget_activate');

/**
 * プラグイン無効化時の処理
 */
function solar_system_widget_deactivate() {
    // スケジュールされたイベントをクリア（もし使用している場合）
    wp_clear_scheduled_hook('solar_system_widget_daily_update');

    // トランジェントをクリア
    delete_transient('solar_system_widget_cache');
}
register_deactivation_hook(__FILE__, 'solar_system_widget_deactivate');

/**
 * ショートコードのサポート
 */
function solar_system_shortcode($atts) {
    $atts = shortcode_atts(array(
        'width' => 'auto',
        'height' => 'auto'
    ), $atts);

    wp_enqueue_style(
        'solar-system-widget-style',
        plugins_url('assets/solar-system.css', __FILE__),
        array(),
        SOLAR_SYSTEM_WIDGET_VERSION
    );

    wp_enqueue_script(
        'solar-system-widget-script',
        plugins_url('assets/solar-system.js', __FILE__),
        array(),
        SOLAR_SYSTEM_WIDGET_VERSION,
        true
    );

    $styles = array();
    if ($atts['width'] === 'auto') {
        $styles[] = 'width: 100%; max-width: 600px;';
    } else {
        $styles[] = 'width: ' . absint($atts['width']) . 'px;';
    }
    if ($atts['height'] !== 'auto') {
        $styles[] = 'height: ' . absint($atts['height']) . 'px;';
    }

    return solar_system_render_html(implode(' ', $styles));
}
add_shortcode('solar_system', 'solar_system_shortcode');
