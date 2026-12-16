<?php
/**
 * Comments. Closed by default on this site (Settings > Discussion); kept for standards and for any post that opens them.
 *
 * @package HST_Medical
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments" aria-label="<?php esc_attr_e( 'Comments', 'hst-medical' ); ?>">
	<?php if ( have_comments() ) : ?>
	<h2>
		<?php
		/* translators: %s: number of comments */
		printf( esc_html( _n( '%s comment', '%s comments', get_comments_number(), 'hst-medical' ) ), esc_html( number_format_i18n( get_comments_number() ) ) );
		?>
	</h2>
	<ol class="comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 40 ) ); ?></ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php if ( ! comments_open() && get_comments_number() ) : ?>
	<p class="small"><?php esc_html_e( 'Comments are closed.', 'hst-medical' ); ?></p>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
