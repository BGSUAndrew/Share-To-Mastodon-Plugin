<?php 
    /*
    * Plugin Name: SHARE-TO-MASTODON
    * Author: Andrew O'Connor
    * Author URI: https://andrewoconnor.tech   
    */

    do_action('my_mastodon_hook');

    function share_to_mastodon() {
        echo '<button class="shareButton">';
        echo '<a onclick = "shareToMastodon()"
                id="mastodon-link"
                target="_blank"
                title="share on mastodon"
                href="#"
                class="shareLink">
                Share to Mastodon
            </a>';
        echo '</button>';

    }

    add_action('my_mastodon_hook', 'share_to_mastodon');

    function mastodon_js() {
        wp_enqueue_script('mastodon-js', plugins_url('/js/mastodon.js', __FILE__));
    }
    add_action('wp_enqueue_scripts','mastodon_js')

?>