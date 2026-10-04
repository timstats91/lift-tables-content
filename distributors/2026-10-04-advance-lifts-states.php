<?php
/**
 * Advance Lifts' full distributor list, state by state, 4 Oct 2026.
 *
 * Source: the 51 state PDFs behind advancelifts.com/find-distributor/
 * (SiteFiles/PDFs/DistributorLocator/Dist<ST>.pdf). The 26 Sep import took
 * six states (WA, NY, CA, TX, IN, IL) and stopped near the ~30-per-brand cap;
 * Tim lifted that cap for Advance on 4 Oct 2026 so the state pages fill in.
 *
 * Evidence: the manufacturer's own list. Several sheets are dated 2020, so
 * each listing's source note carries its sheet's date.
 *
 * Left out, as before:
 *   - Overhead-door, loading-dock and door-service companies: Fairborn, Miner,
 *     Kietek, D.H. Pace, Frommelt, Rabine, Casco, Klatt, Rice, Kodiak, Star
 *     Equipment, Set-Rite, Weber, W.E. Carlson, Jamas, IES, Summit, Southern
 *     Industrial Sales, Eagle Feather, Best Equipment & Welding, Potocnie, and
 *     every "Overhead Door", "Door" and "Dock" company on the sheets.
 *   - Not material handling: Bay City Scale, Frath/Nanoia Recycling, Surface
 *     Finishing Systems, BUCS compaction, Big Stuff and Zampogna (waste
 *     equipment), Willco (partitions), Division X (architectural), Callan
 *     (construction supply), Troy's Diesel, EMCO (component sourcing), K & V
 *     Services (maintenance contractor), Carl Stahl, Engineered Packaging,
 *     North American VRC (VRCs are outside the directory's scope).
 *   - Gone or unidentifiable: Homeland Manufacturing (dissolved 2024), Blue
 *     Collar LLC, BBA Services, Armand Panek, James Burmeister Sales, Kaman
 *     Industrial (renamed since the 2020 sheet), Pace Material Handling of San
 *     Antonio (no trace; the Auburn, WA company is listed).
 *   - Premier Handling Solutions: a manufacturer in the directory.
 *   - Hankin, Mesa and Schaefer: removed by Tim on 28 Sep 2026.
 *   - D.P. Brown (now Motion Industries), Bastian Material Handling (Bastian),
 *     Arbon-Milwaukee (Arbon), Wisconsin Lift Truck (Wolter), Wiese Planning &
 *     Engineering (Wiese USA), The Tool House and Rhino/Tool House (Rhino Tool
 *     House): already listed under the current name.
 *   - American Material Handling, Pontiac MI: its name normalizes to the
 *     listed American Material Handling Corp. of Raynham MA, a different
 *     company. Needs a distinct name before it can be added.
 *   - Bearing Distributors & Drives (NC) and Bearing Distributors (TN): kept
 *     to the one SC entry until it is clear whether they are one company.
 *
 * Multi-branch companies go at a confirmed headquarters (Air Power, High
 * Point NC; Arnold Machinery, Salt Lake City; Crown, New Bremen OH; Hy-Tek,
 * Columbus OH), otherwise the first branch the sheet lists.
 *
 * Free tier, no email, phone or personal name. Website only where the sheet
 * prints one. Existing listings get Advance added to what they carry.
 *
 * Run: wp eval-file 2026-10-04-advance-lifts-states.php          (dry run)
 *      wp eval-file 2026-10-04-advance-lifts-states.php apply
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

$advance = get_page_by_path( 'advance-lifts', OBJECT, EDC_Post_Types::BRAND );
if ( ! $advance ) {
	fwrite( STDERR, "Unknown brand slug: advance-lifts\n" );
	return;
}

// The date printed on each state's sheet, where it has one.
$sheet_dates = array(
	'AL' => '2/12/2020', 'AZ' => '12/18/2020', 'CO' => '1/22/2024', 'CT' => '1/22/2024',
	'DE' => '7/10/2024', 'FL' => '2/10/2021', 'GA' => '1/22/2024', 'IA' => '1/22/2024',
	'IN' => '9/16/2026', 'KY' => '1/22/2024', 'LA' => '1/22/2024', 'MA' => '8/20/2024',
	'MD' => '1/22/2024', 'ME' => '12/30/2020', 'MI' => '2/13/2020', 'MN' => '2/26/2020',
	'MS' => '1/22/2024', 'ND' => '2/12/2020', 'NE' => '1/22/2024', 'NJ' => '1/22/2024',
	'NY' => '1/22/2024', 'OH' => '5/14/2025', 'PR' => '2/12/2020', 'RI' => '12/30/2020',
	'SD' => '2/12/2020', 'TN' => '1/22/2024', 'TX' => '1/22/2024', 'UT' => '2/12/2020',
	'VA' => '1/22/2024', 'WI' => '1/22/2024', 'WV' => '2/12/2020',
);

// Company, city, state, website (host only, or ''), sheet(s), note.
$rows = array(
	// --- Already listed: add Advance ---
	array( 'Applied Industrial Technologies', 'Cleveland', 'OH', '', 'AL OH TN', 'existing listing' ),
	array( 'Bahrns Equipment', 'Effingham', 'IL', '', 'IL', 'existing listing' ),
	array( 'Industrial Tool & Material Handling', 'Mooresville', 'IN', '', 'IN', 'existing listing' ),
	array( 'Taylor Material Handling & Conveyor', 'Toledo', 'OH', '', 'OH', 'existing listing' ),
	array( 'RMH Systems', 'Bellevue', 'NE', '', 'IA MN NE', 'existing listing' ),
	array( 'Riekes Equipment', 'Omaha', 'NE', '', 'IA ND NE SD', 'existing listing' ),
	array( 'Berry Material Handling', 'Wichita', 'KS', '', 'KS', 'existing listing' ),
	array( 'Heubel Material Handling, Inc.', 'Earth City', 'MO', '', 'MO', 'existing listing; sheet lists Kansas City' ),
	array( 'Eastern Lift Truck', 'Maple Shade', 'NJ', '', 'MD NJ', 'existing listing' ),
	array( 'A Plus Warehouse Equipment & Supply', 'Beverly', 'MA', '', 'MA', 'existing listing' ),
	array( 'Bode Equipment Co.', 'Londonderry', 'NH', '', 'MA', 'existing listing; sheet lists Marlborough, MA' ),
	array( 'Rhino Tool House', 'DeKalb', 'IL', '', 'MN WI', 'existing listing; sheets list The Tool House, Maple Grove MN and Rhino/Tool House, New Berlin WI' ),
	array( 'Hassel Material Handling', 'Thiensville', 'WI', '', 'WI', 'existing listing' ),
	array( 'H&K Equipment', 'Coraopolis', 'PA', '', 'PA', 'existing listing' ),
	array( 'Cranston Material Handling', 'McKees Rocks', 'PA', '', 'PA', 'existing listing' ),
	array( 'Matrix Material Handling', 'Oklahoma City', 'OK', '', 'OK', 'existing listing' ),

	// --- Southeast ---
	array( 'Right Solutions', 'Florence', 'AL', '', 'AL', '' ),
	array( 'Conveyor Concept & Design', 'Bryant', 'AR', '', 'AR', '' ),
	array( 'Johnson Material Handling', 'Hackett', 'AR', 'jmhinc.com', 'AR', '' ),
	array( 'Handling Systems & Conveyors', 'Mabelvale', 'AR', '', 'AR', '' ),
	array( 'Midwest Automation', 'Fort Smith', 'AR', '', 'AR', '' ),
	array( 'Automated Solutions Inc.', 'Russellville', 'AR', '', 'AR', '' ),
	array( 'Curlin', 'Tampa', 'FL', '', 'FL', '' ),
	array( 'Total Warehouse Solutions', 'Lake Mary', 'FL', '', 'FL', '' ),
	array( 'Air Specialists, Inc.', 'Marietta', 'GA', '', 'GA', '' ),
	array( 'Georgia Storage Systems, Inc.', 'Lawrenceville', 'GA', '', 'GA', '' ),
	array( 'Vinson-McDonald Inc.', 'Lilburn', 'GA', 'vinsonmcdonald.com', 'GA', '' ),
	array( 'Conveyor Technologies', 'Acworth', 'GA', '', 'GA', '' ),
	array( 'Cardinal Integrated Systems', 'Louisville', 'KY', '', 'KY', '' ),
	array( 'Lesco Design & Manufacturing', 'La Grange', 'KY', '', 'KY', '' ),
	array( 'Equipment Depot', 'Erlanger', 'KY', '', 'KY', '' ),
	array( 'Industrial Belting & Transmission', 'Louisville', 'KY', 'indbelt.com', 'KY', '' ),
	array( 'Ergonomic Solutions LLC', 'Louisville', 'KY', '', 'KY', '' ),
	array( 'C & B Material Handling', 'St. Rose', 'LA', '', 'LA VA', 'also Baton Rouge, Shreveport and Alexandria, LA; Chesapeake and other VA branches' ),
	array( 'Flexion Casters & Material Handling', 'Harahan', 'LA', '', 'LA', '' ),
	array( 'Nelson Equipment Company', 'Shreveport', 'LA', 'nelsonequipment.com', 'LA', '' ),
	array( 'Cardinal Conveyor', 'Coldwater', 'MS', '', 'MS', '' ),
	array( 'Air Power Inc.', 'High Point', 'NC', 'airpower-usa.com', 'AR NC OK', 'HQ; sheets list Mabelvale AR and Tulsa OK' ),
	array( 'Thortsen Magnetics Co.', 'Charlotte', 'NC', 'thortsenmagnetics.com', 'NC', '' ),
	array( 'KME Incorporated', 'Asheville', 'NC', '', 'NC', '' ),
	array( 'Carolina Industrial Systems', 'Greensboro', 'NC', '', 'NC', '' ),
	array( 'Indesco, Inc.', 'Charlotte', 'NC', '', 'NC', '' ),
	array( 'Gamco Services', 'Gastonia', 'NC', '', 'NC', '' ),
	array( 'Advanced Equipment Company', 'Charlotte', 'NC', '', 'NC', '' ),
	array( 'Bearing Distributors Inc.', 'Fairforest', 'SC', '', 'SC', 'also Greenwood and Columbia, SC' ),
	array( 'Interstate Industrial Supply', 'Spartanburg', 'SC', '', 'SC', '' ),
	array( 'Modern Systems Inc.', 'Easley', 'SC', '', 'SC', '' ),
	array( 'Southeast Industrial Equipment', 'Duncan', 'SC', '', 'SC', '' ),
	array( 'American Conveyor Group', 'Burns', 'TN', '', 'TN', '' ),
	array( 'Pioneer Industrial Sales', 'Kingsport', 'TN', '', 'TN', '' ),
	array( 'Ergonomic Concepts', 'Brentwood', 'TN', '', 'TN', '' ),
	array( 'Air & Hydraulic Equipment', 'Chattanooga', 'TN', '', 'TN', '' ),
	array( 'Casters Plus', 'Nashville', 'TN', '', 'TN', '' ),
	array( 'Warehouse Optimizers', 'Knoxville', 'TN', '', 'TN', '' ),
	array( 'Bailey Company', 'Piney Flats', 'TN', '', 'TN', '' ),
	array( 'Abal Material Handling', 'Roanoke', 'VA', 'abalmh.com', 'VA', '' ),
	array( 'Southern Material Handling', 'Portsmouth', 'VA', 'smhinc.com', 'VA', '' ),
	array( 'Jefferds Corp.', 'St. Albans', 'WV', '', 'WV', '' ),

	// --- Mid-Atlantic and Northeast ---
	array( 'Just-Rite Equipment', 'Elkridge', 'MD', '', 'MD VA', 'also Sterling, VA' ),
	array( 'Atlantic Lift Truck', 'Baltimore', 'MD', '', 'MD', '' ),
	array( 'REM Systems, Inc.', 'Malvern', 'PA', '', 'DE PA', 'also Hockessin, DE' ),
	array( 'Omnitech Sales Company', 'Jamison', 'PA', '', 'PA', '' ),
	array( 'Modern Handling Equipment', 'Bristol', 'PA', '', 'PA', 'also York, PA' ),
	array( 'Stokes Equipment Co.', 'Horsham', 'PA', 'stokesequipment.com', 'PA', '' ),
	array( 'Transply Inc.', 'York', 'PA', '', 'PA', 'also Allentown, PA' ),
	array( 'Buy-Rite Equipment Company', 'Mount Wolf', 'PA', '', 'PA', '' ),
	array( 'WEPCO Inc.', 'Pittston', 'PA', '', 'PA', '' ),
	array( 'Mt. Zion Material Handling', 'Pittston', 'PA', '', 'PA', '' ),
	array( 'Handling Products Inc.', 'Allison Park', 'PA', '', 'PA', '' ),
	array( 'Accurate Lift Truck', 'West Berlin', 'NJ', '', 'NJ', '' ),
	array( 'Atlantic Handling Systems', 'Fair Lawn', 'NJ', '', 'NJ', '' ),
	array( 'Mullen Industrial Handling', 'East Syracuse', 'NY', '', 'NY', '' ),
	array( 'JIT Toyota Lift', 'Cheektowaga', 'NY', '', 'NY', 'also Frewsburg and West Seneca, NY' ),
	array( 'Upstate Equipment Co., Inc.', 'Schenectady', 'NY', '', 'NY', '' ),
	array( 'Materials Handling Systems', 'West Hartford', 'CT', '', 'CT', '' ),
	array( 'Yankee Supply', 'Johnston', 'RI', 'yankeesupply.com', 'RI', '' ),
	array( 'Deluxe Systems Inc.', 'Pembroke', 'MA', 'deluxesystems.com', 'MA', '' ),
	array( 'A-Prime Handling', 'Avon', 'MA', '', 'MA', '' ),
	array( 'Source Equipment', 'Leominster', 'MA', '', 'MA', '' ),
	array( 'Brodie Toyota Lift', 'Lawrence', 'MA', '', 'MA', '' ),
	array( 'Coastal Equipment Corp.', 'Portland', 'ME', 'coastalequipment.com', 'ME', '' ),
	array( 'Angleshelf of Puerto Rico Inc.', 'San Juan', 'PR', '', 'PR', '' ),

	// --- Midwest ---
	array( 'DCT Industrial Supply Company', 'Decatur', 'IL', '', 'IL', '' ),
	array( 'Vallen Distributors', 'Rock Island', 'IL', '', 'IL TN', 'also Smyrna, TN' ),
	array( 'S&K Air Power Tool & Supply', 'Mattoon', 'IL', '', 'IL', '' ),
	array( 'Grant L. Nelson Company', 'Peoria', 'IL', '', 'IL', '' ),
	array( 'Mark Pack Inc.', 'Rockford', 'IL', '', 'IL', '' ),
	array( 'Mainline Conveyor Systems', 'Mooresville', 'IN', '', 'IN', '' ),
	array( 'Lafayette Materials Management', 'Lafayette', 'IN', '', 'IN', '' ),
	array( 'Allied Handling & Equipment', 'Franklin', 'IN', '', 'IN', '' ),
	array( 'Cass Hudson Co.', 'Elkhart', 'IN', '', 'IN', '' ),
	array( 'Barron Equipment', 'Des Moines', 'IA', '', 'IA', 'also Davenport, IA' ),
	array( 'Hodge Material Handling', 'Dubuque', 'IA', '', 'IA', '' ),
	array( 'B.I. Brooks & Sons', 'Olathe', 'KS', '', 'KS', '' ),
	array( 'Conveyor Concepts', 'Coopersville', 'MI', '', 'MI', '' ),
	array( 'Beuschel Sales Inc.', 'Sparta', 'MI', 'beuschelsales.com', 'MI', 'Advance factory-certified' ),
	array( 'Applied Handling Inc.', 'Byron Center', 'MI', '', 'MI', 'also Dearborn, MI' ),
	array( 'Metzgar Conveyor', 'Comstock Park', 'MI', '', 'MI', '' ),
	array( 'Viastore', 'Grand Rapids', 'MI', '', 'MI', '' ),
	array( 'Dematic', 'Grand Rapids', 'MI', '', 'MI', '' ),
	array( 'Pugleasa Company', 'Arden Hills', 'MN', '', 'MN ND SD', 'Advance factory-certified' ),
	array( 'Cassidy-Tricker Industrial Sales', 'Burnsville', 'MN', '', 'MN', '' ),
	array( 'Massey Equipment Co.', 'St. Louis', 'MO', '', 'MO', '' ),
	array( 'Warehouse1', 'Kansas City', 'MO', 'wh1.com', 'KS MO', '' ),
	array( 'Anchor Sales & Service Co.', 'Independence', 'MO', '', 'MO', '' ),
	array( 'MSC Industrial Supply', 'Maryland Heights', 'MO', '', 'MO', '' ),
	array( 'B&H Industrial Service', 'Springfield', 'MO', '', 'MO', '' ),
	array( 'Patton Equipment', 'Omaha', 'NE', '', 'NE', '' ),
	array( 'Acme Tools', 'Grand Forks', 'ND', '', 'ND', 'listed by Advance as ACME Electric' ),
	array( 'Stan Houston Equipment Co.', 'Sioux Falls', 'SD', '', 'SD', '' ),
	array( 'Lift Pro Equipment Co.', 'Sioux Falls', 'SD', '', 'SD', '' ),
	array( 'Crown Equipment Corporation', 'New Bremen', 'OH', '', 'KS MA MO OH', 'HQ; sheets list Crown Lift Trucks branches in KS, MA, MO and OH' ),
	array( 'Hy-Tek Material Handling', 'Columbus', 'OH', '', 'KY OH', 'HQ; sheets list Middleburg Heights OH and Florence KY' ),
	array( 'McCormick Equipment', 'Loveland', 'OH', '', 'KY OH', 'also Perrysburg, Plain City and Dayton, OH; Louisville, Bowling Green and Georgetown, KY' ),
	array( 'Valley Industrial Trucks', 'Akron', 'OH', '', 'OH', 'also Youngstown, OH' ),
	array( 'ProLift Toyota Material Handling', 'Lewis Center', 'OH', '', 'OH', '' ),
	array( 'Handling Concepts, Inc.', 'Akron', 'OH', '', 'OH', '' ),
	array( 'Warehouse Rack Company', 'Columbus', 'OH', '', 'OH', '' ),
	array( 'Burns Industrial Equipment', 'Macedonia', 'OH', 'burnslift.com', 'OH', '' ),
	array( 'Conveyor & Caster', 'Cleveland', 'OH', '', 'OH', '' ),
	array( 'Tiger Material Handling', 'Clay Center', 'OH', '', 'OH', '' ),
	array( 'Century Fournier', 'Youngstown', 'OH', '', 'OH', '' ),
	array( 'Advanced Handling Solutions', 'Hubbard', 'OH', '', 'OH', '' ),
	array( 'Vargo Integrated Systems', 'Hilliard', 'OH', '', 'OH', '' ),
	array( 'Fallsway Equipment Company', 'Akron', 'OH', '', 'OH', '' ),
	array( 'Raymond Storage Concepts', 'Cincinnati', 'OH', '', 'OH', '' ),
	array( 'Timesavers Material Handling', 'Cincinnati', 'OH', '', 'OH', '' ),
	array( 'Huss Equipment Corporation', 'Bowling Green', 'OH', '', 'OH', '' ),
	array( 'Compass Systems & Sales', 'Barberton', 'OH', '', 'OH', '' ),
	array( "Bernie's Equipment Company", 'Holmen', 'WI', '', 'WI', '' ),
	array( 'K & K Material Handling', 'Green Bay', 'WI', '', 'MI WI', 'Advance factory-certified; also serves the western Upper Peninsula' ),

	// --- West ---
	array( 'Naumann Hobbs Material Handling', 'Phoenix', 'AZ', '', 'AZ', '' ),
	array( 'Toyotalift of Arizona', 'Phoenix', 'AZ', '', 'AZ', 'listed by Advance as Toyota Lift' ),
	array( 'Space Concepts Inc.', 'Gilbert', 'AZ', '', 'AZ', '' ),
	array( 'Welch Equipment', 'Denver', 'CO', '', 'CO', '' ),
	array( 'Arnold Machinery Co.', 'Salt Lake City', 'UT', '', 'CO UT', 'HQ; sheets list Denver, CO and Salt Lake City' ),
	array( 'Aid Equipment', 'Sandy', 'UT', '', 'UT', '' ),
	array( 'Hoj Engineering', 'Salt Lake City', 'UT', '', 'UT', '' ),
	array( 'Idaho Material Handling', 'Boise', 'ID', '', 'ID', '' ),
	array( 'Pace Material Handling', 'Auburn', 'WA', '', 'WA', '' ),
	array( 'Johnson Equipment Co.', 'Houston', 'TX', '', 'TX', 'also Dallas, TX' ),
);

/** "Handling Systems, Inc." and "Handling Systems Inc" are the same company. */
$norm = static function ( $name ) {
	$n = strtolower( html_entity_decode( $name ) );
	$n = str_replace( '&', ' and ', $n );
	$n = preg_replace( '/[^a-z0-9 ]+/', ' ', $n );
	$n = preg_replace( '/\b(the|inc|incorporated|co|company|corp|corporation|llc|ltd)\b/', ' ', $n );
	return trim( preg_replace( '/\s+/', ' ', $n ) );
};

$existing = array();
foreach ( get_posts( array( 'post_type' => EDC_Post_Types::DISTRIBUTOR, 'post_status' => 'any', 'posts_per_page' => -1 ) ) as $p ) {
	$existing[ $norm( $p->post_title ) ] = $p;
}

$created = 0;
$updated = 0;
$seen    = array();

foreach ( $rows as $row ) {
	list( $name, $city, $state, $site, $sheets, $note ) = $row;
	$key = $norm( $name );

	if ( isset( $seen[ $key ] ) ) {
		fwrite( STDERR, "Duplicate row: $name\n" );
		continue;
	}
	$seen[ $key ] = true;

	$dated = array();
	foreach ( explode( ' ', $sheets ) as $st ) {
		$dated[] = $st . ( isset( $sheet_dates[ $st ] ) ? ' (' . $sheet_dates[ $st ] . ')' : '' );
	}
	$source = 'Advance Lifts distributor locator, state sheets ' . implode( ', ', $dated ) . ( $note ? '; ' . $note : '' ) . '. Verified 4 Oct 2026.';

	$post  = $existing[ $key ] ?? null;
	$place = trim( $city . ', ' . $state, ', ' );

	// A removed listing stays removed: never revive a draft.
	if ( $post && 'publish' !== $post->post_status ) {
		printf( "%-7s %-42s %-24s (%s, left alone)\n", 'skip', $name, $place, $post->post_status );
		continue;
	}

	printf( "%-7s %-42s %-24s %s\n", $post ? 'update' : 'create', $name, $place, $sheets );

	if ( ! $apply ) {
		$post ? ++$updated : ++$created;
		continue;
	}

	if ( $post ) {
		$post_id = (int) $post->ID;
		$before  = array_map( 'intval', (array) edc_get_field( 'brand_ids', $post_id, array() ) );
		if ( ! in_array( (int) $advance->ID, $before, true ) ) {
			edc_update_field( 'brand_ids', array_values( array_unique( array_merge( $before, array( (int) $advance->ID ) ) ) ), $post_id );
		}
		$prior = (string) get_post_meta( $post_id, '_edc_import_source', true );
		update_post_meta( $post_id, '_edc_import_source', trim( $prior . ' | ' . $source, ' |' ) );
		++$updated;
	} else {
		$post_id = wp_insert_post(
			array(
				'post_type'   => EDC_Post_Types::DISTRIBUTOR,
				'post_title'  => $name,
				'post_name'   => sanitize_title( $name ),
				'post_status' => 'publish',
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			fwrite( STDERR, "  !! $name: " . $post_id->get_error_message() . "\n" );
			continue;
		}

		edc_update_field( 'listing_tier', 'free', $post_id );
		edc_update_field( 'city', $city, $post_id );
		edc_update_field( 'state', $state, $post_id );
		edc_update_field( 'country', 'United States', $post_id );
		edc_update_field( 'website_url', $site ? 'https://' . $site . '/' : '', $post_id );
		edc_update_field( 'brand_ids', array( (int) $advance->ID ), $post_id );
		edc_update_field( 'public_email', '', $post_id );
		edc_update_field( 'lead_email', '', $post_id );
		update_post_meta( $post_id, '_edc_import_source', $source );
		++$created;
	}

	// Brand index, rank and state page the directory reads.
	EDC_Sync::sync_distributor( $post_id );
}

echo str_repeat( '-', 60 ) . "\n";
printf( "%s: %d %s, %d %s\n", $apply ? 'APPLIED' : 'DRY RUN', $created, $apply ? 'created' : 'to create', $updated, $apply ? 'updated' : 'to update' );

if ( $apply ) {
	$q = new WP_Query(
		array(
			'post_type'      => EDC_Post_Types::DISTRIBUTOR,
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array( array( 'key' => '_edc_brand_index', 'value' => '|' . $advance->ID . '|', 'compare' => 'LIKE' ) ),
		)
	);
	printf( "Advance Lifts now has %d listings.\n", $q->found_posts );
}
