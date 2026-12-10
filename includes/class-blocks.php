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
		add_filter( 'register_block_type_args', array( __CLASS__, 'register_visibility_attributes' ) );
	}

	/**
	 * Declare the visibility attributes on the server for every block type
	 *
	 * The editor script adds these attributes to every block. Blocks previewed
	 * through the block renderer REST endpoint (ServerSideRender) send them back
	 * to the server, which rejects any attribute the block type does not declare.
	 * Declaring them here keeps those previews working.
	 *
	 * No default is set on purpose: with one, WordPress would add the six
	 * attributes to every dynamic block's render callback on the front end.
	 * The editor script already provides the default.
	 *
	 * @param array $args Block type arguments.
	 * @return array Block type arguments with the visibility attributes.
	 */
	public static function register_visibility_attributes( $args ) {
		$attributes = ( isset( $args['attributes'] ) && is_array( $args['attributes'] ) ) ? $args['attributes'] : array();

		foreach ( array( 'hideOnMobile', 'hideOnTablet', 'hideOnLaptop', 'hideOnDesktop', 'hideOnContentWidth', 'hideOnWideWidth' ) as $name ) {
			if ( ! isset( $attributes[ $name ] ) ) {
				$attributes[ $name ] = array(
					'type' => 'boolean',
				);
			}
		}

		$args['attributes'] = $attributes;

		return $args;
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

		$class_string = implode( ' ', $classes );

		$block_content = preg_replace_callback(
			'/^(<[a-z][a-z0-9]*)((?:\s+[^>]*)?)(>)/i',
			function ( $matches ) use ( $class_string ) {
				$tag        = $matches[1];
				$attributes = $matches[2];
				$close      = $matches[3];

				if ( preg_match( '/class=["\']([^"\']*)["\']/', $attributes ) ) {
					$attributes = preg_replace(
						'/class=["\']([^"\']*)["\']/',
						'class="$1 ' . $class_string . '"',
						$attributes
					);
				} else {
					$attributes .= ' class="' . $class_string . '"';
				}

				return $tag . $attributes . $close;
			},
			$block_content,
			1
		);

		return $block_content;
	}
}
