<?php
defined( 'ABSPATH' ) || exit;

/**
 * Seed default content on activation so the site renders out of the box.
 * Only runs when the post types are empty.
 */
function wpl_seed_default_content() {
	if ( ! get_posts( array( 'post_type' => 'wpl_topic', 'posts_per_page' => 1, 'post_status' => 'any' ) ) ) {
		$topics = array(
			array( 'July 2026', 'Build Anything With Claude And WordPress' ),
			array( 'May 2026', 'WP Beacon and Beyond!' ),
			array( 'April 2026', 'WordPress News Night' ),
			array( 'March 2026', 'Building a Site with AI Tools: A Live Demo of ZipWP' ),
			array( 'February 2026', 'Claude Code with WordPress' ),
			array( 'October 2025', 'WordPress 6.9 Preview and WordCamp Canada Recap' ),
		);
		foreach ( $topics as $i => $topic ) {
			$post_id = wp_insert_post(
				array(
					'post_type'   => 'wpl_topic',
					'post_status' => 'publish',
					'post_title'  => $topic[1],
					'menu_order'  => $i,
				)
			);
			if ( $post_id && ! is_wp_error( $post_id ) ) {
				update_post_meta( $post_id, 'wpl_when', $topic[0] );
			}
		}
	}

	if ( ! get_posts( array( 'post_type' => 'wpl_wordcamp', 'posts_per_page' => 1, 'post_status' => 'any' ) ) ) {
		$wordcamps = array(
			array( '2014', 'The first — downtown Lancaster, with a contributor day at The Candy Factory.' ),
			array( '2016–17', 'Growing into an annual tradition of talks, help desks, and after-parties.' ),
			array( '2018–19', 'Two tracks at the IU13 center, beginner through advanced.' ),
			array( '2020', 'March 14 — the last one to date. The meetup never stopped.' ),
		);
		foreach ( $wordcamps as $i => $wc ) {
			wp_insert_post(
				array(
					'post_type'    => 'wpl_wordcamp',
					'post_status'  => 'publish',
					'post_title'   => $wc[0],
					'post_excerpt' => $wc[1],
					'menu_order'   => $i,
				)
			);
		}
	}
}
