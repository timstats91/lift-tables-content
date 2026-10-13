<?php
/**
 * Build the portrait image that goes with each LinkedIn post.
 *
 * LinkedIn shows a link in an organic post as a small horizontal thumbnail,
 * so every post carries an image of its own instead, with the link in the
 * text. A 4:5 portrait takes the most room in the feed that LinkedIn allows.
 *
 * Each card is a headline, the guide's own drawing (the bold one made for
 * link previews, which stays legible at feed size where a labelled figure
 * would not), the answer in two halves, and the address. 'crop' is a viewBox
 * that trims the drawing to its ink, since the link-preview canvas leaves
 * room above it. Rendered through
 * headless Chrome with the theme's fonts, at 1080 x 1350.
 *
 * Usage: php generators/social-cards.php [slug]
 * Output: social/<slug>.png
 *
 * Environment: CHROME, as for guide-pngs.php.
 */

require __DIR__ . '/lib/render-png.php';

$root   = dirname( __DIR__ );
$theme  = dirname( $root, 2 ) . '/themes/equipment-directory';
$out    = $root . '/social';
$chrome = edc_find_chrome();

$cards = array(
	'lift-table-pit-vs-surface-mount' => array(
		'eyebrow' => 'LiftTables.us guide',
		'title'   => 'Floor-level table or pit?',
		'dek'     => 'For pallet jack loading, it comes down to weight.',
		'drawing' => 'images/guides/lift-table-pit-vs-surface-mount.svg',
		'crop'    => '-8 128 496 200',
		'split'   => array(
			array( 'Under about 4,000 lb', 'A floor-level table usually wins' ),
			array( 'Above it', 'A pit is often the only way' ),
		),
		'note'    => 'Of 211 floor-level models in the directory, the median is rated 2,500 lb and none above 10,000.',
	),
	'scissor-vs-post-lift-table'      => array(
		'eyebrow' => 'LiftTables.us guide',
		'title'   => 'Scissor or post lift table?',
		'dek'     => 'It depends where the load starts.',
		'drawing' => 'images/guides/scissor-vs-post-lift-table.svg',
		'crop'    => '-8 96 496 200',
		'split'   => array(
			array( 'Load starts on the floor', 'A scissor: lowers to 10 in, travels 36' ),
			array( 'Load starts at bench height', 'A post table: starts at 30 in, travels 18' ),
		),
		'note'    => 'Medians across the directory. Every one of the 18 post table lines is on casters, and none is rated above 6,000 lb.',
	),
	'ansi-mh29-1-lift-table-standard' => array(
		'eyebrow' => 'LiftTables.us guide',
		'title'   => 'Five things to check on a lift table quote',
		'dek'     => 'What ANSI MH29.1 expects, and where to find it on the drawing.',
		'drawing' => 'images/guides/ansi-mh29-1-lift-table-standard.svg',
		'crop'    => '-8 96 496 200',
		'split'   => array(
			array( 'On the table', 'Velocity fuse, maintenance prop, toe guard' ),
			array( 'On the plate and the panel', 'Rated capacity, lockable disconnect' ),
		),
		'note'    => 'The standard splits safety three ways: the manufacturer, the owner and the operator each have a share.',
	),
	'pallet-positioners'              => array(
		'eyebrow' => 'LiftTables.us guide',
		'title'   => 'Building pallets by hand?',
		'dek'     => 'A self-leveling table starts the first layer at 33.5 inches, not 5.5.',
		'drawing' => 'images/guides/pallet-positioners.svg',
		'crop'    => '-8 20 496 280',
		'split'   => array(
			array( 'Spring or air', 'No controls: it sinks as each layer goes on' ),
			array( 'Powered, from the floor', 'Covers a tall pallet top to bottom' ),
		),
		'note'    => 'Eleven of the 20 manufacturers in the directory build a self-leveling pallet positioner.',
	),
	'blue-giant-zpln-redesign' => array(
		'eyebrow' => 'LiftTables.us news',
		'title'   => 'Floor-level loading, now drive-through',
		'dek'     => 'Blue Giant redesigns its zero-ground-level lift table.',
		'drawing' => 'images/guides/blue-giant-zpln-redesign.svg',
		'crop'    => '-8 104 496 200',
		'split'   => array(
			array( 'Load', 'At the floor, from a pallet jack' ),
			array( 'Unload', 'At 36 in, out the far side' ),
		),
		'note'    => 'Of the 319 product lines in our directory, only two mention a drive-through version.',
	),
);

$only = $argv[1] ?? null;

if ( $only && ! isset( $cards[ $only ] ) ) {
	fwrite( STDERR, "No card for {$only}.\n" );
	exit( 2 );
}

$file_url = static function ( $path ) {
	return 'file:///' . str_replace( '\\', '/', ltrim( (string) realpath( $path ), '/' ) );
};

$logo = base64_encode( (string) file_get_contents( $root . '/brand/logo.svg' ) );
$tmp  = sys_get_temp_dir() . '/edc-social-cards';

foreach ( array( $out, $tmp ) as $dir ) {
	if ( ! is_dir( $dir ) ) {
		mkdir( $dir, 0777, true );
	}
}

// CSS px; Chrome renders at 2x, so the files are 1080 x 1350.
$width  = 540;
$height = 675;
$failed = 0;

foreach ( $cards as $slug => $card ) {
	if ( $only && $only !== $slug ) {
		continue;
	}

	$drawing = (string) file_get_contents( $root . '/' . $card['drawing'] );
	$drawing = preg_replace( '#\swidth="\d+" height="\d+"#', '', $drawing, 1 );
	if ( ! empty( $card['crop'] ) ) {
		$drawing = preg_replace( '#viewBox="[^"]*"#', 'viewBox="' . $card['crop'] . '"', $drawing, 1 );
	}

	$split = '';
	foreach ( $card['split'] as $i => list( $when, $answer ) ) {
		$split .= '<div class="half' . ( 0 === $i ? ' half--first' : '' ) . '"><p class="when">' . htmlspecialchars( $when ) . '</p><p class="answer">' . htmlspecialchars( $answer ) . '</p></div>';
	}

	$html = '<!doctype html><html><head><meta charset="utf-8">'
		. '<link rel="stylesheet" href="' . $file_url( $theme . '/assets/css/fonts.css' ) . '">'
		. '<link rel="stylesheet" href="' . $file_url( $theme . '/style.css' ) . '">'
		. '<style>'
		. 'html,body{margin:0;width:' . $width . 'px;height:' . $height . 'px;overflow:hidden;background:#fff}'
		. '.social{box-sizing:border-box;display:flex;flex-direction:column;width:100%;height:100%;padding:34px 36px 26px;border-top:8px solid var(--edt-accent)}'
		. '.eyebrow{margin:0 0 12px;font-family:var(--edt-mono);font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:var(--edt-muted)}'
		. 'h1{margin:0 0 8px;font-family:var(--edt-font);font-size:46px;line-height:1.02;font-weight:800;font-stretch:112%;letter-spacing:-.01em;color:var(--edt-ink);text-wrap:balance}'
		. '.dek{margin:0;font-size:19px;line-height:1.3;color:var(--edt-steel)}'
		. '.drawing{flex:1;min-height:0;display:flex;align-items:center;justify-content:center;margin:10px -12px 4px;background-image:linear-gradient(var(--edt-line) 1px,transparent 1px),linear-gradient(90deg,var(--edt-line) 1px,transparent 1px);background-size:24px 24px;background-position:-1px -1px;border-radius:4px}'
		. '.drawing svg{display:block;width:100%;height:100%}'
		. '.split{display:grid;grid-template-columns:1fr 1fr;border-top:2px solid var(--edt-ink);border-bottom:1px solid var(--edt-line)}'
		. '.half{padding:14px 0 14px 18px}.half--first{padding-left:0;padding-right:18px;border-right:1px solid var(--edt-line)}'
		. '.when{margin:0 0 6px;font-family:var(--edt-mono);font-size:12px;letter-spacing:.06em;text-transform:uppercase;color:var(--edt-muted)}'
		. '.answer{margin:0;font-size:21px;line-height:1.15;font-weight:700;color:var(--edt-ink);text-wrap:balance}'
		. '.note{margin:12px 0 0;font-size:13px;line-height:1.4;color:var(--edt-muted)}'
		. '.foot{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-top:auto;padding-top:16px}'
		. '.url{margin:0;font-family:var(--edt-mono);font-size:12px;color:var(--edt-steel)}'
		. '.foot img{display:block;height:24px;width:auto}'
		. '</style></head><body><div class="social">'
		. '<p class="eyebrow">' . htmlspecialchars( $card['eyebrow'] ) . '</p>'
		. '<h1>' . htmlspecialchars( $card['title'] ) . '</h1>'
		. '<p class="dek">' . htmlspecialchars( $card['dek'] ) . '</p>'
		. '<div class="drawing">' . $drawing . '</div>'
		. '<div class="split">' . $split . '</div>'
		. '<p class="note">' . htmlspecialchars( $card['note'] ) . '</p>'
		. '<div class="foot"><img src="data:image/svg+xml;base64,' . $logo . '" alt=""><p class="url">lifttables.us/' . htmlspecialchars( $slug ) . '</p></div>'
		. '</div></body></html>';

	$page = $tmp . '/' . $slug . '.html';
	$png  = $tmp . '/' . $slug . '.png';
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
		fwrite( STDERR, "Failed to render {$slug}: " . implode( "\n", $output ) . "\n" );
		++$failed;
		continue;
	}

	copy( $png, $out . '/' . $slug . '.png' );
	unlink( $png );
	unlink( $page );
	echo "social/{$slug}.png\n";
}

exit( $failed ? 1 : 0 );
