<?php
/**
 * Online retailers, 17 Oct 2026.
 *
 * Tim decided on 17 Oct 2026 to list online retailers: companies that sell
 * mainly online or by catalog and ship nationwide, rather than from local
 * branches. They are flagged (online_seller), labelled "Online retailer" on the
 * site, filterable, listed at their home address only, and left out of the
 * count that decides whether a state page is indexed. They may buy Featured.
 * The usual rules still apply: the brand pairing is in writing (the
 * retailer's own product pages sell that brand's lift tables) and the company
 * has a US business address. Marketplaces (Walmart, eBay, Machinio, Surplus
 * Record), used-equipment brokers and sellers outside the US (Tenaquip,
 * Linen Plus, Raptor Supplies, Ri-Go Lift) are left out.
 *
 * 1. Existing listings that are online retailers are flagged. National chains
 *    with local branches or stores (Grainger, Fastenal, MSC, Motion, Vallen,
 *    The Home Depot, Northern Tool, Acme Tools) stay as they are.
 * 2. New online retailers found by searching each brand's lift tables online,
 *    each checked on its own site for the product and its address.
 * 3. Two local distributors found on the way: Ergonomic Partners, and Motion
 *    Industries gaining the Presto and Vestil lift tables it sells.
 *
 * Run: wp eval-file 2026-10-17-online-retailers.php          (dry run)
 *      wp eval-file 2026-10-17-online-retailers.php apply
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

require __DIR__ . '/lib-import.php';

/* 1. Existing listings that sell mainly online or by catalog. */
$existing_online = array(
	'Uline', 'Zoro', 'Global Industrial', 'IndustrialSafety.com', 'DigitalBuyer.com',
	'Elite Metal Tools', 'Industrial Products', 'Platforms and Ladders', 'HOF Equipment Company',
	'Nationwide Industrial Supply', 'Material Flow & Conveyor Systems', 'Mr. Shrinkwrap', 'Hantover',
);

/* 2 and 3. Brand slug => rows: company, city, state, website host, evidence. */
$own = static function ( $page ) {
	return $page . ", the retailer's own product page";
};
$pairs = array(
	'presto-lifts'              => array(
		array( 'Mile-X Equipment', 'Coldwater', 'OH', 'mile-x.com', $own( 'mile-x.com/products/presto-xl36t-40-wide-base-lift-table' ) ),
		array( 'Motion Industries', 'Birmingham', 'AL', 'motion.com', 'motion.com, Lift Tables filtered to Presto Lifts' ),
	),
	'jet'                       => array(
		array( 'Mile-X Equipment', 'Coldwater', 'OH', 'mile-x.com', $own( 'mile-x.com/products/jet-140771-slt-330f-folding-handle-330-lb-capacity-hydraulic-table-cart' ) ),
	),
	'wesco-industrial-products' => array(
		array( 'CP Lab Safety', 'Novato', 'CA', 'calpaclab.com', $own( 'calpaclab.com/wesco-273230-2200-lb-capacity-long-deck-scissors-table/we-273230' ) ),
		array( 'HandTrucks2GO', 'Lakewood', 'NJ', 'handtrucks2go.com', $own( 'handtrucks2go.com/Wesco-1000-lb-Hydraulic-Lift-Table-with-Foot-Pump.html' ) ),
		array( 'WebstaurantStore', 'Lititz', 'PA', 'webstaurantstore.com', $own( 'webstaurantstore.com, Wesco 272970 heavy-duty scissors lift table' ) ),
	),
	'lexco'                     => array(
		array( 'HandTrucks2GO', 'Lakewood', 'NJ', 'handtrucks2go.com', 'handtrucks2go.com/Hydraulic-Lift-Tables, Lexco brand filter (34 tables)' ),
		array( 'Penn Tool Co.', 'Maplewood', 'NJ', 'penntoolco.com', $own( 'penntoolco.com/492220, Lexco foot-operated hydraulic lift table' ) ),
		array( 'Spill 911', 'Westfield', 'IN', 'spill911.com', $own( 'spill911.com/products/wesco-492129, Lexco long-deck hydraulic lift table' ) ),
	),
	'vestil'                    => array(
		array( 'HandTrucks2GO', 'Lakewood', 'NJ', 'handtrucks2go.com', 'handtrucks2go.com/Hydraulic-Lift-Tables, Vestil brand filter (8 tables)' ),
		array( 'Lifting Equipment Store USA', 'Houston', 'TX', 'liftingequipmentstore.us', $own( 'liftingequipmentstore.us/products/vestil-pneumatic-scissor-lift-table' ) ),
		array( 'Motion Industries', 'Birmingham', 'AL', 'motion.com', 'motion.com, Lift Tables filtered to Vestil' ),
	),
	'bishamon'                  => array(
		array( 'Ergonomic Partners', 'Bridgeton', 'MO', 'ergonomicpartners.com', 'ergonomicpartners.com/lift-tables-scissor-lifts, "Scissor Lift Tables by Bishamon and Southworth"' ),
	),
	'southworth-products'       => array(
		array( 'Ergonomic Partners', 'Bridgeton', 'MO', 'ergonomicpartners.com', 'ergonomicpartners.com/lift-tables-scissor-lifts, "Scissor Lift Tables by Bishamon and Southworth"' ),
	),
);

// The new rows that are online retailers (Ergonomic Partners and Motion are local).
$new_online = array( 'Mile-X Equipment', 'CP Lab Safety', 'HandTrucks2GO', 'WebstaurantStore', 'Penn Tool Co.', 'Spill 911', 'Lifting Equipment Store USA' );

foreach ( $pairs as $slug => $rows ) {
	$brand = get_page_by_path( $slug, OBJECT, EDC_Post_Types::BRAND );
	if ( ! $brand ) {
		fwrite( STDERR, "Unknown brand slug: $slug\n" );
		continue;
	}
	echo "== {$brand->post_title}\n";
	edc_import_brand_rows( $rows, $brand, 'Verified 17 Oct 2026.', $apply );
}

echo "== Online retailer flag\n";
$norm_targets = array();
foreach ( array_merge( $existing_online, $new_online ) as $name ) {
	$norm_targets[ edc_import_norm( $name ) ] = $name;
}
foreach ( get_posts( array( 'post_type' => EDC_Post_Types::DISTRIBUTOR, 'post_status' => 'publish', 'posts_per_page' => -1 ) ) as $p ) {
	$key = edc_import_norm( $p->post_title );
	if ( ! isset( $norm_targets[ $key ] ) ) {
		continue;
	}
	unset( $norm_targets[ $key ] );
	$was = edc_is_online_seller( $p->ID );
	echo $was ? '  already ' : '  flag    ', $p->post_title, "\n";
	if ( $apply && ! $was ) {
		edc_update_field( 'online_seller', 1, $p->ID );
		EDC_Sync::sync_distributor( (int) $p->ID );
	}
}
foreach ( $norm_targets as $name ) {
	echo '  not found (created on apply): ', $name, "\n";
}
echo $apply ? "Applied.\n" : "Dry run; pass apply.\n";
