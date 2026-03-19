<?php
/**
 * リアルタイム2D太陽系ウィジェット - アンインストール処理
 *
 * プラグインが削除された際に実行されます
 *
 * @package Solar_System_Widget
 */

// WordPressから直接呼び出されていない場合は終了
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

/**
 * アンインストール処理
 */
function solar_system_widget_uninstall() {

    // 1. ウィジェット設定の削除
    delete_option('widget_solar_system_widget');

    // サイトネットワーク（マルチサイト）の場合
    if (is_multisite()) {
        global $wpdb;
        $blog_ids = $wpdb->get_col("SELECT blog_id FROM $wpdb->blogs");

        foreach ($blog_ids as $blog_id) {
            switch_to_blog($blog_id);
            delete_option('widget_solar_system_widget');
            restore_current_blog();
        }
    }

    // 2. サイドバー設定から太陽系ウィジェットを削除
    $sidebars_widgets = get_option('sidebars_widgets', array());

    if (is_array($sidebars_widgets)) {
        foreach ($sidebars_widgets as $sidebar_id => $widgets) {
            if (is_array($widgets)) {
                foreach ($widgets as $key => $widget_id) {
                    if (strpos($widget_id, 'solar_system_widget') === 0) {
                        unset($sidebars_widgets[$sidebar_id][$key]);
                    }
                }
            }
        }
        update_option('sidebars_widgets', $sidebars_widgets);
    }

    // 3. プラグイン固有のオプション削除
    delete_option('solar_system_widget_version');
    delete_option('solar_system_widget_settings');

    // 4. トランジェントの削除
    delete_transient('solar_system_widget_cache');

    // 5. スケジュールされたイベントの削除
    wp_clear_scheduled_hook('solar_system_widget_daily_update');
}

// アンインストール処理の実行
solar_system_widget_uninstall();

if (defined('WP_DEBUG') && WP_DEBUG) {
    error_log('Solar System Widget: Uninstall completed successfully');
}
