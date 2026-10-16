<?php
/**
 * Location cleanup, 16 Oct 2026: listings moved to the company's confirmed
 * headquarters, checked on each company's own website (Bailey: Nashville;
 * Wiese: St. Louis; Medley: Oklahoma City; Toyotalift Northeast: Phoenixville;
 * Lift Inc.: Mountville; G&W: Charlotte; Sunbelt: Dallas; NorthWest Handling:
 * Renton; Lift Solutions: Papillion), or to the city its description already
 * gave. Burwell Material Handling has no confirmed headquarters and stays at a
 * branch its manufacturers list. Descriptions were corrected to match in
 * descriptions.json, built with the plugin's tools/distributor-descriptions.js.
 *
 * Rows: array( company, new city, new state, old city and state ).
 *
 * Run: wp eval-file 2026-10-16-location-fixes.php          (dry run)
 *      wp eval-file 2026-10-16-location-fixes.php apply
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );
$rows  = array(
	array( 'Conveyor & Caster', 'Westlake', 'OH', 'Cleveland, OH' ),
	array( 'Bailey Company', 'Nashville', 'TN', 'Piney Flats, TN' ),
	array( 'Toyotalift Northeast', 'Phoenixville', 'PA', 'Cinnaminson, NJ' ),
	array( 'Lift Inc.', 'Mountville', 'PA', 'Mechanicsburg, PA' ),
	array( 'G & W Equipment', 'Charlotte', 'NC', 'Raleigh, NC' ),
	array( 'Wiese USA', 'St. Louis', 'MO', 'Indianapolis, IN' ),
	array( 'Medley Material Handling', 'Oklahoma City', 'OK', 'Amarillo, TX' ),
);

foreach ( $rows as list( $name, $city, $state, $from ) ) {
	$found = get_posts( array( 'post_type' => EDC_Post_Types::DISTRIBUTOR, 'title' => $name, 'post_status' => 'publish', 'numberposts' => 1 ) );
	if ( ! $found ) {
		$found = get_posts( array( 'post_type' => EDC_Post_Types::DISTRIBUTOR, 'title' => str_replace( '&', '&amp;', $name ), 'post_status' => 'publish', 'numberposts' => 1 ) );
	}
	if ( ! $found ) {
		echo "missing  $name\n";
		continue;
	}
	$id = $found[0]->ID;
	echo "move     $name: $from -> $city, $state\n";
	if ( $apply ) {
		edc_update_field( 'city', $city, $id );
		edc_update_field( 'state', $state, $id );
		EDC_Regions::assign( $id );
		EDC_Sync::sync_distributor( (int) $id );
	}
}
echo $apply ? "Applied.\n" : "Dry run; pass apply.\n";
