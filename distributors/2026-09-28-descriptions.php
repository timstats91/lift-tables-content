<?php
/**
 * Company descriptions for every distributor listing, 28 Sep 2026.
 *
 * The description moved to the free tier the same day, so an unclaimed
 * listing can rank for the company's own name. Each description is drawn from
 * the company's own website or the manufacturer that listed it, and names the
 * company and its location in the first sentence, which also becomes the
 * page's meta description.
 *
 * Text lives in descriptions.json (company name => description). Only empty
 * descriptions are filled, so a listing whose owner has written their own is
 * never overwritten. Pass "force" to replace existing text as well.
 *
 * Run: wp eval-file 2026-09-28-descriptions.php          (dry run)
 *      wp eval-file 2026-09-28-descriptions.php apply
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$cli_args = (array) ( $args ?? array() );
$apply    = in_array( 'apply', $cli_args, true );
$force    = in_array( 'force', $cli_args, true );

$json = __DIR__ . '/descriptions.json';
if ( ! is_readable( $json ) ) {
	$json = dirname( __FILE__ ) . '/descriptions.json';
}
$descriptions = json_decode( (string) file_get_contents( $json ), true );
if ( ! is_array( $descriptions ) ) {
	fwrite( STDERR, "Could not read descriptions.json next to this script.\n" );
	return;
}

$filled  = 0;
$skipped = 0;
$missing = array();

foreach ( get_posts( array( 'post_type' => EDC_Post_Types::DISTRIBUTOR, 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ) ) as $post ) {
	$name = html_entity_decode( $post->post_title, ENT_QUOTES );
	$text = $descriptions[ $name ] ?? '';

	if ( '' === $text ) {
		$missing[] = $name;
		continue;
	}

	if ( '' !== trim( $post->post_content ) && ! $force ) {
		++$skipped;
		printf( "keep    %s (has its own description)\n", $name );
		continue;
	}

	++$filled;
	if ( $apply ) {
		wp_update_post(
			array(
				'ID'           => $post->ID,
				'post_content' => '<p>' . esc_html( $text ) . '</p>',
			)
		);
	}
}

printf( "%s: %d filled, %d kept\n", $apply ? 'APPLIED' : 'DRY RUN', $filled, $skipped );
if ( $missing ) {
	echo 'No description for: ' . implode( '; ', $missing ) . "\n";
}
