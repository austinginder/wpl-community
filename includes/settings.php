<?php
defined( 'ABSPATH' ) || exit;

/**
 * Community settings: accent color, WordCamp banner, venue photo, links.
 */

function wpl_accent_choices() {
	return array(
		'#3858e9' => 'WordPress Blue',
		'#21759b' => 'Classic Blue',
		'#7f54b3' => 'Woo Purple',
		'#d63638' => 'Alert Red',
	);
}

function wpl_default_settings() {
	return array(
		'accent'               => '#3858e9',
		'show_wordcamp_banner' => 0,
		'venue_photo_id'       => 0,
		'localmeet_url'        => 'https://localmeet.io/group/wordpress-lancaster',
		'directions_url'       => 'https://goo.gl/maps/2NFNcZFxQC1qi8M66',
	);
}

function wpl_get_settings() {
	$settings = get_option( 'wpl_community_settings', array() );
	return wp_parse_args( $settings, wpl_default_settings() );
}

add_action( 'admin_menu', function () {
	add_options_page(
		'Lancaster Community',
		'Lancaster Community',
		'manage_options',
		'wpl-community',
		'wpl_render_settings_page'
	);
} );

add_action( 'admin_init', function () {
	register_setting(
		'wpl_community',
		'wpl_community_settings',
		array( 'sanitize_callback' => 'wpl_sanitize_settings' )
	);
} );

function wpl_sanitize_settings( $input ) {
	$defaults = wpl_default_settings();
	$clean    = array();

	$accent          = isset( $input['accent'] ) ? $input['accent'] : $defaults['accent'];
	$clean['accent'] = array_key_exists( $accent, wpl_accent_choices() ) ? $accent : $defaults['accent'];

	$clean['show_wordcamp_banner'] = empty( $input['show_wordcamp_banner'] ) ? 0 : 1;
	$clean['venue_photo_id']       = isset( $input['venue_photo_id'] ) ? absint( $input['venue_photo_id'] ) : 0;
	$clean['localmeet_url']        = isset( $input['localmeet_url'] ) ? esc_url_raw( $input['localmeet_url'] ) : $defaults['localmeet_url'];
	$clean['directions_url']       = isset( $input['directions_url'] ) ? esc_url_raw( $input['directions_url'] ) : $defaults['directions_url'];

	return $clean;
}

function wpl_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$settings = wpl_get_settings();
	wp_enqueue_media();
	?>
	<div class="wrap">
		<h1>Lancaster Community</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'wpl_community' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">Accent color</th>
					<td>
						<?php foreach ( wpl_accent_choices() as $hex => $label ) : ?>
							<label style="display:inline-flex;align-items:center;gap:8px;margin-right:20px">
								<input type="radio" name="wpl_community_settings[accent]" value="<?php echo esc_attr( $hex ); ?>" <?php checked( $settings['accent'], $hex ); ?>>
								<span style="display:inline-block;width:18px;height:18px;border-radius:50%;background:<?php echo esc_attr( $hex ); ?>"></span>
								<?php echo esc_html( $label ); ?>
							</label>
						<?php endforeach; ?>
					</td>
				</tr>
				<tr>
					<th scope="row">WordCamp banner</th>
					<td>
						<label>
							<input type="checkbox" name="wpl_community_settings[show_wordcamp_banner]" value="1" <?php checked( $settings['show_wordcamp_banner'], 1 ); ?>>
							Show the "WordCamp Lancaster is coming back" banner
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row">Venue photo</th>
					<td>
						<input type="hidden" id="wpl-venue-photo-id" name="wpl_community_settings[venue_photo_id]" value="<?php echo esc_attr( $settings['venue_photo_id'] ); ?>">
						<div id="wpl-venue-photo-preview" style="margin-bottom:10px;max-width:360px">
							<?php if ( $settings['venue_photo_id'] ) { echo wp_get_attachment_image( $settings['venue_photo_id'], 'medium_large', false, array( 'style' => 'max-width:100%;height:auto;border-radius:8px' ) ); } ?>
						</div>
						<button type="button" class="button" id="wpl-venue-photo-select">Select photo</button>
						<button type="button" class="button" id="wpl-venue-photo-remove" <?php echo $settings['venue_photo_id'] ? '' : 'style="display:none"'; ?>>Remove</button>
						<p class="description">Shown in the "Where we meet" section. Leave empty for a placeholder.</p>
					</td>
				</tr>
				<tr>
					<th scope="row">LocalMeet group URL</th>
					<td><input type="url" class="regular-text" name="wpl_community_settings[localmeet_url]" value="<?php echo esc_attr( $settings['localmeet_url'] ); ?>"></td>
				</tr>
				<tr>
					<th scope="row">Directions URL</th>
					<td><input type="url" class="regular-text" name="wpl_community_settings[directions_url]" value="<?php echo esc_attr( $settings['directions_url'] ); ?>"></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<script>
	jQuery(function($){
		var frame;
		$('#wpl-venue-photo-select').on('click', function(e){
			e.preventDefault();
			if (frame) { frame.open(); return; }
			frame = wp.media({ title: 'Select venue photo', multiple: false, library: { type: 'image' } });
			frame.on('select', function(){
				var att = frame.state().get('selection').first().toJSON();
				$('#wpl-venue-photo-id').val(att.id);
				var url = (att.sizes && att.sizes.medium_large) ? att.sizes.medium_large.url : att.url;
				$('#wpl-venue-photo-preview').html('<img src="'+url+'" style="max-width:100%;height:auto;border-radius:8px">');
				$('#wpl-venue-photo-remove').show();
			});
			frame.open();
		});
		$('#wpl-venue-photo-remove').on('click', function(){
			$('#wpl-venue-photo-id').val('0');
			$('#wpl-venue-photo-preview').empty();
			$(this).hide();
		});
	});
	</script>
	<?php
}
