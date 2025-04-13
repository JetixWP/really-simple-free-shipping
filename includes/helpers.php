<?php
/**
 * Helper functions for the plugin.
 */

namespace FSFW;

/**
 * Get a list of allowed html elements.
 *
 * @return array Allowed html elements.
 */
function get_allowed_html() {
	return array(
		'video'  => array(
			'src'                  => array(),
			'style'                => array(),
			'loop'                 => array(),
			'muted'                => array(),
			'autopictureinpicture' => array(),
			'autoplay'             => array(),
			'controls'             => array(),
		),
		'input'  => array(
			'type'        => array(),
			'id'          => array(),
			'name'        => array(),
			'value'       => array(),
			'placeholder' => array(),
			'checked'     => array(),
		),
		'select' => array(
			'id'   => array(),
			'name' => array(),
		),
		'option' => array(
			'value'    => array(),
			'selected' => array(),
		),
		'label'  => array(
			'for' => array(),
		),
		'div'    => array(
			'class' => array(),
		),
		'a'      => array(
			'href'  => array(),
			'class' => array(),
			'style' => array(),
		),
		'p'      => array(),
		'span'   => array(),
		'br'     => array(),
		'i'      => array(),
		'strong' => array(),
		'style'  => array(),
	);
}
