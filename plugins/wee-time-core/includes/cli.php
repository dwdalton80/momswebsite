<?php
/**
 * WP-CLI commands for setting up a fresh staging site.
 *
 *   wp weetime seed                  Age groups, pages, gear lists, Abtuvi episodes, printable slots.
 *   wp weetime seed --levels         Also adds the Monthly and Yearly levels in Paid Memberships Pro
 *                                    (local data only: no payment gateway is touched).
 *   wp weetime attach <post> <file>  Copies a PDF or MP4 into the protected folder for a kids item.
 *   wp weetime remind [--now=<ts>]   Runs the trial reminder check once.
 */

defined( 'ABSPATH' ) || exit;

class WT_CLI {

	/**
	 * Seed a fresh site with the content structure from the preview.
	 *
	 * [--levels]
	 * : Also create the Monthly and Yearly membership levels in Paid Memberships Pro.
	 */
	public function seed( $args, $assoc ) {
		foreach ( wt_seed( ! empty( $assoc['levels'] ) ) as $note ) {
			WP_CLI::log( $note );
		}
		WP_CLI::success( 'Done.' );
	}

	/**
	 * Copy a PDF or MP4 into the protected folder for a kids item.
	 *
	 * <post>
	 * : The kids item's id.
	 *
	 * <file>
	 * : Path to the PDF or MP4.
	 */
	public function attach( $args ) {
		list( $post_id, $file ) = $args;
		$post = get_post( (int) $post_id );
		if ( ! $post || ! in_array( $post->post_type, wt_kids_post_types(), true ) || ! is_file( $file ) ) {
			WP_CLI::error( 'Need a kids item id and a file that exists.' );
		}
		$ext  = strtolower( pathinfo( $file, PATHINFO_EXTENSION ) );
		$want = 'wt_episode' === $post->post_type ? 'mp4' : 'pdf';
		if ( $ext !== $want ) {
			WP_CLI::error( "This item takes a .$want file." );
		}
		wt_protect_upload_dir();
		$name = wp_unique_filename( wt_protected_dir(), sanitize_file_name( wp_basename( $file ) ) );
		copy( $file, wt_protected_dir() . '/' . $name );
		update_post_meta( $post->ID, 'wt_episode' === $post->post_type ? '_wt_video' : '_wt_file', $name );
		WP_CLI::success( "Attached $name to {$post->post_title}." );
	}

	/**
	 * Run the trial reminder check once.
	 *
	 * [--now=<timestamp>]
	 * : Pretend the current time is this Unix timestamp.
	 */
	public function remind( $args, $assoc ) {
		$sent = wt_send_trial_reminders( isset( $assoc['now'] ) ? (int) $assoc['now'] : null );
		WP_CLI::success( "Sent $sent reminder(s)." );
	}
}

WP_CLI::add_command( 'weetime', 'WT_CLI' );
