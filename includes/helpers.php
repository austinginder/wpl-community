<?php
defined( 'ABSPATH' ) || exit;

/**
 * Template helpers used by the wordpress-lancaster theme.
 */

function wpl_accent() {
	$settings = wpl_get_settings();
	return $settings['accent'];
}

function wpl_show_wordcamp_banner() {
	$settings = wpl_get_settings();
	return (bool) $settings['show_wordcamp_banner'];
}

function wpl_localmeet_url() {
	$settings = wpl_get_settings();
	return $settings['localmeet_url'];
}

function wpl_directions_url() {
	$settings = wpl_get_settings();
	return $settings['directions_url'];
}

function wpl_venue_photo_id() {
	$settings = wpl_get_settings();
	return (int) $settings['venue_photo_id'];
}

/**
 * Next meetup: third Thursday of the current month, or next month if it
 * already passed (meetup day itself still counts as upcoming).
 */
function wpl_next_meetup() {
	$tz    = wp_timezone();
	$today = new DateTimeImmutable( 'today', $tz );

	$third_thursday = function ( DateTimeImmutable $month_start ) {
		return $month_start->modify( 'third thursday of this month' );
	};

	$next = $third_thursday( $today->modify( 'first day of this month' ) );
	if ( $next < $today ) {
		$next = $third_thursday( $today->modify( 'first day of next month' ) );
	}
	return $next;
}

function wpl_next_meetup_date() {
	return wpl_next_meetup()->format( 'l, F j' );
}

function wpl_next_meetup_short() {
	return wpl_next_meetup()->format( 'M j' );
}

/**
 * Recent meetup topics, newest first (menu_order ascending = display order).
 *
 * @return array[] Each item: ['when' => string, 'title' => string]
 */
function wpl_recent_topics( $count = 6 ) {
	$posts = get_posts(
		array(
			'post_type'      => 'wpl_topic',
			'posts_per_page' => $count,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		)
	);

	return array_map(
		function ( $post ) {
			return array(
				'when'  => get_post_meta( $post->ID, 'wpl_when', true ),
				'title' => get_the_title( $post ),
			);
		},
		$posts
	);
}

/**
 * WordCamp history in display order.
 *
 * @return array[] Each item: ['year' => string, 'note' => string]
 */
function wpl_wordcamps() {
	$posts = get_posts(
		array(
			'post_type'      => 'wpl_wordcamp',
			'posts_per_page' => -1,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
		)
	);

	return array_map(
		function ( $post ) {
			return array(
				'year' => get_the_title( $post ),
				'note' => $post->post_excerpt,
			);
		},
		$posts
	);
}
