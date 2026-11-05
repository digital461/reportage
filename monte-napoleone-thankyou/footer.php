<?php
/**
 * Footer + popup form + floating WhatsApp + mobile action bar.
 *
 * @package monte-napoleone
 */

defined( 'ABSPATH' ) || exit;
?>
<footer class="mn-footer">
	<div class="mn-wrap" style="display:flex;flex-direction:column;gap:32px">
		<div class="mn-footer__top">
			<div class="mn-footer__brand">
				<?php if ( mn_mod( 'footer_logo' ) ) : ?>
					<img src="<?php echo esc_url( mn_mod( 'footer_logo' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" loading="lazy">
				<?php endif; ?>
				<?php if ( mn_mod( 'footer_tagline' ) ) : ?>
					<span class="mn-footer__tag" dir="auto"><?php mn_e( 'footer_tagline' ); ?></span>
				<?php endif; ?>
			</div>
			<div class="mn-btns">
				<?php mn_wa_button( 'btn btn-o btn-md', 20, null, 'footer' ); ?>
				<?php mn_reg_button( 'btn btn-y btn-md' ); ?>
			</div>
		</div>
		<div class="mn-footer__copy"><?php echo esc_html( str_replace( '{year}', wp_date( 'Y' ), mn_mod( 'footer_copyright' ) ) ); ?></div>
	</div>
</footer>

<!-- Popup registration form -->
<div class="mn-modal" data-mn-modal-root hidden>
	<div class="mn-modal__box" role="dialog" aria-modal="true" aria-labelledby="mn-modal-title">
		<button type="button" class="mn-modal__close" data-mn-close aria-label="إغلاق"><?php echo mn_icon( 'close', 20 ); // phpcs:ignore ?></button>
		<?php mn_render_form( 'popup', 'modal' ); ?>
	</div>
</div>

<?php if ( mn_mod( 'show_whatsapp_fab' ) ) : ?>
<div class="fab">
	<a class="mn-wa-btn mn-wa--float" href="<?php echo esc_url( mn_wa_href() ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( mn_mod( 'whatsapp_btn_text' ) ); ?>"><?php echo mn_icon( 'whatsapp', 32 ); // phpcs:ignore ?></a>
</div>
<?php endif; ?>

<div class="mbar">
	<a class="mbar__reg" href="#register" data-mn-modal><?php mn_e( 'register_btn_text' ); ?></a>
	<a class="mbar__wa mn-wa-btn mn-wa--mobile-bar" href="<?php echo esc_url( mn_wa_href() ); ?>" target="_blank" rel="noopener"><?php echo mn_icon( 'whatsapp', 22 ); // phpcs:ignore ?><?php mn_e( 'whatsapp_btn_text' ); ?></a>
</div>

</div><!-- .mn-page -->
<?php wp_footer(); ?>
</body>
</html>
