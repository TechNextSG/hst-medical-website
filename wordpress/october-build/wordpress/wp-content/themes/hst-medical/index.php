<?php
/**
 * Blog index + archives: health note cards.
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

get_header();
$hst_blog = (int) get_option( 'page_for_posts' );
?>
<main id="main"><div class="wrap">
<?php
if ( is_home() ) {
	hst_page_head( $hst_blog ? get_the_title( $hst_blog ) : __( 'Health notes', 'hst-medical' ), $hst_blog ? get_the_excerpt( $hst_blog ) : '' );
} else {
	/* translators: %s: search words */
	$hst_title = is_search() ? sprintf( __( 'Search results for "%s"', 'hst-medical' ), get_search_query() ) : wp_strip_all_tags( get_the_archive_title() );
	echo hst_crumbs( array( array( $hst_blog ? get_the_title( $hst_blog ) : __( 'Health notes', 'hst-medical' ), $hst_blog ? get_permalink( $hst_blog ) : home_url( '/' ) ), array( $hst_title, null ) ) ); // phpcs:ignore
	echo '<header class="page-head"><h1>' . esc_html( $hst_title ) . '</h1></header>';
}
$hst_cats = get_categories( array( 'orderby' => 'count', 'order' => 'DESC', 'hide_empty' => true, 'exclude' => array_filter( array( (int) get_option( 'default_category' ), (int) get_cat_ID( 'Blog' ) ) ) ) );
if ( $hst_cats && ( is_home() || is_category() ) ) {
	echo '<nav class="blog-cats" aria-label="' . esc_attr__( 'Topics', 'hst-medical' ) . '"><ul class="chips">';
	echo '<li><a href="' . esc_url( $hst_blog ? get_permalink( $hst_blog ) : home_url( '/' ) ) . '"' . ( is_home() ? ' aria-current="page"' : '' ) . '>' . esc_html__( 'All', 'hst-medical' ) . '</a></li>';
	foreach ( array_slice( $hst_cats, 0, 8 ) as $hst_c ) {
		echo '<li><a href="' . esc_url( get_category_link( $hst_c ) ) . '"' . ( is_category( $hst_c->term_id ) ? ' aria-current="page"' : '' ) . '>' . esc_html( $hst_c->name ) . '</a></li>';
	}
	echo '</ul></nav>';
}
if ( have_posts() ) :
	echo '<div class="ngrid">';
	while ( have_posts() ) :
		the_post();
		get_template_part( 'template-parts/note-card', null, array( 'level' => 2 ) );
	endwhile;
	echo '</div>';
	the_posts_pagination( array( 'mid_size' => 1 ) );
else :
	?>
<div class="empty"><b><?php esc_html_e( 'Nothing here yet.', 'hst-medical' ); ?></b> <?php esc_html_e( 'New articles will appear here.', 'hst-medical' ); ?></div>
	<?php
	get_search_form();
endif;
?>
</div></main>
<?php
get_footer();
