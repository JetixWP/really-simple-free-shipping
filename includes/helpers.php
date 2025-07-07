<?php
/**
 * Helper functions for the plugin.
 */

namespace FSFW;

/**
 * Get allowed HTML tags for progress text.
 *
 * @return array
 */
function get_allowed_html() {
	return array(
		'p' => array(
			'class' => true,
			'style' => true,
		),
		'span' => array(
			'class' => true,
		),
		'a' => array(
			'class' => true,
			'href' => true,
			'target' => true,
		),
		'img' => array(
			'src' => true,
			'alt' => true,
			'class' => true,
		),
		'br' => array(),
		'div' => array(
			'class' => true,
			'style' => true,
		),
		'style' => array(),
	);
}
