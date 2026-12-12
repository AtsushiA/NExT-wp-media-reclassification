<?php
/**
 * プラグインアンインストール時のクリーンアップ処理
 */

// アンインストールフック経由でない直接アクセスを防止
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// ログディレクトリを削除
$upload_dir = wp_upload_dir();
$log_dir = $upload_dir['basedir'] . '/wp-media-reclassification-logs';

if (is_dir($log_dir)) {
    // glob('*') はドットファイル（.htaccess）を含まないため明示的に追加
    $files = array_merge((array) glob($log_dir . '/*'), array($log_dir . '/.htaccess'));
    if ($files) {
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
    rmdir($log_dir);
}
