<?php
/**
 * Lift Products' full dealer list, 7 Oct 2026.
 *
 * Source: the dealer locator at liftproducts.com, whose endpoint
 * (/phpsqlsearch_genxml.php?lat=&lng=) returns the five nearest dealers to a
 * point. Swept on a one-degree grid over the lower 48 plus Alaska, Hawaii and
 * Puerto Rico (1,180 points): 955 dealer locations, 101 companies. The 26 Sep
 * import sampled it and stopped near the ~30 cap (32); Tim asked on 7 Oct 2026
 * to expand every brand that has a locator, so the cap is lifted.
 *
 * Evidence: the manufacturer's own locator. Each new company was checked by
 * web search for what it sells and that it still trades.
 *
 * Left out:
 *   - Not material handling dealers: US Tool Group, BlackHawk Industrial and
 *     A.J. Rod (cutting tools and tooling), J&R Industrial Tools, Sterling
 *     Supply (fasteners and tooling), Gastelum Industries (electrical and
 *     rigging), North American Seal & Supply (seals), John Maye Company and
 *     BEST Packaging Systems (packaging), Bemidji Welders Supply (welding),
 *     Machinery Service (sawmill machinery repair), Empire Machinery & Supply,
 *     Ammex Industrial Services, IMA Enterprises and NHL Supplies (export
 *     trading and import houses).
 *   - Unidentifiable: Pro-Fac (Huntington Beach), Ekstrom Enterprises.
 *   - Not in the US: TENAQUIP.
 *   - Merged: Kaman Industrial is now Motion, already listed with Lift
 *     Products. Raymond Handling Concepts is now Raymond West Intralogistics
 *     Solutions, listed under that name. National Lift of Arkansas and
 *     National Lift (Memphis) are National Lift Truck's branches.
 *   - Removed by Tim: Mesa Equipment (draft).
 *
 * Multi-branch companies go at their headquarters (Vallen, Belmont NC; Alta
 * Equipment, Livonia MI; Gregory Poole, Raleigh NC; Shoppa's, Fort Worth TX;
 * National Lift Truck, Franklin Park IL; Minnesota Industries, Chisholm MN),
 * otherwise the location the locator lists.
 *
 * Morton Company's own site names Southworth lifts, so it is also added to
 * Southworth at the end (evidence: the dealer's own site).
 *
 * Free tier, no email, phone or personal name. Website where the company's
 * own domain is known. Descriptions go in descriptions.json.
 *
 * Run: wp eval-file 2026-10-07-lift-products-locator.php          (dry run)
 *      wp eval-file 2026-10-07-lift-products-locator.php apply
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

$lift_products = get_page_by_path( 'lift-products', OBJECT, EDC_Post_Types::BRAND );
$southworth    = get_page_by_path( 'southworth-products', OBJECT, EDC_Post_Types::BRAND );
if ( ! $lift_products || ! $southworth ) {
	fwrite( STDERR, "Unknown brand slug\n" );
	return;
}

$locator = 'Lift Products dealer locator, liftproducts.com';

// Company, city, state, website (host only, or ''), source.
$rows = array(
	// --- Already listed: add Lift Products ---
	array( 'Fastenal', '', '', '', $locator ),
	array( 'MSC Industrial Supply', '', '', '', $locator ),
	array( 'Wiese USA', '', '', '', $locator . ' (listed as Wiese, Inc)' ),
	array( 'Regional Material Handling', '', '', '', $locator ),
	array( 'Johnson Equipment Co.', '', '', '', $locator ),
	array( 'Nelson Equipment Company', '', '', '', $locator ),
	array( 'Cisco-Eagle', '', '', '', $locator ),
	array( 'Arnold Machinery Co.', '', '', '', $locator ),
	array( 'Berry Material Handling', '', '', '', $locator ),
	array( 'J.C. Edwards & Son', '', '', '', $locator ),
	array( 'Burns Industrial Equipment', '', '', '', $locator ),
	array( 'Ford & Ulrich', '', '', '', $locator ),
	array( 'Lift Pro Equipment Co.', '', '', '', $locator ),
	array( "Bernie's Equipment Company", '', '', '', $locator ),
	array( 'Minnesota Supply Company', '', '', '', $locator ),

	// --- New ---
	array( 'Anson & Associates', 'Marana', 'AZ', '', $locator ),
	array( 'California Caster & Hand Truck', 'Oakland', 'CA', 'californiacaster.com', $locator ),
	array( 'PCG Equipment', 'Sacramento', 'CA', 'pcgequipment.com', $locator ),
	array( 'Raymond West Intralogistics Solutions', 'Cypress', 'CA', 'raymondwest.com', $locator . ' (listed as Raymond Handling Concepts)' ),
	array( 'Factory Supply', 'St. Petersburg', 'FL', 'factorysupply.com', $locator ),
	array( 'Black & Company', 'Effingham', 'IL', 'blackandco.com', $locator ),
	array( 'National Lift Truck', 'Franklin Park', 'IL', 'nlt.com', $locator . ' (listed as National Lift of Arkansas and National Lift, LLC)' ),
	array( 'Voss Equipment', 'Harvey', 'IL', 'vossequipment.com', $locator ),
	array( 'Abel Womack', 'Lawrence', 'MA', 'abelwomack.com', $locator ),
	array( 'Morton Company', 'Westwood', 'MA', 'mortonlifts.com', $locator ),
	array( 'W.D. Matthews Machinery', 'Auburn', 'ME', 'wdmatthews.com', $locator ),
	array( 'Alta Equipment Company', 'Livonia', 'MI', 'altaequipment.com', $locator ),
	array( 'E&R Industrial Sales', 'Sterling Heights', 'MI', '', $locator ),
	array( 'Jarvis Handling Equipment', 'Grand Rapids', 'MI', 'jarvishandling.com', $locator ),
	array( 'Northern Industrial Supply', 'Alpena', 'MI', '', $locator ),
	array( 'Midwest Container Systems', 'Rogers', 'MN', 'midwestcontainer.com', $locator ),
	array( 'Minnesota Industries', 'Chisholm', 'MN', 'minnesotaindustries.com', $locator ),
	array( 'SJF Material Handling', 'Winsted', 'MN', 'sjf.com', $locator ),
	array( 'Gregory Poole Lift Systems', 'Raleigh', 'NC', 'gregorypoolelift.com', $locator ),
	array( 'Vallen', 'Belmont', 'NC', 'vallen.com', $locator ),
	array( 'Choice Industrial Solutions', 'Keene', 'NH', 'choiceindustrial.com', $locator ),
	array( 'American Producers Supply', 'Portsmouth', 'OH', 'americanproducers.com', $locator ),
	array( 'Handling Dynamics', 'Bay Village', 'OH', '', $locator ),
	array( 'Action Lift', 'Pittston', 'PA', 'actionliftinc.com', $locator ),
	array( 'PennWest Industrial Trucks', 'Mount Pleasant', 'PA', '', $locator ),
	array( 'Ted Thorsen Material Handling', 'Plains', 'PA', 'tedthorsen.com', $locator ),
	array( 'HCI Supply', 'Jackson', 'TN', '', $locator ),
	array( 'Lift Truck Sales & Service', 'Knoxville', 'TN', 'lifttruckinc.com', $locator ),
	array( 'Corridor Equipment Company', 'San Antonio', 'TX', 'corridoreq.com', $locator ),
	array( 'JRG Industries', 'Spring', 'TX', 'jrgindustries.com', $locator ),
	array( 'Product Handling Design', 'Carrollton', 'TX', 'producthandling.com', $locator ),
	array( 'Round Rock Industrial Equipment', 'Round Rock', 'TX', 'rrindustrial.com', $locator ),
	array( "Shoppa's Material Handling", 'Fort Worth', 'TX', 'shoppasmaterialhandling.com', $locator ),
	array( 'West Texas Warehouse Equipment & Supply', 'Laredo', 'TX', 'westtexaswarehouse.com', $locator ),
	array( 'R.H. Brown Co.', 'Seattle', 'WA', 'rhbrown.com', $locator ),
	array( 'Conger Toyotalift', 'Neenah', 'WI', 'conger.com', $locator ),
);

require __DIR__ . '/lib-import.php';

edc_import_brand_rows( $rows, $lift_products, 'Verified 7 Oct 2026.', $apply );

edc_import_brand_rows(
	array( array( 'Morton Company', 'Westwood', 'MA', 'mortonlifts.com', "mortonlifts.com, the company's own site, which names Southworth lifts" ) ),
	$southworth,
	'Verified 7 Oct 2026.',
	$apply
);
