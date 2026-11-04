<?php
/**
 * Fallback template for regular pages and posts (privacy policy, etc.).
 * The landing page itself is front-page.php.
 *
 * @package monte-napoleone
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main class="mn-content" id="main">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<?php if ( ! is_singular() ) : ?>
					<h2><a href="<?php the_permalink(); ?>" style="color:#000"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				<?php else : ?>
					<h1><?php the_title(); ?></h1>
					<?php the_content(); ?>
				<?php endif; ?>
			</article>
			<?php
		endwhile;
		the_posts_pagination();
	else :
		echo '<p>لا يوجد محتوى.</p>';
	endif;
	?>
</main>
<?php
get_footer();
