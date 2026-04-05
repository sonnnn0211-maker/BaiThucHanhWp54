<?php
/*
Plugin Name: Network Site Stats
Network: true
*/

add_action('network_admin_menu', function() {
    add_menu_page(
        'Site Stats',
        'Site Stats',
        'manage_network',
        'site-stats',
        'render_stats'
    );
});

function render_stats() {
    echo '<h1>Network Stats</h1>';
    echo '<table border="1"><tr><th>ID</th><th>Name</th><th>Posts</th></tr>';

    $sites = get_sites();

    foreach ($sites as $site) {
        switch_to_blog($site->blog_id);

        echo '<tr>';
        echo '<td>' . $site->blog_id . '</td>';
        echo '<td>' . get_bloginfo('name') . '</td>';
        echo '<td>' . wp_count_posts()->publish . '</td>';
        echo '</tr>';

        restore_current_blog();
    }

    echo '</table>';
}