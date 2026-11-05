<?php
/**
 * Header.
 *
 * @package monte-napoleone
 */

defined( 'ABSPATH' ) || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="mn-page" dir="rtl">

<header class="mn-header">
	<div class="mn-header__in">
		<a class="mn-header__logo" href="<?php echo esc_url( is_front_page() ? '#top' : home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<?php if ( mn_mod( 'header_logo' ) ) : ?>
				<img src="<?php echo esc_url( mn_mod( 'header_logo' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<?php else : ?>
				<span style="color:#fff;font-weight:800;font-size:18px"><?php bloginfo( 'name' ); ?></span>
			<?php endif; ?>
		</a>

		<nav class="nav" aria-label="القائمة الرئيسية">
			<?php
			if ( has_nav_menu( 'header' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'header',
						'container'      => false,
						'depth'          => 1,
					)
				);
			} else {
				$prefix = is_front_page() ? '' : home_url( '/' );
				foreach ( mn_list( 'nav_items' ) as $item ) {
					if ( empty( $item['label'] ) ) {
						continue;
					}
					$url = isset( $item['url'] ) ? $item['url'] : '#';
					if ( '' !== $url && '#' === $url[0] ) {
						$url = $prefix . $url;
					}
					echo '<a href="' . esc_url( $url ) . '">' . esc_html( $item['label'] ) . '</a>';
				}
			}
			?>
		</nav>

		<div class="mn-header__actions">
			<a class="btn btn-o btn-sm mn-wa-btn mn-wa--header" href="<?php echo esc_url( mn_wa_href() ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( mn_mod( 'whatsapp_btn_text' ) ); ?>" style="border-color:rgba(255,255,255,.35)">
				<?php echo mn_icon( 'whatsapp', 20 ); // phpcs:ignore ?>
				<span class="hdr-wa-label"><?php mn_e( 'whatsapp_btn_text' ); ?></span>
			</a>
			<?php mn_reg_button( 'btn btn-y btn-sm' ); ?>
		</div>
	</div>
</header>
