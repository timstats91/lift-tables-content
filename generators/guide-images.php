<?php
/**
 * Draw one illustration per buying guide, for the page and for link previews.
 *
 * Same hand again, from lib/drawing.php. What separates a guide drawing from
 * a category one is that it shows a *change* rather than a machine: the deck
 * in two positions, the load in two places, the jack before and after. A
 * category drawing answers "what is this"; a guide drawing answers "what
 * happens", which is what a guide is about.
 *
 * The earlier position is drawn in Line Strong, the way a drawing shows a
 * previous state, and the current one in ink. No text: fonts don't load
 * inside an image file, and the social preview sets the title beside it.
 *
 * Usage: php generators/guide-images.php
 * Output: images/guides/<page-slug>.svg
 */

require __DIR__ . '/lib/drawing.php';

/** A crate drawn as a previous position: Line Strong, no diagonals. */
function ghost_crate( $x, $bottom, $w, $h ) {
	return rect( $x, $bottom - $h, $w, $h, 'none', LINE, 2.5 );
}

/** A pallet jack in side view: handle, body, forks, wheels. */
function pallet_jack( $x, $toward = 1 ) {
	$out  = line( $x, GROUND - 12, $x - 8 * $toward, 150, INK, 6 );
	$out .= rect( $x - 19, GROUND - 38, 38, 20 );
	$out .= rect( $x + 19 * $toward, GROUND - 32, 112 * $toward, 8 );
	$out .= circle( $x - 10 * $toward, GROUND - 6, 6 );
	$out .= circle( $x + 122 * $toward, GROUND - 8, 8 );

	return $out;
}

/** A curved arrow showing the tipping moment a load applies. */
function moment_arc( $cx, $cy, $r ) {
	return path(
		sprintf( 'M%s %s A %s %s 0 0 1 %s %s', n( $cx ), n( $cy - $r ), n( $r ), n( $r ), n( $cx + $r ), n( $cy ) ),
		'none',
		MUTED,
		2.5,
		' stroke-dasharray="6 4"'
	)
	. path(
		sprintf( 'M%s %s L%s %s L%s %s', n( $cx + $r - 7 ), n( $cy - 9 ), n( $cx + $r ), n( $cy + 1 ), n( $cx + $r + 8 ), n( $cy - 7 ) ),
		'none',
		MUTED,
		2.5
	);
}

/* ------------------------------------------------------------------ */

$images = array();

// What is a lift table: the deck in both positions, which is the whole idea.
// Only the lowered deck is ghosted, not a whole second mechanism, so this is
// a height rather than a table: base top, less the lift, less the deck. Built
// as a table it would have failed the feet-on-base check -- a scissor lowered
// to 26px spans almost its full leg length, far wider than a standard base.
$lowered_top = 252 - 26 - 20;

$t = scissor_table( array( 'h' => 120, 'leg' => 240 ) );
$images['what-is-a-lift-table'] = array(
	'A lift table platform shown lowered and raised',
	ground()
		. ghost_crate( 170, $lowered_top, 140, 74 )
		. rect( 100, $lowered_top, 280, 20, 'none', LINE, 2.5 )
		. $t['svg']
		. crate( 170, $t['top'], 140, 74 )
		. dim_v( 424, $lowered_top, $t['top'] ),
);

// Capacity: the same weight, centred and then out at the end, with the moment
// it applies to the mechanism.
$t = scissor_table( array( 'h' => 104 ) );
$images['lift-table-capacity-selection-guide'] = array(
	'A load shown centred on a lift table platform and again at one end',
	ground()
		. $t['svg']
		. ghost_crate( 182, $t['top'], 116, 70 )
		. crate( 268, $t['top'], 116, 70 )
		. moment_arc( 330, 232, 40 ),
);

// Loading: a jack can reach a floor-level deck and cannot reach a standard
// one, so both decks are drawn.
$t = scissor_table(
	array(
		// 188, not 196: at a 6px lift the legs are almost flat and span
		// nearly their full 210, so the roller needs the base to reach it.
		'pin'      => 188,
		'base_top' => 264,
		'base_h'   => 12,
		'base_x'   => array( 176, 404 ),
		'plat_x'   => array( 160, 420 ),
		'plat_t'   => 14,
		'h'        => 6,
		'leg'      => 210,
		'outer'    => 12,
		'inner'    => 7,
		'cylinder' => false,
	)
);
$images['lift-table-loading-options'] = array(
	'A pallet jack rolling onto a floor level lift table, with a standard deck height shown above',
	ground()
		. rect( 160, 180, 260, 16, 'none', LINE, 2.5 )
		. line( 150, 188, 160, 188, LINE, 2.5 ) . line( 420, 188, 430, 188, LINE, 2.5 )
		. $t['svg']
		. pallet_jack( 64 )
		. pallet( 196, $t['top'], 150 ),
);

// Power: one table, and the choice of what drives it. The mains power unit is
// drawn; an air supply, the usual alternative, is ghosted on the other side.
$t = scissor_table( array( 'h' => 110 ) );
$images['lift-table-power-options'] = array(
	'A lift table with its hydraulic power unit, and an air supply shown as the alternative',
	ground()
		. path( 'M120 268 C100 268 98 250 78 250', 'none', LINE, 4 )
		. rect( 54, 238, 24, 24, 'none', LINE, 2.5 )
		. line( 30, 250, 54, 250, LINE, 4 )
		. $t['svg']
		. path( 'M360 266 C372 266 376 252 388 252', 'none', MUTED, 5 )
		. rect( 388, 222, 60, 54 )
		. rect( 402, 210, 32, 12 )
		. circle( 418, 250, 11, PAPER, INK, 2.5 ),
);

// Duty cycle: the deck at both ends of its stroke, and the loop it runs.
$t = scissor_table( array( 'h' => 120 ) );
$images['lift-table-duty-cycle'] = array(
	'A lift table deck shown lowered and raised, with arrows for the repeating cycle',
	ground()
		. rect( 100, 202, 280, 20, 'none', LINE, 2.5 )
		. $t['svg']
		. path( 'M420 130 A 28 28 0 0 1 420 186', 'none', MUTED, 3 )
		. path( 'M428 180 L420 186 L428 192', 'none', MUTED, 3 )
		. path( 'M420 186 A 28 28 0 0 1 420 130', 'none', MUTED, 3 )
		. path( 'M412 124 L420 130 L412 136', 'none', MUTED, 3 ),
);

// ANSI MH29.1: the table held up on its maintenance prop, with its toe guard
// and a locked-out disconnect -- the moment the standard cares most about.
$t = scissor_table( array( 'h' => 120 ) );
$images['ansi-mh29-1-lift-table-standard'] = array(
	'A raised lift table held on its maintenance prop, with a toe guard and a locked power disconnect',
	ground()
		. $t['svg']
		. line( 302, 252, 290, 166, MUTED, 8, ' stroke-linecap="round"' )
		// The guard hangs in front of the legs; the two top pins go back on over it.
		. rect( 104, 133, 272, 6, PAPER, INK, 2 )
		. circle( 140, 132, 6 )
		. circle( $t['x2'], 132, 8 )
		. rect( 396, 226, 48, 50 )
		. path( 'M412 244 V236 A8 8 0 0 1 428 236 V244', 'none', INK, 2.5 )
		. rect( 408, 244, 24, 16, PAPER, INK, 2.5 ),
);

// Guarding: the same raised table with a bellows drawn around the right half
// of its mechanism, cut away on the left to show what it encloses, and a toe
// guard along the deck's underside.
$t       = scissor_table( array( 'h' => 120 ) );
$bellows = '';
for ( $y = 142; $y < 252; $y += 11 ) {
	$bellows .= line( 240, $y, 372, $y, LINE, 2 );
}
$images['lift-table-guarding-and-lockout'] = array(
	'A raised lift table with a bellows skirt around its mechanism and a toe guard under the deck edge',
	ground()
		. $t['svg']
		. rect( 240, 138, 132, 114, PAPER, INK, 2.5 )
		. $bellows
		. path( 'M240 138 L232 147 L240 156 L232 165 L240 174 L232 183 L240 192 L232 201 L240 210 L232 219 L240 228 L232 237 L240 246 L236 252', 'none', INK, 2.5 )
		. rect( 100, 133, 280, 6, PAPER, INK, 2 ),
);

// Pit or surface: a standard table lowered into a pit, its deck flush with
// the floor, and a loaded pallet jack about to roll straight on.
$pit_floor = 312;
$t         = scissor_table(
	array(
		'pin'      => 172,
		'base_top' => $pit_floor - 12,
		'base_h'   => 12,
		'base_x'   => array( 160, 424 ),
		'plat_x'   => array( 154, 430 ),
		'plat_t'   => 14,
		'h'        => 10,
		'leg'      => 240,
		'outer'    => 12,
		'inner'    => 7,
		'cylinder' => false,
	)
);
$images['lift-table-pit-vs-surface-mount'] = array(
	'A lift table lowered into a pit with its deck flush with the floor, and a loaded pallet jack rolling toward it',
	rect( 24, GROUND, 124, 44, 'url(#hatch)', 'none', 0 )
		. rect( 436, GROUND, 30, 44, 'url(#hatch)', 'none', 0 )
		. path( sprintf( 'M24 %1$s H148 V%2$s H436 V%1$s H466', GROUND, $pit_floor ), 'none', INK, STROKE )
		. $t['svg']
		. pallet_jack( 30 )
		. pallet( 52, GROUND - 32, 96 )
		. crate( 58, GROUND - 58, 84, 56 ),
);

// Tilt: a bulk box on a tilt table at 45 degrees, its level position ghosted.
// It pivots on its near (left) bottom edge and the back rises.
$tilt_pt = function ( $u, $v, $deg ) {
	$a = deg2rad( $deg );
	return n( 150 + $u * cos( $a ) - $v * sin( $a ) ) . ' ' . n( 236 - ( $u * sin( $a ) + $v * cos( $a ) ) );
};
$tilt_box = function ( $deg, $fill, $stroke, $sw, $extra = '' ) use ( $tilt_pt ) {
	return path( 'M' . $tilt_pt( 0, 0, $deg ) . ' L' . $tilt_pt( 180, 0, $deg ) . ' L' . $tilt_pt( 180, 130, $deg ) . ' L' . $tilt_pt( 0, 130, $deg ) . ' Z', $fill, $stroke, $sw, $extra );
};
$parts = '';
foreach ( array( array( 8, 8 ), array( 24, 8 ), array( 40, 8 ), array( 16, 22 ), array( 32, 22 ), array( 8, 36 ), array( 24, 36 ) ) as $p ) {
	list( $px, $py ) = explode( ' ', $tilt_pt( $p[0], $p[1], 45 ) );
	$parts          .= circle( $px, $py, 7, PAPER, MUTED, 2.5 );
}
$images['tilt-table-angle-guide'] = array(
	'A bulk container on a tilt table tilted to 45 degrees, with its level position shown behind it',
	ground()
		. rect( 130, 252, 230, 24 )
		. $tilt_box( 0, 'none', LINE, 2.5, ' stroke-dasharray="6 5"' )
		. line( 260, 252, 245, 160, INK, 12 )
		. path( 'M' . $tilt_pt( -10, 0, 45 ) . ' L' . $tilt_pt( 196, 0, 45 ) . ' L' . $tilt_pt( 196, -14, 45 ) . ' L' . $tilt_pt( -10, -14, 45 ) . ' Z', SIGNAL, INK, STROKE )
		. $tilt_box( 45, PAPER, INK, STROKE )
		. $parts
		. line( 150, 252, 150, 236, INK, 5 )
		. circle( 150, 236, 7 ),
);

// Scissor or post: a loaded scissor table beside a mobile post table carrying
// a part. The post table's lowered deck is ghosted, to show how short its
// travel is and how high it starts.
$t = scissor_table( array( 'pin' => 56, 'base_top' => 262, 'base_h' => 14, 'base_x' => array( 40, 220 ), 'plat_x' => array( 30, 230 ), 'h' => 70, 'leg' => 150, 'outer' => 14, 'inner' => 9, 'barrel' => 8 ) );
$images['scissor-vs-post-lift-table'] = array(
	'A loaded scissor lift table beside a mobile post lift table carrying a part, its lower position shown behind it',
	ground()
		. $t['svg']
		. crate( 70, $t['top'], 120, 60 )
		. rect( 300, 160, 120, 16, 'none', LINE, 2.5, ' stroke-dasharray="6 5"' )
		. caster( 300, 252, 265 )
		. caster( 420, 252, 265 )
		. rect( 286, 238, 148, 14 )
		. line( 286, 246, 264, 232, INK, 6 )
		. rect( 348, 140, 24, 98 )
		. rect( 352, 132, 16, 8 )
		. rect( 300, 116, 120, 16, SIGNAL )
		. crate( 326, 116, 68, 44 ),
);

// Pallet positioners: a spring positioner sunk under a full stack, the empty
// pallet's raised deck ghosted above where it started, and the turntable ring.
$t = scissor_table( array( 'h' => 26, 'pin' => 150, 'base_x' => array( 140, 340 ), 'plat_x' => array( 130, 350 ), 'plat_t' => 12, 'leg' => 186, 'cylinder' => false, 'outer' => 14, 'inner' => 9 ) );
$stack = '';
for ( $i = 0; $i < 5; $i++ ) {
	$stack .= crate( 168, $t['top'] - 26 - 6 - $i * 30, 144, 30 );
}
$images['pallet-positioners'] = array(
	'A self-leveling pallet positioner sunk under a full pallet, with its raised empty position shown above',
	ground()
		. $t['svg']
		. rect( 130, 96, 220, 12, 'none', LINE, 2.5, ' stroke-dasharray="6 5"' )
		. rect( 150, $t['top'] - 6, 180, 6, PAPER, INK, 2.5 )
		. pallet( 158, $t['top'] - 6, 164 )
		. $stack,
);

// Platform size: a load sized to the deck, and a wider one ghosted hanging
// past both ends.
$t = scissor_table( array( 'h' => 104 ) );
$images['lift-table-platform-size'] = array(
	'A load matched to a lift table platform, with a larger load shown overhanging both ends',
	ground()
		. $t['svg']
		. rect( 60, $t['top'] - 74, 360, 74, 'none', LINE, 2.5, ' stroke-dasharray="6 5"' )
		. crate( 110, $t['top'], 260, 74 ),
);

// Travel: the deck raised to meet a conveyor, the lowered deck ghosted.
$t = scissor_table( array( 'h' => 124, 'pin' => 70, 'base_x' => array( 50, 280 ), 'plat_x' => array( 40, 290 ), 'leg' => 200 ) );
$rollers = '';
for ( $x = 318; $x <= 446; $x += 16 ) {
	$rollers .= circle( $x, $t['top'] + 6, 6 );
}
$images['lift-table-travel-and-raised-height'] = array(
	'A lift table raised to the height of a roller conveyor, with its lowered position shown below',
	ground()
		. rect( 40, 212, 250, 20, 'none', LINE, 2.5, ' stroke-dasharray="6 5"' )
		. $t['svg']
		. crate( 100, $t['top'], 130, 70 )
		. $rollers
		. rect( 306, $t['top'] + 12, 152, 10 )
		. rect( 318, $t['top'] + 22, 8, GROUND - $t['top'] - 22 )
		. rect( 438, $t['top'] + 22, 8, GROUND - $t['top'] - 22 ),
);

// Lift tables for pallets: a loaded pallet raised on a low profile table, its
// floor-level starting position ghosted, and the pallet jack that set it down.
$t = scissor_table( array( 'h' => 92, 'pin' => 200, 'base_top' => 266, 'base_h' => 10, 'base_x' => array( 186, 440 ), 'plat_x' => array( 176, 450 ), 'plat_t' => 12, 'leg' => 220, 'outer' => 14, 'inner' => 9 ) );
$images['lift-tables-for-pallets'] = array(
	'A loaded pallet raised on a low profile lift table, its floor-level starting position shown below, and the pallet jack that set it down',
	ground()
		. rect( 176, 254, 274, 12, 'none', LINE, 2.5, ' stroke-dasharray="6 5"' )
		. $t['svg']
		. pallet( 200, $t['top'], 226 )
		. crate( 212, $t['top'] - 26, 202, 84 )
		. pallet_jack( 40 ),
);

/* ------------------------------------------------------------------ */
/* News and reports: same hand, same folder                            */
/* ------------------------------------------------------------------ */

// Autoquip's powered base: a scissor table on a drivable base, with its
// battery, drive wheel and steering handle, and the direction it drives.
$t = scissor_table( array( 'base_top' => 214, 'base_h' => 10, 'h' => 100, 'pin' => 150, 'base_x' => array( 130, 380 ), 'plat_x' => array( 120, 390 ) ) );
$images['autoquip-powered-base-scissor-lift'] = array(
	'A scissor lift table on a battery-powered drive base',
	ground()
		. rect( 110, 224, 300, 22 )
		. circle( 150, 254, 18 ) . circle( 150, 254, 6 )
		. circle( 372, 262, 12 )
		. rect( 404, 196, 46, 50, PAPER, INK, STROKE )
		. line( 452, 200, 466, 130, INK, 6 )
		. rect( 452, 110, 26, 20 )
		. $t['svg']
		. crate( 190, $t['top'], 130, 60 )
		. path( 'M96 236 H44', 'none', MUTED, 3 ) . path( 'M56 226 L44 236 L56 246', 'none', MUTED, 3 ),
);

// Southworth's Mast Lift 26: the platform at the floor with a loaded pallet
// jack about to roll on, the raised platform ghosted, the mast behind.
$images['southworth-mast-lift-26'] = array(
	'A mast lift with its platform at floor level and a loaded pallet jack beside it',
	ground()
		. rect( 382, 86, 34, 190 )
		. rect( 174, 132, 206, 10, 'none', LINE, 2.5 )
		. rect( 174, 266, 206, 8, SIGNAL, INK, 2.5 )
		. path( 'M118 276 A 70 12 0 0 0 172 274', 'none', LINE, 2.5, ' stroke-dasharray="5 4"' )
		. pallet_jack( 40 )
		. pallet( 64, GROUND - 32, 96 )
		. crate( 70, GROUND - 58, 84, 56 ),
);

// ATI's all-electric crane: a counterbalanced base, a mast and a knuckle
// boom, the boom driven by a screw rather than a cylinder.
$images['ati-all-electric-reversible-boom-crane'] = array(
	'A counterbalanced knuckle boom crane whose boom is driven by a screw actuator',
	ground()
		. rect( 90, 232, 200, 30 )
		. circle( 120, 266, 10 ) . circle( 262, 266, 10 )
		. rect( 96, 196, 60, 36, PAPER, INK, STROKE )
		. rect( 160, 112, 22, 120 )
		. line( 171, 118, 330, 78, INK, 14 )
		. line( 330, 78, 400, 150, INK, 12 )
		. line( 182, 190, 290, 92, INK, 8, ' stroke-dasharray="3 3"' )
		. rect( 236, 128, 22, 14, SIGNAL, INK, 2.5 )
		. line( 400, 150, 400, 196, MUTED, 2.5 )
		. path( 'M392 196 H408 V206 A8 8 0 0 1 392 206 Z', 'none', INK, 2.5 )
		. circle( 171, 118, 7 ) . circle( 330, 78, 7 ),
);

// Blue Giant ZPLN: a floor-level deck between its side pods, a loaded pallet
// on it, the pallet jack backing away, and the raised deck and drive-through
// lip ghosted above.
$images['blue-giant-zpln-redesign'] = array(
	'A floor-level scissor lift with a pallet on its deck between low side pods, a pallet jack backing away, and the raised deck with a drive-through lip shown above',
	ground()
		. rect( 196, 120, 216, 12, 'none', LINE, 2.5, ' stroke-dasharray="6 5"' )
		. rect( 412, 120, 40, 8, 'none', LINE, 2.5, ' stroke-dasharray="6 5"' )
		. rect( 186, GROUND - 26, 236, 26, PAPER, INK, STROKE )
		. rect( 196, GROUND - 6, 216, 6, SIGNAL, INK, 2.5 )
		. rect( 176, GROUND - 4, 20, 4, SIGNAL, INK, 2.5 )
		. pallet( 214, GROUND - 6, 180 )
		. crate( 234, GROUND - 32, 140, 64 )
		. pallet_jack( 30 ),
);

// The pallet jack gap: five deck heights, the commonest heights in the
// catalog, and the one pallet jack that can reach only the lowest.
$decks = '';
foreach ( array( 2, 34, 50, 64, 84 ) as $i => $h ) {
	$x       = 170 + $i * 60;
	$decks  .= rect( $x, GROUND - $h - 10, 52, 10, 0 === $i ? SIGNAL : 'none', 0 === $i ? INK : LINE, 2.5 );
	$decks  .= 0 === $i ? '' : line( $x + 26, GROUND - $h, $x + 26, GROUND, LINE, 2.5, ' stroke-dasharray="4 4"' );
}
$images['pallet-jack-gap-report'] = array(
	'A loaded pallet jack beside five lift table decks at increasing heights, only the lowest at floor level',
	ground() . $decks . pallet_jack( 20 ) . pallet( 44, GROUND - 32, 96 ) . crate( 50, GROUND - 58, 84, 56 ),
);

/* ------------------------------------------------------------------ */

$dir = dirname( __DIR__ ) . '/images/guides';

if ( ! is_dir( $dir ) ) {
	mkdir( $dir, 0777, true );
}

foreach ( $images as $slug => list( $title, $body ) ) {
	file_put_contents( "{$dir}/{$slug}.svg", doc( $title, $body ) );
}

echo count( $images ) . " illustrations written to images/guides/\n";
