<?php
/**
 * Corrections found while writing descriptions for the 4 Oct Advance Lifts
 * listings, 7 Oct 2026.
 *
 * Unpublished (set to draft, reversible): door and dock companies, which the
 * build-out excludes, that came in on Advance's state sheets.
 *   - Allied Handling & Equipment (Franklin IN): loading dock equipment and
 *     industrial doors.
 *   - Carolina Industrial Systems (Greensboro NC): trades as Doors of Carolina.
 *   - Just-Rite Equipment (Elkridge MD): a DuraServ division, loading dock and
 *     overhead doors.
 *   - K & K Material Handling (Green Bay WI): dock and door equipment, part of
 *     Miner (itself excluded as a door company) since 2022.
 *
 * Renamed to the name the company now trades under (slug kept, so links hold):
 *   - C & B Material Handling -> Burwell Material Handling
 *   - Hoj Engineering -> HOJ Innovations
 *
 * Moved to the headquarters, as the multi-branch rule says:
 *   - Bearing Distributors Inc.: Fairforest SC -> Cleveland OH.
 *
 * Also done on 7 Oct, by hand, as duplicates (the second listing drafted, its
 * brands and source notes merged into the first, _edc_merged_into set):
 *   - Vallen keeps Vallen Distributors (Rock Island IL, from Advance).
 *   - Modern Handling Equipment keeps Modern Group (its parent, same address).
 *
 * Run: wp eval-file 2026-10-07-fixes.php          (dry run)
 *      wp eval-file 2026-10-07-fixes.php apply
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );
$note  = 'Corrected 7 Oct 2026: ';

$find = static function ( $title ) {
	$q = get_posts( array( 'post_type' => EDC_Post_Types::DISTRIBUTOR, 'post_status' => 'any', 'title' => $title, 'posts_per_page' => 2 ) );
	return $q ? $q[0] : null;
};

$log = static function ( $post_id, $text ) use ( $note ) {
	$prior = (string) get_post_meta( $post_id, '_edc_import_source', true );
	update_post_meta( $post_id, '_edc_import_source', trim( $prior . ' | ' . $note . $text, ' |' ) );
};

foreach ( array(
	'Allied Handling & Equipment' => 'loading dock and industrial door company',
	'Carolina Industrial Systems'  => 'door company (Doors of Carolina)',
	'Just-Rite Equipment'          => 'loading dock and overhead door company (DuraServ)',
	'K & K Material Handling'      => 'dock and door company, part of Miner',
) as $title => $why ) {
	$post = $find( $title );
	if ( ! $post || 'publish' !== $post->post_status ) {
		printf( "skip    %s (%s)\n", $title, $post ? $post->post_status : 'not found' );
		continue;
	}
	printf( "draft   %s: %s\n", $title, $why );
	if ( $apply ) {
		wp_update_post( array( 'ID' => $post->ID, 'post_status' => 'draft' ) );
		$log( $post->ID, 'unpublished, ' . $why . '.' );
		EDC_Sync::sync_distributor( $post->ID );
	}
}

foreach ( array(
	'C & B Material Handling' => 'Burwell Material Handling',
	'Hoj Engineering'         => 'HOJ Innovations',
) as $from => $to ) {
	$post = $find( $from );
	if ( ! $post ) {
		printf( "skip    %s (not found)\n", $from );
		continue;
	}
	printf( "rename  %s -> %s\n", $from, $to );
	if ( $apply ) {
		wp_update_post( array( 'ID' => $post->ID, 'post_title' => $to ) );
		$log( $post->ID, 'renamed from ' . $from . ', the name it now trades under.' );
		EDC_Sync::sync_distributor( $post->ID );
	}
}

$bdi = $find( 'Bearing Distributors Inc.' );
if ( $bdi ) {
	printf( "move    Bearing Distributors Inc.: %s, %s -> Cleveland, OH\n", edc_get_field( 'city', $bdi->ID ), edc_get_field( 'state', $bdi->ID ) );
	if ( $apply ) {
		edc_update_field( 'city', 'Cleveland', $bdi->ID );
		edc_update_field( 'state', 'OH', $bdi->ID );
		$log( $bdi->ID, 'moved from Fairforest SC to its Cleveland OH headquarters.' );
		EDC_Sync::sync_distributor( $bdi->ID );
	}
}

echo $apply ? "APPLIED\n" : "DRY RUN\n";
