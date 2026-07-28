<?php
if(!defined('ABSPATH')) exit;
function awp_setup(){add_theme_support('title-tag');add_theme_support('post-thumbnails');add_theme_support('woocommerce');register_nav_menus(['primary'=>'Primary Menu']);}
add_action('after_setup_theme','awp_setup');
function awp_assets(){wp_enqueue_style('awp-style',get_stylesheet_uri(),[],wp_get_theme()->get('Version'));}
add_action('wp_enqueue_scripts','awp_assets');