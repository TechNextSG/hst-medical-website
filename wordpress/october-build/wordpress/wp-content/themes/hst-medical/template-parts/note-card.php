<?php
/**
 * Health note card (home row, blog index).
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;
$hst_h   = ( isset( $args['level'] ) && 2 === $args['level'] ) ? 'h2' : 'h3';
$hst_cat = array_values( array_filter( get_the_category(), function ( $c ) {
	return ! in_array( $c->slug, array( 'blog', 'uncategorized' ), true ); // "Blog" is on every migrated post: not a useful label
} ) );
?>
<article <?php post_class( 'ncard' ); ?>>
  <?php if ( has_post_thumbnail() ) : ?>
  <span class="ncard-img"><?php the_post_thumbnail( 'medium_large', array( 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '(min-width: 1024px) 400px, (min-width: 640px) 50vw, 100vw' ) ); ?></span>
  <?php endif; ?>
  <p class="ncard-meta"><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time><?php echo $hst_cat ? ' <span>&middot; ' . esc_html( $hst_cat[0]->name ) . '</span>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
  <<?php echo $hst_h; // phpcs:ignore ?>><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo $hst_h; // phpcs:ignore ?>>
  <p><?php echo esc_html( get_the_excerpt() ); ?></p>
  <span class="more" aria-hidden="true"><?php esc_html_e( 'Read article', 'hst-medical' ); ?> <?php echo hst_icon( 'arrow' ); // phpcs:ignore ?></span>
</article>
