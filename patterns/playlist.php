<?php
if ( ! defined( "ABSPATH" ) ) exit;

/**
 * Title: Audio Playlist
 * Slug: themekickstarter/playlist
 * Categories: themekickstarter
 * Description: Heading plus the WordPress 7.1 Playlist block—add audio files in the editor.
 */
?>
<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group">
    <!-- wp:heading {"textAlign":"center"} -->
    <h2 class="wp-block-heading has-text-align-center">Listen</h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"align":"center"} -->
    <p class="has-text-align-center">Select the Playlist block and add audio from the Media Library.</p>
    <!-- /wp:paragraph -->

    <!-- wp:playlist -->
    <figure class="wp-block-playlist">
        <ol class="wp-block-playlist__tracklist wp-block-playlist__tracklist-show-numbers"></ol>
    </figure>
    <!-- /wp:playlist -->
</div>
<!-- /wp:group -->
