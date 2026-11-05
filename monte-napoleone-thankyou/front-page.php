<?php
/**
 * The landing page (used automatically as the site front page).
 *
 * @package monte-napoleone
 */

defined( 'ABSPATH' ) || exit;

get_header();
$wa = mn_wa_href();
?>
<main id="main">

<!-- Hero -->
<section id="top" class="hero">
	<?php if ( mn_mod( 'hero_bg' ) ) : ?>
		<img class="hero__bg" src="<?php echo esc_url( mn_mod( 'hero_bg' ) ); ?>" alt="" fetchpriority="high">
	<?php endif; ?>
	<div class="hero__shade" aria-hidden="true"></div>
	<div class="hero__in">
		<div class="hero__copy">
			<?php if ( mn_mod( 'hero_logo' ) ) : ?>
				<img class="hero__logo" src="<?php echo esc_url( mn_mod( 'hero_logo' ) ); ?>" alt="<?php echo esc_attr( mn_mod( 'hero_title' ) ); ?>">
			<?php endif; ?>
			<?php if ( mn_mod( 'hero_kicker' ) ) : ?>
				<p class="hero__kicker"><?php mn_e( 'hero_kicker' ); ?></p>
			<?php endif; ?>
			<h1><?php mn_e( 'hero_title' ); ?><?php if ( mn_mod( 'hero_subtitle' ) ) : ?><span><?php mn_e( 'hero_subtitle' ); ?></span><?php endif; ?></h1>
			<?php if ( mn_mod( 'hero_text' ) ) : ?>
				<p class="hero__text"><?php echo wp_kses_post( mn_mod( 'hero_text' ) ); ?></p>
			<?php endif; ?>
			<div class="mn-btns" style="margin-top:6px">
				<?php mn_reg_button( 'btn btn-y btn-lg', true ); ?>
				<?php mn_wa_button( 'btn btn-o btn-lg', 22, null, 'hero' ); ?>
			</div>
		</div>
		<?php $facts = mn_list( 'hero_facts' ); ?>
		<?php if ( $facts ) : ?>
			<div class="hero__facts">
				<?php foreach ( $facts as $f ) : ?>
					<div class="hero__fact">
						<small><?php echo esc_html( $f['label'] ); ?></small>
						<strong><?php echo esc_html( $f['value'] ); ?></strong>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php if ( mn_show( 'overview' ) ) : ?>
<!-- Overview -->
<section id="overview" class="mn-sec ov">
	<div class="mn-wrap ov__grid">
		<div class="ov__copy">
			<?php mn_eyebrow( 'overview' ); ?>
			<?php mn_title( 'overview' ); ?>
			<?php if ( mn_mod( 'overview_text' ) ) : ?>
				<p class="ov__text"><?php echo wp_kses_post( mn_mod( 'overview_text' ) ); ?></p>
			<?php endif; ?>
			<?php $stats = mn_list( 'overview_stats' ); ?>
			<?php if ( $stats ) : ?>
				<div class="ov__stats">
					<?php foreach ( $stats as $s ) : ?>
						<div class="ov__stat"><b dir="ltr"><?php echo esc_html( $s['num'] ); ?></b><span><?php echo esc_html( $s['label'] ); ?></span></div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<div class="mn-btns" style="padding-top:4px">
				<?php mn_reg_button( 'btn btn-y btn-md' ); ?>
				<?php mn_wa_button( 'btn btn-od btn-md', 20, null, 'overview' ); ?>
			</div>
		</div>
		<div class="ov__media">
			<?php if ( mn_mod( 'overview_img_main' ) ) : ?>
				<img class="ov__img1" src="<?php echo esc_url( mn_mod( 'overview_img_main' ) ); ?>" alt="<?php echo esc_attr( mn_mod( 'hero_title' ) ); ?>" loading="lazy">
			<?php endif; ?>
			<?php if ( mn_mod( 'overview_img_secondary' ) ) : ?>
				<img class="ov__img2 hide-sm" src="<?php echo esc_url( mn_mod( 'overview_img_secondary' ) ); ?>" alt="" loading="lazy">
			<?php endif; ?>
			<div class="ov__corner" aria-hidden="true"></div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( mn_show( 'features' ) ) : ?>
<!-- Features -->
<section id="features" class="mn-sec feat mn-dark">
	<div class="mn-wrap" style="display:flex;flex-direction:column;gap:clamp(36px,4.5vw,56px)">
		<div class="feat__head">
			<div style="display:flex;flex-direction:column;gap:16px;max-width:680px">
				<?php mn_eyebrow( 'features' ); ?>
				<?php mn_title( 'features' ); ?>
			</div>
			<?php mn_wa_button( 'btn btn-o btn-md', 20, null, 'features' ); ?>
		</div>
		<div class="feat-grid">
			<?php foreach ( mn_list( 'features' ) as $f ) : ?>
				<a class="feat-card<?php echo ! empty( $f['highlight'] ) ? ' is-hl' : ''; ?>" href="#register" data-mn-modal>
					<span class="feat-card__ic">
						<?php if ( ! empty( $f['image'] ) ) : ?>
							<img src="<?php echo esc_url( $f['image'] ); ?>" alt="" loading="lazy">
						<?php else : ?>
							<?php echo mn_icon( isset( $f['icon'] ) ? $f['icon'] : 'star', 26 ); // phpcs:ignore ?>
						<?php endif; ?>
					</span>
					<h3><?php echo esc_html( $f['title'] ); ?></h3>
					<?php if ( ! empty( $f['text'] ) ) : ?><p><?php echo esc_html( $f['text'] ); ?></p><?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( mn_show( 'location' ) ) : ?>
<!-- Location -->
<section id="location" class="mn-sec loc">
	<div class="mn-wrap loc__grid">
		<div class="loc__copy">
			<?php mn_eyebrow( 'location' ); ?>
			<?php mn_title( 'location' ); ?>
			<div class="loc__cards">
				<?php foreach ( mn_list( 'distances' ) as $d ) : ?>
					<a class="loc-card" href="#register" data-mn-modal>
						<span class="loc-card__n"><b><?php echo esc_html( $d['num'] ); ?></b><i><?php echo esc_html( $d['unit'] ); ?></i></span>
						<span class="loc-card__p"><?php echo esc_html( $d['place'] ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
			<div class="mn-btns" style="padding-top:4px">
				<?php mn_wa_button( 'btn btn-od btn-md', 20, null, 'location' ); ?>
				<?php mn_reg_button( 'btn btn-y btn-md' ); ?>
			</div>
		</div>
		<?php if ( mn_mod( 'location_map' ) ) : ?>
			<div class="loc__map">
				<?php if ( mn_mod( 'location_map_link' ) ) : ?><a href="<?php echo esc_url( mn_mod( 'location_map_link' ) ); ?>" target="_blank" rel="noopener"><?php endif; ?>
				<img src="<?php echo esc_url( mn_mod( 'location_map' ) ); ?>" alt="<?php echo esc_attr( mn_mod( 'location_map_alt' ) ); ?>" loading="lazy">
				<?php if ( mn_mod( 'location_map_link' ) ) : ?></a><?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<?php if ( mn_show( 'units' ) ) : ?>
<!-- Units -->
<section id="units" class="mn-sec units">
	<div class="mn-wrap" style="display:flex;flex-direction:column;gap:clamp(32px,4vw,52px)">
		<div style="display:flex;flex-direction:column;gap:16px;max-width:700px">
			<?php mn_eyebrow( 'units' ); ?>
			<?php mn_title( 'units' ); ?>
		</div>
		<div class="units__grid">
			<?php foreach ( mn_list( 'units' ) as $u ) : ?>
				<article class="card">
					<?php if ( ! empty( $u['image'] ) ) : ?>
						<img src="<?php echo esc_url( $u['image'] ); ?>" alt="<?php echo esc_attr( $u['type'] ); ?>" loading="lazy">
					<?php endif; ?>
					<div class="card__body">
						<h3><?php echo esc_html( $u['type'] ); ?></h3>
						<?php if ( ! empty( $u['price'] ) ) : ?>
							<div class="card__price">
								<small><?php mn_e( 'units_price_label' ); ?></small>
								<strong><?php echo esc_html( $u['price'] ); ?> <span><?php mn_e( 'units_currency' ); ?></span></strong>
							</div>
						<?php endif; ?>
						<div class="card__cta">
							<?php mn_reg_button( 'btn btn-y' ); ?>
							<a class="btn btn-od card__wa mn-wa-btn mn-wa--units" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( mn_mod( 'whatsapp_btn_text' ) ); ?>"><?php echo mn_icon( 'whatsapp', 22 ); // phpcs:ignore ?></a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
		<?php if ( mn_mod( 'units_note' ) ) : ?>
			<div class="units__note">
				<?php echo mn_icon( 'calendar', 26 ); // phpcs:ignore ?>
				<span><?php mn_e( 'units_note' ); ?></span>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<?php if ( mn_show( 'payment' ) ) : ?>
<!-- Payment -->
<section id="payment" class="mn-sec pay mn-dark">
	<div class="mn-wrap" style="display:flex;flex-direction:column;gap:clamp(32px,4vw,52px)">
		<div class="pay__head">
			<?php mn_eyebrow( 'payment' ); ?>
			<?php mn_title( 'payment' ); ?>
		</div>
		<div class="pay__grid">
			<?php foreach ( mn_list( 'plans' ) as $p ) : ?>
				<a class="plan-card" href="#register" data-mn-modal>
					<small><?php echo esc_html( $p['pre'] ); ?></small>
					<b><?php echo esc_html( $p['big'] ); ?></b>
					<span><?php echo esc_html( $p['label'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
		<div class="mn-btns" style="justify-content:center">
			<?php mn_reg_button( 'btn btn-y btn-lg' ); ?>
			<?php mn_wa_button( 'btn btn-o btn-lg', 22, null, 'payment' ); ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php
$slides = mn_list( 'gallery' );
if ( mn_show( 'gallery' ) && $slides ) :
	$total = count( $slides );
	?>
<!-- Gallery -->
<section id="gallery" class="mn-sec gal mn-dark" data-mn-gallery data-autoplay="<?php echo esc_attr( (int) mn_mod( 'gallery_autoplay' ) ); ?>">
	<div class="mn-wrap" style="display:flex;flex-direction:column;gap:28px">
		<div class="gal__head">
			<div style="display:flex;flex-direction:column;gap:16px">
				<?php mn_eyebrow( 'gallery' ); ?>
				<?php mn_title( 'gallery' ); ?>
			</div>
			<span class="gal__count" dir="ltr" aria-live="polite"><b data-mn-num>01</b> / <?php echo esc_html( str_pad( (string) $total, 2, '0', STR_PAD_LEFT ) ); ?></span>
		</div>
		<div class="gal-frame">
			<?php foreach ( $slides as $i => $s ) : ?>
				<img class="<?php echo 0 === $i ? 'is-active' : ''; ?><?php echo ( isset( $s['fit'] ) && 'contain' === $s['fit'] ) ? ' is-contain' : ''; ?>" src="<?php echo esc_url( $s['image'] ); ?>" alt="<?php echo esc_attr( $s['caption'] ); ?>" data-caption="<?php echo esc_attr( $s['caption'] ); ?>" loading="<?php echo 0 === $i ? 'eager' : 'lazy'; ?>">
			<?php endforeach; ?>
			<div class="gal-frame__shade" aria-hidden="true"></div>
			<span class="gal-caption" data-mn-caption><?php echo esc_html( $slides[0]['caption'] ); ?></span>
			<?php if ( $total > 1 ) : ?>
				<button class="gal-arrow gal-arrow--prev" type="button" data-mn-prev aria-label="الصورة السابقة"><?php echo mn_icon( 'chev-r', 22 ); // phpcs:ignore ?></button>
				<button class="gal-arrow gal-arrow--next" type="button" data-mn-next aria-label="الصورة التالية"><?php echo mn_icon( 'chev-l', 22 ); // phpcs:ignore ?></button>
			<?php endif; ?>
		</div>
		<?php if ( $total > 1 ) : ?>
			<div class="gal-dots">
				<?php foreach ( $slides as $i => $s ) : ?>
					<button type="button" aria-label="<?php echo esc_attr( 'عرض الصورة ' . ( $i + 1 ) . ': ' . $s['caption'] ); ?>"><span></span></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<?php if ( mn_show( 'register' ) ) : ?>
<!-- Registration -->
<section id="register" class="reg">
	<div class="reg__box">
		<?php mn_render_form( 'register', 'section' ); ?>
	</div>
</section>
<?php endif; ?>

</main>
<?php
get_footer();
