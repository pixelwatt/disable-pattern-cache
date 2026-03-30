<?php
// wp-content/mu-plugins/disable-pattern-cache.php

add_action( 'init', function() {
    if ( ! defined( 'WP_DEBUG' ) || ! WP_DEBUG ) {
        return;
    }
    $theme = wp_get_theme();
    $theme->delete_pattern_cache();
    if ( $theme->parent() ) {
        $theme->parent()->delete_pattern_cache();
    }
}, 0 );
