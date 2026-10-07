<?php
/**
 * Wesco Industrial Products' full dealer list, 7 Oct 2026.
 *
 * Source: wescomfg.com/find-a-dealer, a Store Locator Plus map whose search
 * endpoint returns every dealer at once (122 entries from three centers at a
 * 3,000-6,000 mile radius), plus the "nationwide catalog distributor" page
 * beside it. The 26 Sep import took the locator a region at a time and stopped
 * at the ~30-per-brand cap (31); Tim asked on 7 Oct 2026 for Wesco to be
 * expanded, so the cap is lifted for Wesco as it was for Advance Lifts.
 *
 * Evidence: the manufacturer's own list. Each new listing was checked by web
 * search for what it sells and that it still trades.
 *
 * Left out:
 *   - Not material handling dealers: Buena Tool (contractor tool store, now
 *     Hayward Lumber), Customer Minded Associates (retail store fixtures),
 *     Belnick (office furniture), Victory Packaging, Transply, Copi-Pak,
 *     Associated Bag, Basco and Freund Container (packaging), Food Service
 *     Direct and Cook's Direct (food service), Carlton Bates (electronic
 *     components), Masterman's and Northern Safety (safety and PPE supply),
 *     Northern States Supply (fasteners), Frank's Supply and F&M Mafco
 *     (construction tool rental), L E Acker (hydraulics; listed as "L. E.
 *     Aker"), Unique Truck Equipment (heavy-truck shop equipment), Empire
 *     Machinery & Supply (mechanical contractor supply), Diamond Tool (now
 *     White Cap, construction supply), Young's (institutional and janitorial
 *     supply), New Pig (spill control), USABlueBook (water utilities),
 *     KBC Tools, Travers Tool and Techni-Tool (machine-shop and electronics
 *     tooling), PRO-PAL (government procurement reseller, founded 2023).
 *   - Gone: Dick Jones Sales (closed 30 Jun 2025); Rand Materials Handling and
 *     Lab Safety Supply (absorbed into Grainger, listed below).
 *   - Not in the US: Cabot Shipping Supplies (Nova Scotia), Tenaquip.
 *
 * Name differences resolved by hand, so the existing listing gains Wesco:
 * BDI = Bearing Distributors Inc.; Conveyer & Caster-Equipment for Industry =
 * Conveyor & Caster; FS Industries = F.S. Industries; Global Industrial
 * Equipment = Global Industrial; Tool Fetch = Toolfetch. Wisconsin Lift Truck
 * (Wolter), F.E. Bennett, Material Flow and DigitalBuyer already carry Wesco.
 *
 * Several dealers appear more than once (Eastern Lift Truck x5, Dillon Supply
 * x4, Northern States Supply x2): one listing each, at the headquarters.
 * Where the locator's city or address is out of date, the listing uses the
 * current one (Herbert & Associates, Plain City OH; Source 4 Industries, North
 * Las Vegas NV).
 *
 * Free tier, no email, phone or personal name. Website where the dealer's own
 * domain is known; the locator's links to Wesco-hosted catalogs
 * (theonlinecatalog.com) and search pages are not the dealer's site and are
 * not stored. Descriptions go in descriptions.json, applied by
 * 2026-09-28-descriptions.php, which fills only empty ones.
 *
 * Run: wp eval-file 2026-10-07-wesco-locator.php          (dry run)
 *      wp eval-file 2026-10-07-wesco-locator.php apply
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

$wesco = get_page_by_path( 'wesco-industrial-products', OBJECT, EDC_Post_Types::BRAND );
if ( ! $wesco ) {
	fwrite( STDERR, "Unknown brand slug: wesco-industrial-products\n" );
	return;
}

$locator  = 'Wesco Industrial Products dealer locator, wescomfg.com/find-a-dealer';
$national = 'Wesco Industrial Products nationwide catalog distributors, wescomfg.com/find-a-dealer/nationwide-catalog-distributor';

// Company, city, state, website (host only, or ''), source.
$rows = array(
	// --- Already listed: add Wesco ---
	array( 'Bearing Distributors Inc.', '', '', '', $locator . ' (listed as BDI, Waterloo IA)' ),
	array( 'Conveyor & Caster', '', '', '', $locator . ' (listed as Conveyer & Caster-Equipment for Industry, Westlake OH)' ),
	array( 'F.S. Industries', '', '', '', $locator . ' (listed as FS Industries, Providence RI)' ),
	array( 'Acme Tools', '', '', '', $locator ),
	array( 'Yankee Supply', '', '', '', $locator ),
	array( 'Deluxe Systems Inc.', '', '', '', $locator ),
	array( 'Jefferds Corp.', '', '', '', $locator ),
	array( 'Abal Material Handling', '', '', '', $locator ),
	array( 'Handling Concepts, Inc.', '', '', '', $locator ),
	array( "Bernie's Equipment Company", '', '', '', $locator ),
	array( 'Global Industrial', '', '', '', $national ),
	array( 'Northern Tool + Equipment', '', '', '', $national ),
	array( 'MSC Industrial Supply', '', '', '', $national ),
	array( 'Nationwide Industrial Supply', '', '', '', $national ),
	array( 'Toolfetch', '', '', '', $national ),
	array( 'Motion Industries', '', '', '', $locator ),

	// --- New ---
	array( 'Alaska Warehouse Specialists', 'Anchorage', 'AK', 'alaskawarehousespecialists.com', $locator ),
	array( 'Arizona Casters', 'Phoenix', 'AZ', 'arizonacasters.com', $locator ),
	array( 'Vistamation', 'Temecula', 'CA', 'vistamation.com', $locator ),
	array( 'Western Storage and Handling', 'Colorado Springs', 'CO', 'westernstorageandhandling.com', $locator ),
	array( 'Ford & Ulrich', 'North Haven', 'CT', 'fordulrich.com', $locator ),
	array( 'Oxford Caster', 'West Hartford', 'CT', '', $locator ),
	array( 'Bruce Industrial Co.', 'New Castle', 'DE', 'bruceindustrial.com', $locator ),
	array( 'First Coast Industrial', 'Jacksonville', 'FL', '', $locator ),
	array( 'Payless Equipment', 'Tampa', 'FL', 'paylessequipment.com', $locator ),
	array( 'Perlin Casters & Equipment', 'Miami', 'FL', 'perlincasters.com', $locator ),
	array( 'Shelving and More', 'Fort Myers', 'FL', 'shelvingandmore.com', $locator ),
	array( 'Storage & Handling Equipment', 'Clearwater', 'FL', 'storage-handling.com', $locator ),
	array( 'Warehouse Products', 'Fernandina Beach', 'FL', 'warehouseproductsstore.com', $locator ),
	array( 'AIE Caster Company', 'Norcross', 'GA', 'aiecasters.com', $locator ),
	array( 'Dash Pacific', 'Kailua', 'HI', 'dashpacific.com', $locator ),
	array( 'Bonneville Industrial Supply (BISCO)', 'Boise', 'ID', 'biscoif.com', $locator ),
	array( 'Creative Caster', 'Elk Grove Village', 'IL', 'creativecaster.com', $locator ),
	array( 'Grainger', 'Lake Forest', 'IL', 'grainger.com', $national ),
	array( 'McMaster-Carr', 'Elmhurst', 'IL', 'mcmaster.com', $national ),
	array( 'Minnesota Supply Company', 'Eden Prairie', 'MN', '', $locator ),
	array( 'Fastenal', 'Winona', 'MN', 'fastenal.com', $national ),
	array( 'Forklifts of St. Louis', 'St. Louis', 'MO', 'forkliftsofstlouis.com', $locator ),
	array( 'St. Louis Caster & Equipment', 'Kirkwood', 'MO', 'stlouiscaster.com', $locator ),
	array( 'Dillon Supply Company', 'Raleigh', 'NC', 'dillonsupply.com', $locator ),
	array( 'A-1 Industrial Equipment', 'Newfield', 'NJ', '', $locator ),
	array( 'MHE, Inc.', 'Long Branch', 'NJ', 'm-h-e.com', $locator ),
	array( 'Madsen & Howell', 'Perth Amboy', 'NJ', 'madsen-howell.com', $locator ),
	array( 'Source 4 Industries', 'North Las Vegas', 'NV', 'source4industries.com', $locator ),
	array( 'Binghamton Material Handling', 'Binghamton', 'NY', 'bmhinc.com', $locator ),
	array( 'U.S. Materials Handling', 'Utica', 'NY', 'usmaterialshandling.com', $locator ),
	array( 'Herbert & Associates', 'Plain City', 'OH', 'herbertsales.com', $locator ),
	array( 'Motion Savers', 'Mason', 'OH', 'motionsavers.com', $locator ),
	array( 'Westerfield Sales and Service', 'Cleveland', 'OH', 'westerfieldsalesandservice.com', $locator ),
	array( 'Casters of Oklahoma', 'Tulsa', 'OK', '', $locator ),
	array( 'Alpha-Omega Shelving', 'Carnegie', 'PA', 'alphaomegashelving.com', $locator ),
	array( 'J&J Material Handling Systems', 'Columbia', 'PA', 'jnjmaterial.com', $locator ),
	array( 'Materials Handling Enterprises', 'Erie', 'PA', 'mhe-usa.com', $locator ),
	array( 'Modern Group', 'Bristol', 'PA', 'moderngroup.com', $locator ),
	array( 'Omnilift', 'Warminster', 'PA', 'omnilift.com', $locator ),
	array( 'Angleshelf of Puerto Rico', 'Carolina', 'PR', '', $locator ),
	array( 'Gilmore-Kramer', 'Providence', 'RI', 'gilmorekramer.com', $locator ),
	array( 'Preferred Equipment Resource', 'Johnston', 'RI', '', $locator ),
	array( 'G&H Distributing', 'Sioux Falls', 'SD', 'ghdistributing.com', $locator ),
	array( 'Garrison Toyota Material Handling', 'Nashville', 'TN', '', $locator ),
	array( 'Integrated Solutions', 'Memphis', 'TN', '', $locator ),
	array( 'Prestige Sales', 'Chattanooga', 'TN', 'goprestige.com', $locator ),
	array( 'Casters of Amarillo', 'Amarillo', 'TX', 'casterama.com', $locator ),
	array( 'Groves Industrial', 'Houston', 'TX', 'grovesindustrial.com', $locator ),
	array( 'Magnus Mobility Systems', 'Houston', 'TX', '', $locator ),
	array( 'Crown Casters & Handtrucks', 'Salt Lake City', 'UT', 'crowncasters.com', $locator ),
	array( 'Industrial Supply Company', 'Salt Lake City', 'UT', 'indsupply.com', $locator ),
	array( 'Northwest Caster & Equipment', 'Seattle', 'WA', 'nwcaster.com', $locator ),
	array( 'Uline', 'Pleasant Prairie', 'WI', 'uline.com', $national ),
	array( 'Warehouse Equipment Co.', 'Germantown', 'WI', 'warehouse-equipment.com', $locator ),
);

require __DIR__ . '/lib-import.php';

edc_import_brand_rows( $rows, $wesco, 'Verified 7 Oct 2026.', $apply );
