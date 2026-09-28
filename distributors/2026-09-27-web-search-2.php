<?php
/**
 * Free distributor listings found by searching the web, 27 Sep 2026 (second pass).
 *
 * For the brands the manufacturer locators left short of ten, each brand and
 * its model numbers were searched, and a seller was kept only where its own
 * website has a product page for that brand (the URL is in the source note).
 * Marketplaces (Amazon, eBay, Volition), used-equipment dealers, non-US
 * sellers and manufacturers already listed as brands were left out.
 *
 * Same rules as 2026-09-26-manufacturer-locators.php: free tier, no email or
 * phone stored, existing listings gain brands and never lose them.
 *
 * Run: wp eval-file 2026-09-27-web-search-2.php          (dry run)
 *      wp eval-file 2026-09-27-web-search-2.php apply
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

$brand_codes = array(
	'S' => 'southworth-products',
	'V' => 'vestil',
	'P' => 'presto-lifts',
	'Q' => 'autoquip',
	'E' => 'ecoa',
	'L' => 'lexco',
	'U' => 'superlift',
	'J' => 'jet',
	'C' => 'econo-lift',
	'M' => 'american-lifts',
	'N' => 'lange-lift',
	'R' => 'lift-products',
	'B' => 'bishamon',
);

// Company, city, state, website host, brand codes, evidence.
$rows = array(
	array( 'Technical Tool Products', 'Plymouth', 'MN', 'technicaltoolproducts.com', 'QM', 'technicaltoolproducts.com/brands/autoquip-distributors/ (Autoquip scissor lifts and American lifts)' ),
	array( 'WPRP Wholesale Pallet Rack Products', 'Maple Grove', 'MN', 'wprpwholesalepalletrack.com', 'Q', 'wprpwholesalepalletrack.com/autoquip/' ),
	array( 'Wurth Baer Machinery', 'Vernon Hills', 'IL', 'wurthbaermachinery.com', 'Q', 'wurthbaermachinery.com AutoQuip 48S60 Series 35 product page' ),
	array( 'Industrial Handling Solutions', 'Charlotte', 'NC', 'industrialhandlingsolutions.net', 'QP', 'industrialhandlingsolutions.net/vendors/lift-tables/autoquip/ and Presto vendor page' ),
	array( 'Gladwin Machinery', 'Schaumburg', 'IL', 'gladwinmachinery.com', 'M', 'gladwinmachinery.com/index.php/products/manufacturers/american-lifts' ),
	array( 'Warner Specialty Products', 'North Haven', 'CT', 'warnerspecialty.com', 'N', 'warnerspecialty.com/partnership-spotlight-lange-lift/' ),
	array( 'Douglas Equipment', 'Miami', 'FL', 'douglasequipment.com', 'L', 'douglasequipment.com Wesco Lexco hydraulic lift tables and die handlers pages' ),
	array( 'Penn Tool Co.', 'Maplewood', 'NJ', 'penntoolco.com', 'L', 'penntoolco.com/492200/ and Lexco DH series die handler pages' ),
	array( 'F.S. Industries', 'West Greenwich', 'RI', 'fsindustries.com', 'L', 'shop.fsindustries.com DH-3005-43 hydraulic die handler (Lexco) product page' ),

	// Existing listings gaining brands.
	array( 'B & C Industrial Products', '', '', '', 'RBSEPVQ', 'bandcip.com/lift-equipment/ lists Lift Products, Bishamon, Advance, Southworth, ECOA, Presto, Vestil and Autoquip' ),
	array( 'Global Industrial', '', '', '', 'L', 'globalindustrial.com Lexco 492202 and 492129 product pages' ),
	array( 'Zoro', '', '', '', 'L', 'zoro.com Wesco 492128 Lexco long-deck lift table product page' ),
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
	$note = 'Web search 27 Sep 2026 (second pass): ' . $evidence . '.';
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
	edc_update_field( 'website_url', 'https://' . $site . '/', $post_id );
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
