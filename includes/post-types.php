<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'wpl_register_post_types' );

function wpl_register_post_types() {
	register_post_type(
		'wpl_topic',
		array(
			'labels'       => array(
				'name'          => 'Meetup Topics',
				'singular_name' => 'Meetup Topic',
				'add_new_item'  => 'Add New Meetup Topic',
				'edit_item'     => 'Edit Meetup Topic',
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-megaphone',
			'supports'     => array( 'title', 'page-attributes' ),
			'show_in_rest' => true,
		)
	);

	register_post_type(
		'wpl_wordcamp',
		array(
			'labels'       => array(
				'name'          => 'WordCamps',
				'singular_name' => 'WordCamp',
				'add_new_item'  => 'Add New WordCamp',
				'edit_item'     => 'Edit WordCamp',
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-tickets-alt',
			'supports'     => array( 'title', 'excerpt', 'page-attributes' ),
			'show_in_rest' => true,
		)
	);

	register_post_meta(
		'wpl_topic',
		'wpl_when',
		array(
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}

// "When" column + quick edit field for meetup topics.
add_filter( 'manage_wpl_topic_posts_columns', function ( $columns ) {
	$columns['wpl_when'] = 'When';
	return $columns;
} );

add_action( 'manage_wpl_topic_posts_custom_column', function ( $column, $post_id ) {
	if ( 'wpl_when' === $column ) {
		echo esc_html( get_post_meta( $post_id, 'wpl_when', true ) );
	}
}, 10, 2 );

// Simple meta box so the month label is editable without the block editor.
add_action( 'add_meta_boxes', function () {
	add_meta_box(
		'wpl_topic_when',
		'When (month label)',
		function ( $post ) {
			wp_nonce_field( 'wpl_topic_when', 'wpl_topic_when_nonce' );
			printf(
				'<input type="text" name="wpl_when" value="%s" class="widefat" placeholder="July 2026">',
				esc_attr( get_post_meta( $post->ID, 'wpl_when', true ) )
			);
		},
		'wpl_topic',
		'side'
	);
} );

add_action( 'save_post_wpl_topic', function ( $post_id ) {
	if ( ! isset( $_POST['wpl_topic_when_nonce'] ) || ! wp_verify_nonce( $_POST['wpl_topic_when_nonce'], 'wpl_topic_when' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['wpl_when'] ) ) {
		update_post_meta( $post_id, 'wpl_when', sanitize_text_field( wp_unslash( $_POST['wpl_when'] ) ) );
	}
} );
