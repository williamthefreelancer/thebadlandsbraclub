<?php
/**
 * Template Name: Events shop (Meetup listings)
 * Meetup-style event discovery — used when WooCommerce shop is unavailable.
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

get_header();
get_template_part('template-parts/meetup', 'listings');
get_footer();
