<?php
/**
 * Second set of corrections, found while writing descriptions for the last 38
 * Advance Lifts listings without one, 7 Oct 2026.
 *
 * Unpublished (set to draft, reversible):
 *   Door and dock companies, which the build-out excludes:
 *   - Mt. Zion Material Handling (Pittston PA): commercial and garage doors,
 *     dock equipment, awnings.
 *   - Pace Material Handling (Auburn WA): docks and doors, part of Miner since
 *     January 2023.
 *   - Pugleasa Company (Arden Hills MN): loading dock and industrial door
 *     company, Rite-Hite distributor, now part of Arbon Equipment.
 *   - WEPCO Inc. (Pittston PA): traffic doors and loading dock equipment.
 *   Not a material handling dealer:
 *   - Stan Houston Equipment Co. (Sioux Falls SD): construction and concrete
 *     equipment.
 *   Closed:
 *   - S&K Air Power Tool & Supply (Mattoon IL): state records list the site
 *     as closed; no trading presence found.
 *   Unidentifiable (no website, no trading presence found under the name,
 *   city or phone number on Advance's sheet, several of which are dated 2020):
 *   - Massey Equipment Co. (St. Louis MO), Modern Systems Inc. (Easley SC),
 *     Omnitech Sales Company (Jamison PA), Right Solutions (Florence AL),
 *     Total Warehouse Solutions (Lake Mary FL), Warehouse Rack Company
 *     (Columbus OH), Upstate Equipment Co., Inc. (Schenectady NY).
 *
 * Moved to the headquarters, as the multi-branch rule says:
 *   - McCormick Equipment: Loveland OH -> Cincinnati OH.
 *   - Pioneer Industrial Sales: Kingsport TN -> Blountville TN.
 *   - ProLift Toyota Material Handling: Lewis Center OH -> Indianapolis IN.
 *   - Valley Industrial Trucks: Akron OH -> Youngstown OH.
 *
 * Websites added where the company's own domain was confirmed.
 *
 * Run: wp eval-file 2026-10-07-fixes-2.php          (dry run)
 *      wp eval-file 2026-10-07-fixes-2.php apply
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
	'Mt. Zion Material Handling'    => 'door and dock company',
	'Pace Material Handling'        => 'dock and door company, part of Miner',
	'Pugleasa Company'              => 'loading dock and industrial door company (Arbon Equipment)',
	'WEPCO Inc.'                    => 'traffic door and loading dock company',
	'Stan Houston Equipment Co.'    => 'construction equipment dealer, not material handling',
	'S&K Air Power Tool & Supply'   => 'closed',
	'Massey Equipment Co.'          => 'unidentifiable, no trading presence found',
	'Modern Systems Inc.'           => 'unidentifiable, no trading presence found',
	'Omnitech Sales Company'        => 'unidentifiable, no trading presence found',
	'Right Solutions'               => 'unidentifiable, no trading presence found',
	'Total Warehouse Solutions'     => 'unidentifiable, no trading presence found',
	'Warehouse Rack Company'        => 'unidentifiable, no trading presence found',
	'Upstate Equipment Co., Inc.'   => 'unidentifiable, no trading presence found',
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
	'McCormick Equipment'             => array( 'Cincinnati', 'OH' ),
	'Pioneer Industrial Sales'        => array( 'Blountville', 'TN' ),
	'ProLift Toyota Material Handling' => array( 'Indianapolis', 'IN' ),
	'Valley Industrial Trucks'        => array( 'Youngstown', 'OH' ),
) as $title => $to ) {
	$post = $find( $title );
	if ( ! $post ) {
		printf( "skip    %s (not found)\n", $title );
		continue;
	}
	$from = edc_get_field( 'city', $post->ID ) . ' ' . edc_get_field( 'state', $post->ID );
	printf( "move    %s: %s -> %s %s\n", $title, $from, $to[0], $to[1] );
	if ( $apply ) {
		edc_update_field( 'city', $to[0], $post->ID );
		edc_update_field( 'state', $to[1], $post->ID );
		$log( $post->ID, 'moved from ' . $from . ' to its ' . $to[0] . ' ' . $to[1] . ' headquarters.' );
		EDC_Sync::sync_distributor( $post->ID );
	}
}

foreach ( array(
	'McCormick Equipment'             => 'mccequip.com',
	'Naumann Hobbs Material Handling' => 'naumannhobbs.com',
	'Patton Equipment'                => 'pattonequipment.com',
	'Southeast Industrial Equipment'  => 'sielift.com',
) as $title => $host ) {
	$post = $find( $title );
	if ( ! $post || '' !== (string) edc_get_field( 'website_url', $post->ID ) ) {
		continue;
	}
	printf( "website %s: %s\n", $title, $host );
	if ( $apply ) {
		edc_update_field( 'website_url', 'https://' . $host . '/', $post->ID );
		EDC_Sync::sync_distributor( $post->ID );
	}
}

echo $apply ? "APPLIED\n" : "DRY RUN\n";
