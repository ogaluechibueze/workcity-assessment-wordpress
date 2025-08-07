<?php
/**
 * Plugin Name: Workcity Client Projects
 * Description: Custom post type for client projects with meta fields, shortcode, AJAX filters, and REST API.
 * Version: 1.1
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) exit;

require_once plugin_dir_path( __FILE__ ) . 'includes/post-types.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/meta-fields.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/shortcode.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/ajax-filters.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/rest-api.php';
