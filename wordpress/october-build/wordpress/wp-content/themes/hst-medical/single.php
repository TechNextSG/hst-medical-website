<?php
/**
 * Health note (article).
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	$hst_blog = (int) get_option( 'page_for_posts' );
	?>
<main id="main"><div class="wrap">
	<?php echo hst_auto_crumbs(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
<article <?php post_class( 'article' ); ?>>
  <header class="article-head">
    <h1><?php the_title(); ?></h1>
    <p class="meta">
	<?php
	/* translators: 1: publication date, 2: site name */
	printf( esc_html__( 'Published %1$s by %2$s', 'hst-medical' ), '<time datetime="' . esc_attr( get_the_date( 'Y-m-d' ) ) . '">' . esc_html( get_the_date() ) . '</time>', esc_html( get_bloginfo( 'name' ) ) );
	?>
    </p>
  </header>
  <?php if ( has_post_thumbnail() && ! hst_content_has_thumbnail() ) : ?>
  <figure class="article-hero"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'sizes' => '(min-width: 800px) 760px, 100vw' ) ); ?></figure>
  <?php endif; ?>
  <div class="article-body">
	<?php
	the_content();
	wp_link_pages( array( 'before' => '<nav class="page-links">' . esc_html__( 'Pages:', 'hst-medical' ), 'after' => '</nav>' ) );
	?>
  </div>
  <footer class="article-foot"><a class="btn btn-outline" href="<?php echo esc_url( $hst_blog ? get_permalink( $hst_blog ) : home_url( '/' ) ); ?>"><?php esc_html_e( 'All health notes', 'hst-medical' ); ?></a><a class="btn btn-primary" href="<?php echo esc_url( hst_link_store() ); ?>"><?php esc_html_e( 'Shop all products', 'hst-medical' ); ?></a></footer>
</article>
	<?php
	get_sidebar();
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
	?>
</div></main>
	<?php
endwhile;
get_footer();
