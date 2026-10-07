<?php
/**
 * Pairings in writing on the dealer's own website, 7 Oct 2026.
 *
 * Found while checking the other brands for locators. The brands with no
 * public dealer list (Southworth's specialist picker names only its own
 * regional managers; Autoquip's directory is staff; Presto, Bishamon and ECOA
 * publish none) can still be paired from a dealer's own site, which is the
 * second kind of evidence the build-out accepts.
 *
 *   - Buy-Rite Equipment, Reading PA: its home page shows the Autoquip,
 *     Bishamon and Wesco logos with links to each.
 *
 * Left out: Tresk (Sherbrooke, Quebec; on Bishamon's partner page, but not in
 * the US).
 *
 * Run: wp eval-file 2026-10-07-dealer-sites.php          (dry run)
 *      wp eval-file 2026-10-07-dealer-sites.php apply
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

$apply = in_array( 'apply', (array) ( $args ?? array() ), true );

require __DIR__ . '/lib-import.php';

$source = "buyrite-equip.com, the company's own site, which shows the brand's logo and links to it";

foreach ( array( 'autoquip', 'bishamon', 'wesco-industrial-products' ) as $slug ) {
	$brand = get_page_by_path( $slug, OBJECT, EDC_Post_Types::BRAND );
	if ( ! $brand ) {
		fwrite( STDERR, "Unknown brand slug: $slug\n" );
		continue;
	}
	edc_import_brand_rows(
		array( array( 'Buy-Rite Equipment', 'Reading', 'PA', 'buyrite-equip.com', $source ) ),
		$brand,
		'Verified 7 Oct 2026.',
		$apply
	);
}
