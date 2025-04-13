<?php
/**
 * Helper functions for the plugin.
 */

namespace FSFW;

function get_video_aspect_ratios() {
	return array(
		'one-one'      => __( '1:1 (Default)', 'rsfvw' ),
		'three-two'    => __( '3:2', 'rsfvw' ),
		'four-three'   => __( '4:3', 'rsfvw' ),
		'sixteen-nine' => __( '16:9', 'rsfvw' ),
	);
}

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
