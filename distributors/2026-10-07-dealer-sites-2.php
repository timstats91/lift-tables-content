<?php
/**
 * Brand pairings in writing on the dealer's own website, second pass, 7 Oct 2026.
 *
 * Tim asked to keep adding distributors for the brands without a full dealer
 * list. Every listed dealer with a website (197) was checked for the lift
 * table brands it names on its own site: a brand logo linking to the maker, a
 * line card or "manufacturers" list, a brand collection, or products listed
 * under the brand (scratchpad brand-scan.js, each hit read in context before
 * it was kept). 50 sites did not answer.
 *
 * Not kept:
 *   - Blue Giant hits: those dealers sell Blue Giant dock equipment, and the
 *     build-out lists only Blue Giant's ergonomics (lift table) dealers.
 *   - Ex-Factory: brand names appear only in a price-checker dropdown.
 *   - Voss Equipment / Vestil: a single used item in inventory.
 *   - Nationwide Industrial Supply / Presto: "Lift Stik", not a Presto Lifts
 *     product line.
 *   - "Presto/ECOA" labels count for Presto only.
 *
 * New listings, from the dealer's own site or the maker's rep map:
 *   - Stiles Machinery, Grand Rapids MI: "Stiles represents key models of the
 *     SOUTHWORTH line" (stilesmachinery.com/brand/southworth-products/).
 *   - DACO Corporation, Kent WA: "a proud distributor of Bishamon"
 *     (dacocorp.com).
 *   - W.W. Cannon, Dallas TX: partners with Advance Lifts and Presto Lifts
 *     (wwcannon.com, lift tables and positioners page).
 *   - Nelson & Storm Tool Supply, Rockford IL: on the dealer list Vestil
 *     emailed Tim on 28 Sep 2026, held back then for the ~30 cap. Mark Pack
 *     (same list, already listed through Advance) gains Vestil.
 *   - Douglas Equipment also names Presto and Vestil, already counted above.
 *
 * Left out: Jacobi Equipment Sales (Econo Lift's Oklahoma and Texas rep):
 * no city could be confirmed.
 *
 * Run: wp eval-file 2026-10-07-dealer-sites-2.php          (dry run)
 *      wp eval-file 2026-10-07-dealer-sites-2.php apply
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
	'advance-lifts' => array(
		array( 'Dynamic Systems', 'dynamicsystemsllc.com/lift-tables' ),
		array( 'SJF Material Handling', 'sjf.com/lift_equipment.html' ),
	),
	'american-lifts' => array(
		array( 'Kent Material Handling', 'kmhmi.com/products' ),
		array( 'Dakota Storage Products', 'dakotastorageproducts.com/products/pallet-racking' ),
	),
	'autoquip' => array(
		array( 'SJF Material Handling', 'sjf.com/lift_equipment.html' ),
		array( 'Alpha Material Handling', 'alphamh.com/lift-tables-pallet-rotators-drum-equipment' ),
		array( 'Materials Handling Enterprises', 'mhe-usa.com/products/hydraulic-tilt-tables-and-ground-lift-tilters' ),
		array( 'Matrix Material Handling', 'matrixok.com/product-catalog' ),
		array( 'Metro Hydraulic Jack Co.', 'metrohydraulic.com/material-handling' ),
		array( 'Stokes Equipment Co.', 'stokesequipment.com/products' ),
		array( 'Western Storage and Handling', 'westernstorageandhandling.com' ),
	),
	'bishamon' => array(
		array( 'Dynamic Systems', 'dynamicsystemsllc.com/lift-tables' ),
		array( 'SJF Material Handling', 'sjf.com/lift_equipment.html' ),
		array( 'Matrix Material Handling', 'matrixok.com/ergonomic-lifting-equipment' ),
		array( 'Air Components, Inc.', 'air-componentsinc.com' ),
		array( 'F.E. Bennett Co.', 'febennett.com/about/vendors' ),
		array( 'Hassel Material Handling', 'hasselmaterialhandling.com' ),
		array( 'Midwest Container Systems', 'midwestcontainer.com' ),
		array( 'S&K Industrial', 'sandkindustrial.com/solutions/conveyors-lift-tables' ),
		array( 'Stewart Handling', 'stewarthandling.com' ),
		array( 'Technical Tool Products', 'technicaltoolproducts.com/applications/tables-loaders-positioners' ),
		array( 'Taylor Material Handling & Conveyor', 'taylormhc.com/ergonomic-lifting-equipment-solutions' ),
		array( 'Thomas Conveyor & Equipment Company', 'tceconveyors.com/lift-tables-pallet-handling-turntables' ),
	),
	'ecoa' => array(
		array( 'SJF Material Handling', 'sjf.com/lift_equipment.html' ),
	),
	'econo-lift' => array(
		array( 'Kent Material Handling', 'kmhmi.com/products' ),
		array( 'Alpha Material Handling', 'alphamh.com/lift-tables-pallet-rotators-drum-equipment' ),
		array( 'Air Components, Inc.', 'air-componentsinc.com' ),
		array( 'Westerfield Sales and Service', 'westerfieldsalesandservice.com/material-handling-moving-equipment' ),
	),
	'lexco' => array(
		array( 'SJF Material Handling', 'sjf.com/lift_equipment.html' ),
		array( 'Material Lift Supply', 'materialliftsupply.com/products' ),
	),
	'presto-lifts' => array(
		array( 'Dynamic Systems', 'dynamicsystemsllc.com' ),
		array( 'SJF Material Handling', 'sjf.com/lift_equipment.html' ),
		array( 'Kent Material Handling', 'kmhmi.com/products' ),
		array( 'Materials Handling Enterprises', 'mhe-usa.com/material-handling-equipment-manufacturers' ),
		array( 'Metro Hydraulic Jack Co.', 'metrohydraulic.com/material-handling' ),
		array( 'Air Components, Inc.', 'air-componentsinc.com' ),
		array( 'Hassel Material Handling', 'hasselmaterialhandling.com' ),
		array( 'Midwest Container Systems', 'midwestcontainer.com' ),
		array( 'S&K Industrial', 'sandkindustrial.com/solutions/conveyors-lift-tables' ),
		array( 'Westerfield Sales and Service', 'westerfieldsalesandservice.com/material-handling-moving-equipment' ),
		array( 'A Plus Warehouse Equipment & Supply', 'apluswhs.com' ),
		array( 'Casters of Amarillo', 'casterama.com/vendors-products-made-in-the-usa' ),
		array( 'Douglas Equipment', 'douglasequipment.com' ),
		array( 'Herbert & Associates', 'herbertsales.com' ),
		array( 'Material Flow & Conveyor Systems', 'materialflow.com/c/dock-equipment' ),
		array( 'Patton Equipment', 'pattonequipment.com/floor-to-floor-lifts' ),
		array( 'Platforms and Ladders', 'platformsandladders.com' ),
		array( 'Prestige Sales', 'goprestige.com/partners' ),
		array( 'Source 4 Industries', 'source4industries.com/pages/brands' ),
		array( 'Storage & Handling Equipment', 'storage-handling.com' ),
		array( 'Deluxe Systems Inc.', 'deluxesystems.com' ),
	),
	'southworth-products' => array(
		array( 'Dynamic Systems', 'dynamicsystemsllc.com/lift-tables' ),
		array( 'SJF Material Handling', 'sjf.com/lift_equipment.html' ),
		array( 'Kent Material Handling', 'kmhmi.com/products' ),
		array( 'Alpha Material Handling', 'alphamh.com/lift-tables-pallet-rotators-drum-equipment' ),
		array( 'Materials Handling Enterprises', 'mhe-usa.com/products/hydraulic-tilt-tables-and-ground-lift-tilters' ),
		array( 'Stokes Equipment Co.', 'stokesequipment.com/products' ),
		array( 'F.E. Bennett Co.', 'febennett.com/about/vendors' ),
		array( 'S&K Industrial', 'sandkindustrial.com/solutions/conveyors-lift-tables' ),
		array( 'Thomas Conveyor & Equipment Company', 'tceconveyors.com/lift-tables' ),
		array( 'A Plus Warehouse Equipment & Supply', 'apluswhs.com' ),
		array( 'Source 4 Industries', 'source4industries.com' ),
		array( 'Corridor Equipment Company', 'corridoreq.com/restaurant-menu' ),
		array( 'Deluxe Systems Inc.', 'deluxesystems.com' ),
		array( 'U.S. Materials Handling', 'usmaterialshandling.com' ),
		array( 'Wolter', 'wolterinc.com' ),
	),
	'vestil' => array(
		array( 'Dynamic Systems', 'dynamicsystemsllc.com' ),
		array( 'SJF Material Handling', 'sjf.com/lift_equipment.html' ),
		array( 'Kent Material Handling', 'kmhmi.com/products' ),
		array( 'Metro Hydraulic Jack Co.', 'metrohydraulic.com/material-handling' ),
		array( 'F.E. Bennett Co.', 'febennett.com/about/vendors' ),
		array( 'Hassel Material Handling', 'hasselmaterialhandling.com' ),
		array( 'Midwest Container Systems', 'midwestcontainer.com' ),
		array( 'S&K Industrial', 'sandkindustrial.com/solutions/conveyors-lift-tables' ),
		array( 'Westerfield Sales and Service', 'westerfieldsalesandservice.com/material-handling-moving-equipment' ),
		array( 'Material Lift Supply', 'materialliftsupply.com' ),
		array( 'A Plus Warehouse Equipment & Supply', 'apluswhs.com' ),
		array( 'Casters of Amarillo', 'casterama.com/vendors-products-made-in-the-usa' ),
		array( 'Douglas Equipment', 'douglasequipment.com' ),
		array( 'Herbert & Associates', 'herbertsales.com' ),
		array( 'Platforms and Ladders', 'platformsandladders.com' ),
		array( 'Source 4 Industries', 'source4industries.com' ),
		array( 'Deluxe Systems Inc.', 'deluxesystems.com' ),
		array( 'Creative Caster', 'creativecaster.com/about' ),
		array( 'A&M Industrial, Inc.', 'am-ind.com/brands' ),
		array( 'J&J Material Handling Systems', 'jnj-companies.com/products' ),
		array( 'Indoff Incorporated', 'indoff.com/divisions/material-handling' ),
		array( 'IndustrialSafety.com', 'industrialsafety.com' ),
		array( 'Madsen & Howell', 'madsen-howell.com/shop/mbrsite/Linecard' ),
		array( 'Light Tool Supply', 'lighttoolsupply.com/safety-products' ),
		array( 'Massco Industries', 'masscoind.com' ),
		array( 'Payless Equipment', 'paylessequipment.com' ),
		array( 'Spill 911', 'spill911.com' ),
		array( 'The Safety Source', 'safetysourcellc.com' ),
		array( 'T.P. Supply Company', 'tpsupplyco.com' ),
		array( 'W.D. Matthews Machinery', 'wdmatthews.com' ),
	),
	'wesco-industrial-products' => array(
		array( 'SJF Material Handling', 'sjf.com/lift_equipment.html' ),
		array( 'Material Lift Supply', 'materialliftsupply.com/products' ),
		array( 'Douglas Equipment', 'douglasequipment.com' ),
	),

);

// New companies and the Vestil list: full rows.
$extra = array(
	'southworth-products' => array( array( 'Stiles Machinery', 'Grand Rapids', 'MI', 'stilesmachinery.com', $own( 'stilesmachinery.com/brand/southworth-products' ) ) ),
	'bishamon'            => array( array( 'DACO Corporation', 'Kent', 'WA', 'dacocorp.com', $own( 'dacocorp.com' ) ) ),
	'advance-lifts'       => array( array( 'W.W. Cannon', 'Dallas', 'TX', 'wwcannon.com', $own( 'wwcannon.com, lift tables and positioners page' ) ) ),
	'presto-lifts'        => array( array( 'W.W. Cannon', 'Dallas', 'TX', 'wwcannon.com', $own( 'wwcannon.com, lift tables and positioners page' ) ) ),
	'vestil'              => array(
		array( 'Nelson & Storm Tool Supply', 'Rockford', 'IL', '', 'Vestil dealer list emailed to Tim by Vestil sales, 28 Sep 2026' ),
		array( 'Mark Pack Inc.', '', '', '', 'Vestil dealer list emailed to Tim by Vestil sales, 28 Sep 2026' ),
	),
);

$slugs = array_unique( array_merge( array_keys( $pairs ), array_keys( $extra ) ) );
sort( $slugs );

foreach ( $slugs as $slug ) {
	$brand = get_page_by_path( $slug, OBJECT, EDC_Post_Types::BRAND );
	if ( ! $brand ) {
		fwrite( STDERR, "Unknown brand slug: $slug\n" );
		continue;
	}
	$rows = $extra[ $slug ] ?? array();
	foreach ( $pairs[ $slug ] ?? array() as $p ) {
		$rows[] = array( $p[0], '', '', '', $own( $p[1] ) );
	}
	echo "== {$brand->post_title}\n";
	edc_import_brand_rows( $rows, $brand, 'Verified 7 Oct 2026.', $apply );
}
