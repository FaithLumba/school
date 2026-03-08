<?php
// This file is generated. Do not modify it manually.
return array(
	'aos' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'school-blocks/aos',
		'version' => '0.1.0',
		'title' => 'AOS',
		'category' => 'design',
		'icon' => 'smiley',
		'description' => 'AOS animate on scroll functionality',
		'attributes' => array(
			'animation' => array(
				'type' => 'string',
				'default' => 'fade-up'
			)
		),
		'example' => array(
			
		),
		'supports' => array(
			'html' => false
		),
		'textdomain' => 'aos',
		'editorScript' => 'file:./index.js',
		'viewStyle' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js'
	)
);
