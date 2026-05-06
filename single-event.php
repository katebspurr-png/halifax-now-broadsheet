<?php
/**
 * Single event template.
 *
 * @package HalifaxNowBroadsheet
 */

get_header();

the_post();
$event   = hfx_event_detail_payload( get_the_ID() );
$related = hfx_get_related_events_payload( get_the_ID(), 3 );

$event_timestamp = ! empty( $event['date'] ) ? strtotime( (string) $event['date'] ) : false;
$event_date      = $event_timestamp ? date_i18n( 'F j, Y', $event_timestamp ) : '';
$event_time      = ! empty( $event['time'] ) ? date_i18n( 'g:i a', strtotime( (string) $event['time'] ) ) : '';
$hero_meta       = trim( $event_date . ( $event_time ? ' · ' . $event_time : '' ) );
$hero_location   = trim( (string) $event['venue'] . ( ! empty( $event['hood'] ) ? ' · ' . (string) $event['hood'] : '' ) );
$maps_query      = '';
if ( ! empty( $event['venueAddress'] ) ) {
	$maps_query = rawurlencode( (string) $event['venueAddress'] );
}
?>
<div class="v4-root bed-root">
	<section class="bed-hero">
		<?php
		hfx_event_image_e(
			(string) $event['image'],
			hfx_event_category_label( $event ) ?: ( $event['category'] ?? '' ),
			(string) $event['title'],
			'bed-hero-img',
			array_key_exists( 'hue', $event ) ? (int) $event['hue'] : null
		);
		?>
		<div class="bed-hero-overlay"></div>
		<div class="bed-hero-top bed-wrap">
			<a class="bed-back" href="<?php echo esc_url( home_url( '/browse/' ) ); ?>"><?php esc_html_e( '← All events', 'halifax-now-broadsheet' ); ?></a>
			<?php if ( ! empty( $event['pick'] ) ) : ?>
				<div class="bed-pick-stamp"><?php esc_html_e( "★ Critic's Pick", 'halifax-now-broadsheet' ); ?></div>
			<?php endif; ?>
		</div>
		<div class="bed-hero-bottom bed-wrap">
			<div class="bed-meta-row">
				<span class="bed-category"><?php echo esc_html( hfx_event_category_label( $event ) ); ?></span>
				<?php if ( '' !== $hero_meta ) : ?>
					<span class="bed-meta"><?php echo esc_html( $hero_meta ); ?></span>
				<?php endif; ?>
				<?php if ( '' !== $hero_location ) : ?>
					<span class="bed-location"><?php echo esc_html( $hero_location ); ?></span>
				<?php endif; ?>
			</div>
			<h1 class="bed-h1"><?php the_title(); ?></h1>
		</div>
	</section>

	<section class="v4-sec bed-wrap">
		<div class="bed-grid">
			<main class="bed-body">
				<p class="bed-lede"><?php echo esc_html( (string) $event['fullBlurb'] ); ?></p>

				<?php if ( ! empty( $event['bodyBlocks'] ) && is_array( $event['bodyBlocks'] ) ) : ?>
					<div class="bed-body-blocks">
						<?php foreach ( $event['bodyBlocks'] as $block ) : ?>
							<?php if ( ! is_array( $block ) || empty( $block['text'] ) ) : ?>
								<?php continue; ?>
							<?php endif; ?>
							<?php $kind = isset( $block['kind'] ) ? (string) $block['kind'] : 'p'; ?>
							<?php if ( 'h' === $kind ) : ?>
								<h3 class="bed-body-h"><?php echo esc_html( (string) $block['text'] ); ?></h3>
							<?php elseif ( 'note' === $kind ) : ?>
								<div class="bed-note"><?php echo esc_html( (string) $block['text'] ); ?></div>
							<?php else : ?>
								<p class="bed-body-p"><?php echo esc_html( (string) $block['text'] ); ?></p>
							<?php endif; ?>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $event['lineup'] ) && is_array( $event['lineup'] ) ) : ?>
					<div class="bed-lineup">
						<div class="bed-lineup-hd">
							<span class="t"><?php esc_html_e( 'On the ', 'halifax-now-broadsheet' ); ?><em><?php esc_html_e( 'bill', 'halifax-now-broadsheet' ); ?></em></span>
							<span class="s"><?php echo esc_html( count( $event['lineup'] ) ); ?> <?php esc_html_e( 'acts', 'halifax-now-broadsheet' ); ?></span>
						</div>
						<?php foreach ( $event['lineup'] as $i => $act ) : ?>
							<div class="bed-lineup-row">
								<span class="n"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
								<span class="a"><?php echo esc_html( (string) $act ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $event['tags'] ) && is_array( $event['tags'] ) ) : ?>
					<div class="bed-tags">
						<?php foreach ( $event['tags'] as $tag ) : ?>
							<span class="bed-tag"><?php echo esc_html( (string) $tag ); ?></span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( ! empty( $related ) ) : ?>
					<section class="bed-related">
						<div class="bed-related-hd">
							<h2><?php esc_html_e( 'You might also ', 'halifax-now-broadsheet' ); ?><em><?php esc_html_e( 'like', 'halifax-now-broadsheet' ); ?></em></h2>
						</div>
						<div class="bed-related-grid">
							<?php foreach ( $related as $item ) : ?>
								<article class="bed-related-card">
									<a href="<?php echo esc_url( (string) $item['url'] ); ?>">
										<?php hfx_event_image_e( (string) $item['image'], hfx_event_category_label( $item ), (string) $item['title'], 'bed-related-img', array_key_exists( 'hue', $item ) ? (int) $item['hue'] : null ); ?>
										<div class="bed-related-body">
											<?php if ( ! empty( $item['pick'] ) ) : ?>
												<div class="bed-related-pick">★ <?php esc_html_e( 'Pick', 'halifax-now-broadsheet' ); ?></div>
											<?php endif; ?>
											<div class="bed-related-meta"><?php echo esc_html( (string) $item['date'] . ' · ' . (string) $item['time'] ); ?></div>
											<h3><?php echo esc_html( (string) $item['title'] ); ?></h3>
											<div class="bed-related-sub"><?php echo esc_html( (string) $item['venue'] . ' · ' . (string) $item['priceLabel'] ); ?></div>
										</div>
									</a>
								</article>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>
			</main>

			<aside class="bed-side">
				<div class="bed-keybox">
					<div class="hd"><?php esc_html_e( 'Event ', 'halifax-now-broadsheet' ); ?><em><?php esc_html_e( 'Details', 'halifax-now-broadsheet' ); ?></em></div>
					<div class="body">
						<div class="bed-keyrow"><div class="bed-kt"><?php esc_html_e( 'Date', 'halifax-now-broadsheet' ); ?></div><div class="bed-kv"><?php echo esc_html( $event_date ); ?></div></div>
						<div class="bed-keyrow"><div class="bed-kt"><?php esc_html_e( 'Time', 'halifax-now-broadsheet' ); ?></div><div class="bed-kv"><?php echo esc_html( $event_time . ( ! empty( $event['duration'] ) ? ' · ' . (string) $event['duration'] : '' ) ); ?></div></div>
						<div class="bed-keyrow"><div class="bed-kt"><?php esc_html_e( 'Venue', 'halifax-now-broadsheet' ); ?></div><div class="bed-kv"><?php echo esc_html( (string) $event['venue'] ); ?></div></div>
						<?php if ( ! empty( $event['venueAddress'] ) ) : ?>
							<div class="bed-keyrow"><div class="bed-kt"><?php esc_html_e( 'Address', 'halifax-now-broadsheet' ); ?></div><div class="bed-kv"><?php echo esc_html( (string) $event['venueAddress'] ); ?></div></div>
						<?php endif; ?>
						<div class="bed-keyrow"><div class="bed-kt"><?php esc_html_e( 'Neighbourhood', 'halifax-now-broadsheet' ); ?></div><div class="bed-kv"><?php echo esc_html( (string) $event['hood'] ); ?></div></div>
						<div class="bed-keyrow"><div class="bed-kt"><?php esc_html_e( 'Price', 'halifax-now-broadsheet' ); ?></div><div class="bed-kv"><?php echo esc_html( (string) $event['priceLabel'] ); ?></div></div>
						<?php if ( ! empty( $event['age'] ) ) : ?>
							<div class="bed-keyrow"><div class="bed-kt"><?php esc_html_e( 'Age', 'halifax-now-broadsheet' ); ?></div><div class="bed-kv"><?php echo esc_html( (string) $event['age'] ); ?></div></div>
						<?php endif; ?>
						<?php if ( ! empty( $event['accessibility'] ) ) : ?>
							<div class="bed-keyrow"><div class="bed-kt"><?php esc_html_e( 'Accessibility', 'halifax-now-broadsheet' ); ?></div><div class="bed-kv"><?php echo esc_html( (string) $event['accessibility'] ); ?></div></div>
						<?php endif; ?>
					</div>
					<div class="bed-cta-wrap">
						<?php if ( ! empty( $event['ticketUrl'] ) && filter_var( (string) $event['ticketUrl'], FILTER_VALIDATE_URL ) ) : ?>
							<a class="bed-cta <?php echo 'free' === $event['price'] ? 'is-free' : ''; ?>" href="<?php echo esc_url( (string) $event['ticketUrl'] ); ?>" rel="noopener noreferrer" target="_blank">
								<?php echo esc_html( 'free' === $event['price'] ? __( 'Free — just show up', 'halifax-now-broadsheet' ) : sprintf( __( 'Get tickets · %s →', 'halifax-now-broadsheet' ), (string) $event['priceLabel'] ) ); ?>
							</a>
						<?php else : ?>
							<div class="bed-cta static is-free">
								<?php echo esc_html( 'free' === $event['price'] ? __( 'Free — just show up', 'halifax-now-broadsheet' ) : sprintf( __( '%s · Door only', 'halifax-now-broadsheet' ), (string) $event['priceLabel'] ) ); ?>
							</div>
						<?php endif; ?>
						<?php if ( '' !== $maps_query ) : ?>
							<a class="bed-cta alt" href="<?php echo esc_url( 'https://www.google.com/maps/search/?api=1&query=' . $maps_query ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Get directions →', 'halifax-now-broadsheet' ); ?></a>
						<?php endif; ?>
						<?php if ( ! empty( $event['venueUrl'] ) && filter_var( (string) $event['venueUrl'], FILTER_VALIDATE_URL ) ) : ?>
							<a class="bed-venue-link" href="<?php echo esc_url( (string) $event['venueUrl'] ); ?>" rel="noopener noreferrer" target="_blank"><?php esc_html_e( 'Venue website →', 'halifax-now-broadsheet' ); ?></a>
						<?php endif; ?>
					</div>
				</div>
				<div class="bed-calendar">
					<div class="icon">📅</div>
					<div>
						<div class="l"><?php esc_html_e( 'Add to calendar', 'halifax-now-broadsheet' ); ?></div>
						<div class="v"><?php echo esc_html( trim( $event_date . ( $event_time ? ', ' . $event_time : '' ) ) ); ?></div>
					</div>
				</div>
				<div class="bed-correction">
					<?php esc_html_e( 'Something wrong? ', 'halifax-now-broadsheet' ); ?>
					<a href="<?php echo esc_url( home_url( '/submit/' ) ); ?>"><?php esc_html_e( 'Submit a correction →', 'halifax-now-broadsheet' ); ?></a>
				</div>
			</aside>
		</div>
	</section>
</div>
<?php
get_footer();
