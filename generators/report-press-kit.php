<?php
/**
 * Build the press kit for "The pallet jack gap" report.
 *
 * Editors need files, not a web page: an image they can drop into a story and
 * the numbers behind it. For each of the report's three charts this writes
 * two images, each a self-contained card with a headline, the chart and the
 * source line, so the credit travels with the image wherever it is reused:
 *
 *   <chart>-web.png    2400 x 1500, for websites and newsletters
 *   <chart>-print.jpg  2100 x 2100 at 300 dpi (7 x 7 in), for print
 *
 * plus the counts as CSV, a README with the citation and method, and all of
 * it in one zip.
 *
 * The charts are the site's own drawings (themes/equipment-directory/assets/
 * figures), rendered through headless Chrome with the theme's stylesheet, so
 * the files match what readers see on the page. Animation is switched off:
 * a still has to show the finished chart.
 *
 * Usage: php generators/report-press-kit.php
 * Output: press/pallet-jack-gap/
 *
 * Needs the gd and zip extensions. Environment: CHROME, as for guide-pngs.php.
 */

require __DIR__ . '/lib/render-png.php';

$root   = dirname( __DIR__ );
$out    = $root . '/press/pallet-jack-gap';
$theme  = dirname( $root, 2 ) . '/themes/equipment-directory';
$data   = json_decode( (string) file_get_contents( $out . '/report-data.json' ), true );
$chrome = edc_find_chrome();

if ( ! $data || ! is_dir( $theme ) ) {
	fwrite( STDERR, "Missing report-data.json or the theme at {$theme}.\n" );
	exit( 2 );
}

$url    = 'lifttables.us/lift-table-pallet-jack-gap';
// The link on a line of its own, so it never breaks across two.
$source = 'Source: LiftTables.us analysis of published specifications, Oct. 3, 2026<br>' . $url;

$charts = array(
	'lowered-heights'    => array(
		'title' => 'Only 6.7% of lift tables lower far enough for a hand pallet jack',
		'dek'   => 'Share of 4,498 lift table models by lowered height. Highlighted: the heights a hand pallet jack can load, 4 inches or less.',
	),
	'loadable-capacity'  => array(
		'title' => 'The heavier the lift table, the less likely a pallet jack can load it',
		'dek'   => 'Share of models in each capacity band that lower to 4 inches or less. The number under each band is how many models it holds.',
	),
	'floor-level-brands' => array(
		'title' => '14 manufacturers build floor-level or low-profile lift tables',
		'dek'   => 'Floor-level and low-profile lift table product lines, by manufacturer.',
	),
);

// CSS px; Chrome renders at 2x, so the files are twice these.
$formats = array(
	'web'   => array( 1200, 750, 'png' ),
	'print' => array( 1050, 1050, 'jpg' ),
);

$file_url = static function ( $path ) {
	return 'file:///' . str_replace( '\\', '/', ltrim( (string) realpath( $path ), '/' ) );
};

$logo    = base64_encode( (string) file_get_contents( $root . '/brand/logo.svg' ) );
$tmp     = sys_get_temp_dir() . '/edc-press-kit';
$written = array();

if ( ! is_dir( $tmp ) ) {
	mkdir( $tmp, 0777, true );
}

foreach ( $charts as $key => $chart ) {
	$svg = (string) file_get_contents( $theme . '/assets/figures/' . $key . '.svg' );

	foreach ( $formats as $format => list( $width, $height, $ext ) ) {
		$square = $width === $height;
		$html   = '<!doctype html><html><head><meta charset="utf-8">'
			. '<link rel="stylesheet" href="' . $file_url( $theme . '/assets/css/fonts.css' ) . '">'
			. '<link rel="stylesheet" href="' . $file_url( $theme . '/style.css' ) . '">'
			. '<style>'
			. '*,*::before,*::after{animation:none!important;transition:none!important}'
			. 'html,body{margin:0;width:' . $width . 'px;height:' . $height . 'px;overflow:hidden;background:#fff}'
			. '.press{box-sizing:border-box;display:flex;flex-direction:column;width:100%;height:100%;padding:' . ( $square ? '64px 64px 52px' : '52px 64px 40px' ) . ';border-top:8px solid var(--edt-accent)}'
			. '.eyebrow{margin:0 0 14px;font-family:var(--edt-mono);font-size:15px;letter-spacing:.1em;text-transform:uppercase;color:var(--edt-muted)}'
			. 'h1{margin:0 0 12px;font-family:var(--edt-font);font-size:' . ( $square ? 44 : 38 ) . 'px;line-height:1.12;font-weight:750;font-stretch:108%;color:var(--edt-ink);text-wrap:balance}'
			. '.dek{margin:0 0 20px;max-width:62ch;font-size:' . ( $square ? 21 : 19 ) . 'px;line-height:1.4;color:var(--edt-steel)}'
			. '.chart{flex:1;min-height:0;display:flex;align-items:center;justify-content:center}'
			. '.chart svg{display:block;width:100%;height:100%;max-height:100%}'
			. '.foot{display:flex;align-items:flex-end;justify-content:space-between;gap:32px;margin-top:20px;padding-top:16px;border-top:1px solid var(--edt-line)}'
			. '.source{margin:0;font-family:var(--edt-mono);font-size:14px;line-height:1.45;color:var(--edt-muted)}'
			. '.foot img{display:block;height:34px;width:auto;flex-shrink:0}'
			. '</style></head><body><div class="press">'
			. '<p class="eyebrow">LiftTables.us report &middot; The pallet jack gap &middot; October 2026</p>'
			. '<h1>' . htmlspecialchars( $chart['title'] ) . '</h1>'
			. '<p class="dek">' . htmlspecialchars( $chart['dek'] ) . '</p>'
			. '<div class="chart">' . $svg . '</div>'
			. '<div class="foot"><p class="source">' . $source . '</p><img src="data:image/svg+xml;base64,' . $logo . '" alt=""></div>'
			. '</div></body></html>';

		$page = $tmp . '/' . $key . '-' . $format . '.html';
		$png  = $tmp . '/' . $key . '-' . $format . '.png';
		file_put_contents( $page, $html );
		@unlink( $png ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged

		$command = sprintf(
			'%s --headless=new --disable-gpu --hide-scrollbars --force-device-scale-factor=2 --virtual-time-budget=3000 --allow-file-access-from-files --window-size=%d,%d --screenshot=%s %s 2>&1',
			escapeshellarg( $chrome ),
			$width,
			$height,
			escapeshellarg( $png ),
			escapeshellarg( $file_url( $page ) )
		);
		exec( $command, $output, $status );

		if ( ! is_file( $png ) ) {
			fwrite( STDERR, "Failed to render {$key} ({$format}): " . implode( "\n", $output ) . "\n" );
			continue;
		}

		$target = $out . '/' . $key . '-' . $format . '.' . $ext;

		if ( 'jpg' === $ext ) {
			$image = imagecreatefrompng( $png );
			imageresolution( $image, 300, 300 );
			imagejpeg( $image, $target, 92 );
			imagedestroy( $image );
		} else {
			copy( $png, $target );
		}

		unlink( $png );
		unlink( $page );
		$written[] = basename( $target );
	}
}

/* ------------------------------------------------------------------ */
/* The numbers                                                         */
/* ------------------------------------------------------------------ */

$csv = static function ( $file, $header, $rows ) use ( $out, &$written ) {
	$handle = fopen( $out . '/' . $file, 'w' );
	// A byte-order mark, or Excel reads the UTF-8 dashes in the band labels as
	// mojibake.
	fwrite( $handle, "\xEF\xBB\xBF" );
	fputcsv( $handle, $header );
	foreach ( $rows as $row ) {
		fputcsv( $handle, $row );
	}
	fclose( $handle );
	$written[] = $file;
};

$csv(
	'lowered-height-distribution.csv',
	array( 'lowered_height_band', 'models', 'share_of_models_pct', 'pallet_jack_loadable' ),
	array_map(
		static function ( $b ) {
			return array( $b['label'], $b['count'], $b['pct'], $b['hi'] <= 4 ? 'yes' : 'no' );
		},
		$data['buckets']
	)
);

$csv(
	'loadable-by-capacity.csv',
	array( 'rated_capacity_band', 'models', 'pallet_jack_loadable_models', 'loadable_share_pct', 'median_lowered_height_in' ),
	array_map(
		static function ( $c ) {
			return array( $c['label'], $c['models'], $c['loadable'], $c['pct'], round( (float) $c['medianLow'], 2 ) );
		},
		$data['byCapacity']
	)
);

// Product line counts are the floor-level-brands chart's own, read from the
// drawing so the CSV can never disagree with the image beside it.
$lines = array();
preg_match_all( '#<g class="fig-hbars__bar[^"]*">(.*?)</g>#s', (string) file_get_contents( $theme . '/assets/figures/floor-level-brands.svg' ), $groups );
foreach ( $groups[1] as $group ) {
	preg_match_all( '#>([^<]+)</text>#', $group, $texts );
	if ( 2 <= count( $texts[1] ) ) {
		$lines[ html_entity_decode( $texts[1][0] ) ] = (int) $texts[1][1];
	}
}

$brands = array();
foreach ( $data['byBrand'] as $b ) {
	$brands[ $b['title'] ] = array( $b['title'], $b['models'], $b['loadable'], $b['pct'], $b['floor'], $lines[ $b['title'] ] ?? 0 );
}
foreach ( $lines as $title => $count ) {
	if ( ! isset( $brands[ $title ] ) ) {
		$brands[ $title ] = array( $title, '', '', '', '', $count );
	}
}
usort(
	$brands,
	static function ( $a, $b ) {
		return array( $b[5], (int) $b[2], $a[0] ) <=> array( $a[5], (int) $a[2], $b[0] );
	}
);

$csv(
	'by-manufacturer.csv',
	array( 'manufacturer', 'models_with_published_lowered_height', 'pallet_jack_loadable_models', 'loadable_share_pct', 'floor_level_models_under_1in', 'floor_level_or_low_profile_product_lines' ),
	$brands
);

$csv(
	'headline-figures.csv',
	array( 'figure', 'value' ),
	array(
		array( 'Model rows in the directory', $data['models'] ),
		array( 'Models publishing a lowered height', $data['withLowered'] ),
		array( 'Pallet jack loadable models (lowered height 4 in or less)', $data['loadable'] ),
		array( 'Pallet jack loadable share (%)', $data['loadablePct'] ),
		array( 'Not loadable share (%)', $data['notLoadablePct'] ),
		array( 'Floor-level models (under 1 in)', $data['floor'] ),
		array( 'Median lowered height (in)', $data['median'] ),
		array( '25th percentile lowered height (in)', $data['p25'] ),
		array( '75th percentile lowered height (in)', $data['p75'] ),
		array( 'Highest-rated pallet jack loadable model (lb)', $data['maxLoadableCap'] ),
		array( 'Manufacturers in the directory', 20 ),
		array( 'Manufacturers with a floor-level or low-profile line', count( $lines ) ),
		array( 'Data as of', $data['generated'] ),
	)
);

/* ------------------------------------------------------------------ */
/* README and zip                                                      */
/* ------------------------------------------------------------------ */

$readme = <<<TXT
THE PALLET JACK GAP: 93% OF LIFT TABLES CAN'T BE LOADED BY A HAND PALLET JACK
LiftTables.us report, October 3, 2026
https://{$url}/

HOW TO CITE
LiftTables.us, "The pallet jack gap: 93% of lift tables can't be loaded by a
hand pallet jack," October 3, 2026, https://{$url}/
The charts and figures may be reproduced with that credit and a link.

FILES
  *-web.png     2400 x 1500 px, for websites and newsletters
  *-print.jpg   2100 x 2100 px at 300 dpi (7 x 7 in), for print
  lowered-heights        Models by lowered height
  loadable-capacity      Pallet jack loadable share by rated capacity
  floor-level-brands     Floor-level and low-profile product lines by manufacturer
  headline-figures.csv             The report's key numbers
  lowered-height-distribution.csv  Models in each lowered-height band
  loadable-by-capacity.csv         Loadable share and median lowered height by capacity
  by-manufacturer.csv              Loadable models and floor-level lines by manufacturer

METHOD
Published specifications from the manufacturers' websites and spec sheets, as
recorded in the LiftTables.us directory on October 3, 2026: {$data['models']} model rows
from 20 manufacturers, of which {$data['withLowered']} publish a lowered height. Lowered
heights are copied as published and not adjusted. A model counts as pallet jack
loadable if it lowers to 4 inches or less: a lowered hand pallet jack carries
its pallet a little over two inches off the floor, so a platform under one inch
is at floor level and one up to about 4 inches can be reached with a short ramp.
Models that publish no lowered height are left out of the percentages. Product
line counts in the manufacturer chart count lines filed under Floor Level or
Low Profile Lift Tables, so a brand whose specifications give no lowered height
still counts there.

by-manufacturer.csv lists the 18 manufacturers that publish lowered heights
for at least some models; the other 2 of the directory's 20 publish none.

LiftTables.us is an independent directory and is not affiliated with any
manufacturer.

CONTACT
Tim Statler, LiftTables.us, tim@lifttables.us
TXT;

file_put_contents( $out . '/README.txt', str_replace( "\n", "\r\n", $readme ) );
$written[] = 'README.txt';

$zip_path = $out . '/pallet-jack-gap-press-kit.zip';
@unlink( $zip_path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
$zip = new ZipArchive();
$zip->open( $zip_path, ZipArchive::CREATE );
foreach ( $written as $file ) {
	$zip->addFile( $out . '/' . $file, 'pallet-jack-gap-press-kit/' . $file );
}
$zip->close();

echo count( $written ), " files written to press/pallet-jack-gap/, plus pallet-jack-gap-press-kit.zip\n";
foreach ( $written as $file ) {
	printf( "  %-40s %7s KB\n", $file, number_format( filesize( $out . '/' . $file ) / 1024 ) );
}
