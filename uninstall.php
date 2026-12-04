<?php
/**
 * Uninstall cleanup for Subscribe.
 *
 * Runs when the plugin is deleted from wp-admin. Removes the plugin's options
 * and every stored subscriber (the subscribe_subscriber custom post type, which
 * holds emails and recorded consent).
 *
 * @package Subscribe
 */

declare(strict_types=1);

defined('WP_UNINSTALL_PLUGIN') || exit;

/**
 * Remove this plugin's options from the current site.
 */
function subscribe_uninstall_site(): void
{
    delete_option('subscribe_settings');
    delete_option('subscribe_db_version');

    do {
        $ids = get_posts([
            'post_type'      => 'subscribe_subscriber',
            'post_status'    => ['any', 'trash'], // 'any' skips the trash
            'fields'         => 'ids',
            'posts_per_page' => 100,
            'no_found_rows'  => true,
        ]);
        $gone = 0;
        foreach ($ids as $id) {
            $gone += wp_delete_post((int) $id, true) ? 1 : 0;
        }
        // Stop when nothing was deleted: another plugin may veto the deletion.
    } while ($gone > 0);
}

// Options are per site, so a network uninstall has to visit every site.
if (is_multisite()) {
    foreach (get_sites(['fields' => 'ids', 'number' => 0]) as $subscribe_site_id) {
        switch_to_blog((int) $subscribe_site_id);
        subscribe_uninstall_site();
        restore_current_blog();
    }
    unset($subscribe_site_id);
} else {
    subscribe_uninstall_site();
}

// The PRO banner's dismissal is stored per user, so it belongs to the
// plugin rather than to the site content. User meta is global, not
// per-site, which is why this uses delete_metadata's \$delete_all rather
// than a loop over the users of one blog.
delete_metadata('user', 0, 'subscribe_pro_banner_dismissed', '', true);
