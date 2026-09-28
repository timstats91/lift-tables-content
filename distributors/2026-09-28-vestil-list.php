<?php
/**
 * Vestil distributors from the list Vestil emailed to LiftTables.us, 28 Sep 2026.
 *
 * Matt Hollstein (Vestil sales) replied to our Find a Distributor request
 * with 33 Illinois and Indiana distributors. The manufacturer naming them is
 * the evidence. Kept: material handling dealers, rep firms and industrial
 * supply houses. Held back to stay near the ~30 cap: Mark Pack, Nelson &
 * Storm, On-Site Supply, More Industrial Supply, E&H Industrial Services.
 * Left out: Traffic Safety Warehouse (traffic safety), Cardinal Parts and
 * Equipment (shot blast), Richmond Hydraulic Service and Bomar Pneumatics
 * (fluid power). HOF Equipment and B & C Industrial already carry Vestil.
 * Fort Wayne Material Handling and Materials Handling Equipment (Elkhart)
 * share a phone number: one listing, MHE at its Fort Wayne HQ.
 *
 * Same rules as the other imports: free tier, no email or phone stored,
 * existing listings gain brands and never lose them.
 *
 * Run: wp eval-file 2026-09-28-vestil-list.php          (dry run)
 *      wp eval-file 2026-09-28-vestil-list.php apply
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

$brand_codes = array(
	'V' => 'vestil',
);

// Company, city, state, website host ('' when none worth linking), brand codes, evidence.
$rows = array(
	array( 'Container Systems Inc.', 'Westmont', 'IL', 'containersystems.com', 'V', 'Vestil list (Illinois)' ),
	array( 'Material Systems Inc.', 'Lake Forest', 'IL', 'materialsystems.com', 'V', 'Vestil list (Illinois)' ),
	array( 'Bahrns Equipment', 'Effingham', 'IL', 'bahrns.com', 'V', 'Vestil list (Illinois)' ),
	array( 'J.C. Edwards & Son', 'Peoria', 'IL', 'jcedwardsandson.com', 'V', 'Vestil list (Illinois)' ),
	array( 'Midway Industrial Equipment', 'Sugar Grove', 'IL', 'midwaylift.com', 'V', 'Vestil list (Illinois)' ),
	array( 'Thornel Associates', 'Lisle', 'IL', 'thornel.com', 'V', 'Vestil list (Illinois)' ),
	array( 'A-Z Factory Supply', 'Schiller Park', 'IL', 'azsupply.com', 'V', 'Vestil list (Illinois)' ),
	array( 'Northern Handling Solutions', 'Angola', 'IN', '', 'V', 'Vestil list (Indiana)' ),
	array( 'Materials Handling Equipment (MHE)', 'Fort Wayne', 'IN', 'mhe-lift.com', 'V', 'Vestil list (Indiana; listed as Fort Wayne Material Handling and as MHE Elkhart)' ),
	array( 'Lammco', 'Lafayette', 'IN', 'lammco.net', 'V', 'Vestil list (Indiana)' ),
	array( 'Alcorn Industrial', 'Indianapolis', 'IN', 'alcornindustrial.com', 'V', 'Vestil list (Indiana)' ),
	array( 'MH Equipment', 'Indianapolis', 'IN', 'mhequipment.com', 'V', 'Vestil list (Indiana, Indianapolis branch)' ),
	array( 'Tynan Equipment Company', 'Indianapolis', 'IN', 'tynaneq.com', 'V', 'Vestil list (Indiana)' ),
	array( 'Industrial Tool & Material Handling', 'Mooresville', 'IN', '', 'V', 'Vestil list (Indiana)' ),

	// Existing listings gaining Vestil.
	array( "Cherry's Industrial Equipment", '', '', '', 'V', 'Vestil list (Illinois)' ),
	array( 'Fitzgerald Equipment', '', '', '', 'V', 'Vestil list (Illinois)' ),
	array( 'Rockford Industrial Equipment', '', '', '', 'V', 'Vestil list (Illinois)' ),
	array( 'Meyer Material Handling', '', '', '', 'V', 'Vestil list (Indiana)' ),
	array( 'Stac Material Handling', '', '', '', 'V', 'Vestil list (Indiana)' ),
);

$norm = static function ( $name ) {
	$n = strtolower( html_entity_decode( $name ) );
	$n = str_replace( '&', ' and ', $n );
	$n = preg_replace( '/[^a-z0-9 ]+/', ' ', $n );
	$n = preg_replace( '/\b(the|inc|incorporated|co|company|corp|corporation|llc|ltd)\b/', ' ', $n );
	return trim( preg_replace( '/\s+/', ' ', $n ) );
};

$brand_ids = array();
foreach ( $brand_codes as $code => $slug ) {
	$post = get_page_by_path( $slug, OBJECT, EDC_Post_Types::BRAND );
	if ( ! $post ) {
		fwrite( STDERR, "Unknown brand slug: $slug\n" );
		return;
	}
	$brand_ids[ $code ] = (int) $post->ID;
}

$existing = array();
foreach ( get_posts( array( 'post_type' => EDC_Post_Types::DISTRIBUTOR, 'post_status' => 'publish', 'posts_per_page' => -1 ) ) as $p ) {
	$existing[ $norm( $p->post_title ) ] = $p;
}

$add_brands = static function ( $post_id, $ids, $note ) {
	$before = array_map( 'intval', (array) edc_get_field( 'brand_ids', $post_id, array() ) );
	edc_update_field( 'brand_ids', array_values( array_unique( array_merge( $before, $ids ) ) ), $post_id );
	update_post_meta( $post_id, '_edc_import_source', trim( get_post_meta( $post_id, '_edc_import_source', true ) . ' | ' . $note, ' |' ) );
};

$created = 0;
$updated = 0;

foreach ( $rows as list( $name, $city, $state, $site, $codes, $evidence ) ) {
	$ids  = array_map( static function ( $c ) use ( $brand_ids ) { return $brand_ids[ $c ]; }, str_split( $codes ) );
	$note = 'Vestil distributor list emailed to LiftTables.us, 28 Sep 2026: ' . $evidence . '.';
	$post = $existing[ $norm( $name ) ] ?? null;

	printf( "%-7s %-38s %-22s %s\n", $post ? 'update' : 'create', $name, trim( "$city, $state", ', ' ), $codes );

	if ( ! $apply ) {
		continue;
	}

	if ( $post ) {
		$add_brands( (int) $post->ID, $ids, $note );
		EDC_Sync::sync_distributor( (int) $post->ID );
		++$updated;
		continue;
	}

	if ( ! $city ) {
		fwrite( STDERR, "  !! $name expected to exist but was not found\n" );
		continue;
	}

	$post_id = wp_insert_post( array( 'post_type' => EDC_Post_Types::DISTRIBUTOR, 'post_title' => $name, 'post_name' => sanitize_title( $name ), 'post_status' => 'publish' ), true );
	if ( is_wp_error( $post_id ) ) {
		fwrite( STDERR, "  !! $name: " . $post_id->get_error_message() . "\n" );
		continue;
	}
	edc_update_field( 'listing_tier', 'free', $post_id );
	edc_update_field( 'city', $city, $post_id );
	edc_update_field( 'state', $state, $post_id );
	edc_update_field( 'country', 'United States', $post_id );
	edc_update_field( 'website_url', $site ? 'https://' . $site . '/' : '', $post_id );
	edc_update_field( 'brand_ids', $ids, $post_id );
	edc_update_field( 'public_email', '', $post_id );
	edc_update_field( 'lead_email', '', $post_id );
	update_post_meta( $post_id, '_edc_import_source', $note );
	EDC_Sync::sync_distributor( $post_id );
	++$created;
}

printf( "%s: %d created, %d updated\n", $apply ? 'APPLIED' : 'DRY RUN', $created, $updated );

if ( $apply ) {
	echo "\nDistributors per brand:\n";
	foreach ( get_posts( array( 'post_type' => EDC_Post_Types::BRAND, 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ) ) as $b ) {
		$q = new WP_Query( array( 'post_type' => EDC_Post_Types::DISTRIBUTOR, 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_query' => array( array( 'key' => '_edc_brand_index', 'value' => '|' . $b->ID . '|', 'compare' => 'LIKE' ) ) ) );
		printf( "  %-30s %3d\n", $b->post_title, $q->found_posts );
	}
}
