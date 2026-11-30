<?php
/**
 * Shop → Meetup-style event listings (club nights, not product grid).
 *
 * @package BadlandsBra
 */

defined('ABSPATH') || exit;

get_header('shop');
get_template_part('template-parts/meetup', 'listings');
get_footer('shop');
