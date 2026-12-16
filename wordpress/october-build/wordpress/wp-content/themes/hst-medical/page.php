<?php
/**
 * Default page: crumbs, H1, lead (page excerpt), Classic Editor HTML.
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	?>
<main id="main"><div class="wrap">
	<?php hst_page_head(); ?>
<div class="page-body">
	<?php
	the_content();
	wp_link_pages( array( 'before' => '<nav class="page-links">' . esc_html__( 'Pages:', 'hst-medical' ), 'after' => '</nav>' ) );
	?>
</div>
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
