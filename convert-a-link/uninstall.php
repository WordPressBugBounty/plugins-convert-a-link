<?php

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

function cal_aiv_uninstall_site() {
    global $wpdb;

    // Only cal_* names: the standalone Awin AI Visibility plugin's awin_aiv_* data is left alone.
    delete_option('cal_publisherId');
    delete_option('cal_aiv_status');
    delete_option('cal_aiv_enabled');
    delete_option('cal_aiv_setup_version');

    delete_option('cal_aiv_bot_list');
    delete_transient('cal_aiv_retry_count');

    wp_clear_scheduled_hook('cal_aiv_setup');
    wp_clear_scheduled_hook('cal_aiv_bot_refresh');
    wp_clear_scheduled_hook('cal_aiv_retry_fetch');
    wp_clear_scheduled_hook('cal_aiv_flush');

    // No WordPress API deletes options by prefix.
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
    $wpdb->query($wpdb->prepare("DELETE FROM {$wpdb->options} WHERE option_name LIKE %s", $wpdb->esc_like('cal_aiv_q_') . '%'));
}

if (!is_multisite()) {
    cal_aiv_uninstall_site();
    return;
}

// Uninstall runs once for the network, but each site stores its own data.
$cal_aiv_offset = 0;
do {
    $cal_aiv_site_ids = get_sites(array('fields' => 'ids', 'number' => 100, 'offset' => $cal_aiv_offset));
    foreach ($cal_aiv_site_ids as $cal_aiv_site_id) {
        switch_to_blog($cal_aiv_site_id);
        cal_aiv_uninstall_site();
        restore_current_blog();
    }
    $cal_aiv_offset += 100;
} while (count($cal_aiv_site_ids) === 100);
