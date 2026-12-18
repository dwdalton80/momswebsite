<?php
/**
 * Sets up a fresh site: age groups, the Home, For Moms and Kids Corner pages, gear lists,
 * Abtuvi episodes, printable slots and (when Paid Memberships Pro is active) the two plans.
 * Safe to run more than once: anything that already exists is left alone.
 *
 * Runs once when the plugin is first activated, from `wp weetime seed`, or from the
 * button on Settings > Wee Time. Membership levels are local data only: no payment
 * gateway is touched.
 */

defined( 'ABSPATH' ) || exit;

/** @return string[] What was done. */
function wt_seed( $with_levels = false ) {
	$data = WT_DIR . 'data/';

	// Age groups.
	$ages = json_decode( file_get_contents( $data . 'ages.json' ), true );
	foreach ( $ages as $slug => $a ) {
		if ( ! term_exists( $slug, 'wt_age' ) ) {
			wp_insert_term( $a['label'] . ' ' . $a['name'], 'wt_age', array( 'slug' => $slug ) );
		}
	}

	// Pages.
	$pages = array(
		'home'        => array( 'Home', '' ),
		'moms'        => array( 'For Moms', "<!-- wp:shortcode -->\n[wt_gear_lists]\n<!-- /wp:shortcode -->" ),
		'kids-corner' => array( 'Kids Corner', "<!-- wp:shortcode -->\n[wt_kids_corner]\n<!-- /wp:shortcode -->\n\n<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">For grown-ups</h2>\n<!-- /wp:heading -->\n\n<!-- wp:shortcode -->\n[wt_plans]\n<!-- /wp:shortcode -->" ),
	);
	$ids = array();
	foreach ( $pages as $slug => $p ) {
		$found = get_page_by_path( $slug );
		$ids[ $slug ] = $found ? $found->ID : wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $p[0], 'post_content' => $p[1] ) );
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );
	$opts              = get_option( 'wt_settings', array() );
	$opts['kids_page'] = $ids['kids-corner'];
	$opts['trial_days'] = $opts['trial_days'] ?? 3;
	update_option( 'wt_settings', $opts );

	// Gear lists.
	$lists = json_decode( file_get_contents( $data . 'gear-lists.json' ), true );
	foreach ( $lists as $i => $l ) {
		if ( get_page_by_path( $l['id'], OBJECT, 'wt_list' ) ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'wt_list', 'post_status' => 'publish', 'post_name' => $l['id'], 'post_title' => $l['title'], 'post_excerpt' => $l['blurb'], 'menu_order' => $i ) );
		update_post_meta( $id, '_wt_stage', $l['stage'] );
		update_post_meta( $id, '_wt_items', wp_slash( wp_json_encode( $l['items'] ) ) );
	}

	// The Adventures of Abtuvi. The first episode is free to watch; the rest are free previews too, as on the preview.
	$abt = json_decode( file_get_contents( $data . 'abtuvi-episodes.json' ), true );
	foreach ( $abt['ages'] as $age ) {
		foreach ( $abt['episodes'] as $n => $e ) {
			$slug = sanitize_title( $e['title'] . '-' . $age );
			if ( get_page_by_path( $slug, OBJECT, 'wt_episode' ) ) {
				continue;
			}
			$id = wp_insert_post( array( 'post_type' => 'wt_episode', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $e['title'], 'post_excerpt' => $e['note'], 'menu_order' => $n ) );
			wp_set_object_terms( $id, $age, 'wt_age' );
			update_post_meta( $id, '_wt_series', 'abtuvi' );
			update_post_meta( $id, '_wt_free', true );
			update_post_meta( $id, '_wt_coming_soon', ! empty( $e['coming_soon'] ) );
			if ( ! empty( $e['video'] ) ) {
				update_post_meta( $id, '_wt_video', $e['video'] );
			}
		}
	}

	// Printable slots: one free page per age, the rest for members. PDFs are attached later.
	foreach ( $ages as $slug => $a ) {
		$titles = array_merge( $a['coloring'], $a['learning'] );
		foreach ( $titles as $n => $title ) {
			$pslug = sanitize_title( $title . '-' . $slug );
			if ( get_page_by_path( $pslug, OBJECT, 'wt_printable' ) ) {
				continue;
			}
			$id = wp_insert_post( array( 'post_type' => 'wt_printable', 'post_status' => 'publish', 'post_name' => $pslug, 'post_title' => $title, 'menu_order' => $n ) );
			wp_set_object_terms( $id, $slug, 'wt_age' );
			update_post_meta( $id, '_wt_free', 0 === $n );
		}
	}

	$notes = array( 'Seeded age groups, pages, gear lists, Abtuvi episodes and printable slots.' );
	if ( $with_levels ) {
		$notes[] = wt_seed_levels();
	}
	wt_protect_upload_dir();
	flush_rewrite_rules();
	update_option( 'wt_seeded', gmdate( 'c' ), false );
	return $notes;
}

/** Adds the Monthly and Yearly levels in Paid Memberships Pro if none exist yet. */
function wt_seed_levels() {
	global $wpdb;
	if ( empty( $wpdb->pmpro_membership_levels ) ) {
		return 'Paid Memberships Pro is not active, so no levels were added.';
	}
	$have = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->pmpro_membership_levels}" ); // phpcs:ignore WordPress.DB
	if ( $have ) {
		return 'Membership levels already exist; left as they are.';
	}
	$plans = array(
		array( 'Monthly', 4.99, 'Month' ),
		array( 'Yearly', 47.00, 'Year' ),
	);
	$ids = array();
	foreach ( $plans as $p ) {
		$wpdb->insert( $wpdb->pmpro_membership_levels, array( // phpcs:ignore WordPress.DB
			'name'              => $p[0],
			'description'       => 'Kids Corner: every cartoon, printable and game for all ages. New content every month.',
			'confirmation'      => '',
			'initial_payment'   => 0,
			'billing_amount'    => $p[1],
			'cycle_number'      => 1,
			'cycle_period'      => $p[2],
			'billing_limit'     => 0,
			'trial_amount'      => 0,
			'trial_limit'       => 0,
			'allow_signups'     => 1,
			'expiration_number' => 0,
			'expiration_period' => '',
		) );
		$ids[] = (int) $wpdb->insert_id;
	}
	$opts                  = get_option( 'wt_settings', array() );
	$opts['member_levels'] = implode( ',', $ids );
	update_option( 'wt_settings', $opts );
	return 'Added levels ' . implode( ', ', $ids ) . '. The 3-day delay before the first charge is set in the trial add-on; see the README.';
}
