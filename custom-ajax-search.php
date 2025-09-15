<?php
/*
Plugin Name: Custom Ajax Search
Plugin URI:  https://pixelvega.com
Description: AJAX-powered search bar with thumbnails. Shortcode: [cajax_search]
Version:     1.2.1
Author:      Pixelvega LTD
Author URI:  https://pixelvega.com
License:     GPL2
*/

if (! defined('ABSPATH')) exit; // No direct access

// Enqueue scripts & styles
function cajax_enqueue_assets()
{
    wp_enqueue_style('cajax-style', plugin_dir_url(__FILE__) . 'style.css', array(), '1.0');
    wp_enqueue_script('cajax-script', plugin_dir_url(__FILE__) . 'script.js', array('jquery'), '1.0', true);
    wp_localize_script('cajax-script', 'cajax_params', array(
        'ajax_url' => admin_url('admin-ajax.php')
    ));
}
add_action('wp_enqueue_scripts', 'cajax_enqueue_assets');

// Shortcode for search form
function cajax_search_form_shortcode()
{
    ob_start(); ?>
    <form action="/" method="get" class="cajax-search-form">
        <div class="cajax-form-wrapper">
            <input type="search"
                class="live-search"
                placeholder="Search..."
                name="s" />
            <span class="reset-search"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 14 14" fill="none">
                    <path d="M13 1L1 13M1 1L13 13" stroke="var(--e-global-color-7fd4a9a)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg></span>
            <button type="submit"> <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none">
                    <path
                        d="M21 21L16.65 16.65M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z"
                        stroke="var(--e-global-color-7fd4a9a)"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg></button>
        </div>
        <div class="search-results"></div>
    </form>

<?php
    return ob_get_clean();
}
add_shortcode('cajax_search', 'cajax_search_form_shortcode');

// Handle Ajax request
function cajax_live_search()
{
    $query = sanitize_text_field($_POST['query']);

    $args = array(
        'post_type' => 'post',
        's' => $query,
        'posts_per_page' => 30
    );
    $search_query = new WP_Query($args);

    $results = array();

    if ($search_query->have_posts()) {
        while ($search_query->have_posts()) {
            $search_query->the_post();
            $results[] = array(
                'title' => get_the_title(),
                'url'   => get_permalink(),
                'thumb' => get_the_post_thumbnail_url(get_the_ID(), 'thumbnail')
            );
        }
        wp_reset_postdata();
    }

    wp_send_json($results);
}
add_action('wp_ajax_cajax_live_search', 'cajax_live_search');
add_action('wp_ajax_nopriv_cajax_live_search', 'cajax_live_search');
