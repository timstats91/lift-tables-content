<?php
/**
 * The import step shared by the per-brand distributor scripts.
 *
 * Each row is array( company, city, state, website host or '', source ). A
 * row whose company matches a listing (by normalized name) adds the brand to
 * it; any other row creates a free listing. A draft listing is never touched:
 * drafts are listings Tim removed. Run inside `wp eval-file`.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit( 1 );
}

/** "Handling Systems, Inc." and "Handling Systems Inc" are the same company. */
function edc_import_norm( $name ) {
	$n = strtolower( html_entity_decode( $name, ENT_QUOTES ) );
	$n = str_replace( '&', ' and ', $n );
	$n = preg_replace( '/[^a-z0-9 ]+/', ' ', $n );
	$n = preg_replace( '/\b(the|inc|incorporated|co|company|corp|corporation|llc|ltd)\b/', ' ', $n );
	return trim( preg_replace( '/\s+/', ' ', $n ) );
}

/**
 * @param array   $rows     The brand's rows.
 * @param WP_Post $brand    The brand post.
 * @param string  $verified Closing words of every source note, e.g. "Verified 7 Oct 2026."
 * @param bool    $apply    False for a dry run.
 */
function edc_import_brand_rows( $rows, $brand, $verified, $apply ) {
	$existing = array();
	foreach ( get_posts( array( 'post_type' => EDC_Post_Types::DISTRIBUTOR, 'post_status' => 'any', 'posts_per_page' => -1 ) ) as $p ) {
		$existing[ edc_import_norm( $p->post_title ) ] = $p;
	}

	$created = 0;
	$updated = 0;
	$already = 0;
	$seen    = array();

	foreach ( $rows as $row ) {
		list( $name, $city, $state, $site, $source ) = $row;
		$key = edc_import_norm( $name );

		if ( isset( $seen[ $key ] ) ) {
			fwrite( STDERR, "Duplicate row: $name\n" );
			continue;
		}
		$seen[ $key ] = true;

		$note  = $source . '. ' . $verified;
		$post  = $existing[ $key ] ?? null;
		$place = trim( $city . ', ' . $state, ', ' );

		if ( $post && 'publish' !== $post->post_status ) {
			printf( "%-7s %-42s (%s, left alone)\n", 'skip', $name, $post->post_status );
			continue;
		}

		if ( $post ) {
			$before = array_map( 'intval', (array) edc_get_field( 'brand_ids', $post->ID, array() ) );
			if ( in_array( (int) $brand->ID, $before, true ) ) {
				++$already;
				continue;
			}
		} elseif ( '' === $city || '' === $state ) {
			fwrite( STDERR, "  !! $name matches no listing and has no city/state\n" );
			continue;
		}

		printf( "%-7s %-42s %s\n", $post ? 'update' : 'create', $name, $post ? '' : $place );

		if ( ! $apply ) {
			$post ? ++$updated : ++$created;
			continue;
		}

		if ( $post ) {
			$post_id = (int) $post->ID;
			edc_update_field( 'brand_ids', array_values( array_unique( array_merge( $before, array( (int) $brand->ID ) ) ) ), $post_id );
			$prior = (string) get_post_meta( $post_id, '_edc_import_source', true );
			update_post_meta( $post_id, '_edc_import_source', trim( $prior . ' | ' . $note, ' |' ) );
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
			edc_update_field( 'brand_ids', array( (int) $brand->ID ), $post_id );
			edc_update_field( 'public_email', '', $post_id );
			edc_update_field( 'lead_email', '', $post_id );
			update_post_meta( $post_id, '_edc_import_source', $note );
			++$created;
		}

		// Brand index, rank and state page the directory reads.
		EDC_Sync::sync_distributor( $post_id );
	}

	echo str_repeat( '-', 60 ) . "\n";
	printf(
		"%s: %d %s, %d %s, %d already carry %s\n",
		$apply ? 'APPLIED' : 'DRY RUN',
		$created,
		$apply ? 'created' : 'to create',
		$updated,
		$apply ? 'updated' : 'to update',
		$already,
		$brand->post_title
	);

	if ( $apply ) {
		$q = new WP_Query(
			array(
				'post_type'      => EDC_Post_Types::DISTRIBUTOR,
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_query'     => array( array( 'key' => '_edc_brand_index', 'value' => '|' . $brand->ID . '|', 'compare' => 'LIKE' ) ),
			)
		);
		printf( "%s now has %d listings.\n", $brand->post_title, $q->found_posts );
	}
}
