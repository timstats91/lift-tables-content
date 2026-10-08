<?php
/**
 * Brand pairings in writing on the dealer's own website, third pass, 7 Oct 2026.
 *
 * The 50 listed dealers whose sites did not answer the second pass
 * (2026-10-07-dealer-sites-2.php) were retried:
 *   - 14 slow or certificate-error sites with a longer timeout and, for reading
 *     public pages only, no certificate check.
 *   - The sites that refused scripted requests (403) were opened in an
 *     ordinary browser and the same brand check was run on the page.
 * Each hit was read in context before it was kept.
 *
 * Not reachable or skipped:
 *   - Bot challenge or waiting room, not bypassed: Alcorn Industrial, Bahrns
 *     Equipment, Naumann Hobbs.
 *   - National e-retailers (Fastenal, Northern Tool, Motion, Zoro, Tractor
 *     Supply, DigitalBuyer): Zoro's bot protection blocked the first search,
 *     so these were left alone.
 *   - Site down or failing its certificate: Alaska Warehouse Specialists, Dash
 *     Pacific, Johnson Material Handling, Motion Savers, Perlin Casters,
 *     Vistamation, Round Rock Industrial, Minnesota Industries, Ted Thorsen.
 *   - No brand named: Axiom, BISCO, McCormick, Midway, Rocket, Toyotalift
 *     Northeast, Warehouse Equipment Co., Yankee Supply, and others.
 *
 * Not kept: brand names seen only in an image file name (Gilmore-Kramer /
 * Southworth, Warner Specialty / Autoquip) or a meta keyword list (Warehouse
 * Products / Vestil); Southern Tool / Southworth did not hold up on recheck.
 *
 * Run: wp eval-file 2026-10-07-dealer-sites-3.php          (dry run)
 *      wp eval-file 2026-10-07-dealer-sites-3.php apply
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

require __DIR__ . '/lib-import.php';

$own = static function ( $where ) {
	return $where . ", the company's own site, which names the brand";
};

// Brand slug => rows of ( listed company, page where the brand is named ).
$pairs = array(
	'advance-lifts'             => array(
		array( 'Alpha-Omega Shelving', 'alphaomegashelving.com/vrc-lifts' ),
		array( 'B & C Industrial Products', 'bandcip.com, brands menu' ),
		array( "Cherry's Industrial Equipment", 'cherrysind.com/products' ),
	),
	'autoquip'                  => array(
		array( 'Air Power Inc.', 'airpower-usa.com/brands' ),
		array( 'Industrial Belting & Transmission', 'indbelt.com/brands.html' ),
	),
	'bishamon'                  => array(
		array( 'B & C Industrial Products', 'bandcip.com, brands menu' ),
		array( 'H&K Equipment', 'hkequipment.com' ),
		array( 'Materials Handling Equipment (MHE)', 'mhe-lift.com/benches-tables-carts' ),
		array( 'Mr. Shrinkwrap', 'mrshrinkwrap.com, brand logos' ),
	),
	'presto-lifts'              => array(
		array( 'Air Power Inc.', 'airpower-usa.com/brands' ),
		array( 'B & C Industrial Products', 'bandcip.com, brands menu' ),
		array( "Cherry's Industrial Equipment", 'cherrysind.com/lift-tables' ),
	),
	'southworth-products'       => array(
		array( 'Air Power Inc.', 'airpower-usa.com/brands' ),
		array( 'B & C Industrial Products', 'bandcip.com, brands menu' ),
		array( "Cherry's Industrial Equipment", 'cherrysind.com/lift-tables' ),
	),
	'vestil'                    => array(
		array( 'B & C Industrial Products', 'bandcip.com, brand logos' ),
		array( 'Black & Company', 'blackandco.com/category/general-industrial-products' ),
		array( 'Choice Industrial Solutions', 'choiceindustrial.com/assembly-manufacturing, brand logos' ),
		array( 'F.S. Industries', 'fsindustries.com, product lines' ),
		array( 'Gilmore-Kramer', 'gilmorekramer.com, product lines' ),
		array( 'Industrial Products', 'industrialproducts.com' ),
		array( 'Materials Handling Equipment (MHE)', 'mhe-lift.com/dock-equipment' ),
		array( 'Warehouse1', 'wh1.com/shop/lift-equipment' ),
	),
	'wesco-industrial-products' => array(
		array( 'Black & Company', 'blackandco.com/brands' ),
		array( 'Hantover', 'hantover.com, brand page' ),
	),
);

foreach ( $pairs as $slug => $list ) {
	$brand = get_page_by_path( $slug, OBJECT, EDC_Post_Types::BRAND );
	if ( ! $brand ) {
		fwrite( STDERR, "Unknown brand slug: $slug\n" );
		continue;
	}
	$rows = array();
	foreach ( $list as $p ) {
		$rows[] = array( $p[0], '', '', '', $own( $p[1] ) );
	}
	echo "== {$brand->post_title}\n";
	edc_import_brand_rows( $rows, $brand, 'Verified 7 Oct 2026.', $apply );
}
