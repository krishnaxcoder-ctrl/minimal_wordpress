<?php
return array(
	'name' => esc_html__( 'Help', 'lafeminite' ),
	'auto' => true,
	'config' => array(

		array(
			'name' => esc_html__( 'Help', 'lafeminite' ),
			'type' => 'title',
			'desc' => '',
		),

		array(
			'name' => esc_html__( 'Help', 'lafeminite' ),
			'type' => 'start',
			'nosave' => true,
		),
//----
		array(
			'type' => 'docs',
		),

			array(
				'type' => 'end',
			),
	),
);
