<?php
/**
 * Block rendering and visibility management
 *
 * @package SIMPBLV
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handles block-related functionality for visibility
 */
class SIMPBLV_Blocks {

	/**
	 * Initialize hooks
	 */
	public static function init() {
		add_filter( 'render_block', array( __CLASS__, 'add_visibility_classes' ), 10, 2 );
	}

	/**
	 * Add visibility CSS classes to blocks that have hide attributes set
	 *
	 * @param string $block_content Block HTML content.
	 * @param array  $block         Block data.
	 * @return string Modified block content.
	 */
	public static function add_visibility_classes( $block_content, $block ) {
		if ( empty( $block['attrs'] ) ) {
			return $block_content;
		}

		$hide_mobile        = ! empty( $block['attrs']['hideOnMobile'] );
		$hide_tablet        = ! empty( $block['attrs']['hideOnTablet'] );
		$hide_laptop        = ! empty( $block['attrs']['hideOnLaptop'] );
		$hide_desktop       = ! empty( $block['attrs']['hideOnDesktop'] );
		$hide_content_width = ! empty( $block['attrs']['hideOnContentWidth'] );
		$hide_wide_width    = ! empty( $block['attrs']['hideOnWideWidth'] );

		if ( ! $hide_mobile && ! $hide_tablet && ! $hide_laptop && ! $hide_desktop && ! $hide_content_width && ! $hide_wide_width ) {
			return $block_content;
		}

		if ( empty( trim( $block_content ) ) ) {
			return $block_content;
		}

		$classes = array();
		if ( $hide_mobile ) {
			$classes[] = 'sblv-hide-mobile';
		}
		if ( $hide_tablet ) {
			$classes[] = 'sblv-hide-tablet';
		}
		if ( $hide_laptop ) {
			$classes[] = 'sblv-hide-laptop';
		}
		if ( $hide_desktop ) {
			$classes[] = 'sblv-hide-desktop';
		}
		if ( $hide_content_width ) {
			$classes[] = 'sblv-hide-content-width';
		}
		if ( $hide_wide_width ) {
			$classes[] = 'sblv-hide-wide-width';
		}

		$processor = new WP_HTML_Tag_Processor( $block_content );
		if ( ! $processor->next_tag() ) {
			return $block_content;
		}

		foreach ( $classes as $class ) {
			$processor->add_class( $class );
		}

		return $processor->get_updated_html();
	}
}
