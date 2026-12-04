<?php
/**
 * Comments of the Comments widget for themes without a comments.php (block themes): the list, its pages and the form.
 *
 * @package TBFE
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}

if ( have_comments() ) :
	?>
	<h2 class="comments-title">
		<?php
		/* translators: %s: number of comments */
		echo esc_html( sprintf( _n( '%s comment', '%s comments', get_comments_number(), 'theme-builder-for-elementor' ), number_format_i18n( get_comments_number() ) ) );
		?>
	</h2>
	<ol class="comment-list">
		<?php
		wp_list_comments(
			array(
				'style'      => 'ol',
				'short_ping' => true,
			)
		);
		?>
	</ol>
	<?php
	the_comments_navigation();
endif;

if ( ! comments_open() && get_comments_number() ) :
	?>
	<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'theme-builder-for-elementor' ); ?></p>
	<?php
endif;

comment_form();
