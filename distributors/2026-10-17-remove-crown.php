<?php
/**
 * Crown Equipment Corporation is a lift truck manufacturer. Advance Lifts'
 * state sheets list Crown's own branches, which makes it a manufacturer, not
 * an independent distributor, so Tim took it off (17 Oct 2026). Drafted
 * rather than deleted (trash is disabled for distributors), so it can be
 * restored; its row is gone from 2026-10-04-advance-lifts-states.php.
 *
 * Run: wp eval-file 2026-10-17-remove-crown.php          (dry run)
 *      wp eval-file 2026-10-17-remove-crown.php apply
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );
$found = get_posts( array( 'post_type' => EDC_Post_Types::DISTRIBUTOR, 'title' => 'Crown Equipment Corporation', 'post_status' => 'publish', 'numberposts' => -1 ) );

foreach ( $found as $post ) {
	echo "draft {$post->ID} {$post->post_title}\n";
	if ( $apply ) {
		wp_update_post( array( 'ID' => $post->ID, 'post_status' => 'draft' ) );
		update_post_meta( $post->ID, '_edc_import_source', trim( get_post_meta( $post->ID, '_edc_import_source', true ) . ' | Drafted 17 Oct 2026: a manufacturer (Crown), not a distributor.', ' |' ) );
	}
}
echo $found ? ( $apply ? "Applied.\n" : "Dry run; pass apply.\n" ) : "Nothing to do.\n";
