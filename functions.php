<?php
function school_enqueues() {

   //Load normalize.css on the front-end
   wp_enqueue_style( 
	'school-normalize', 
	'https://unpkg.com/@csstools/normalize.css', 
	array(), 
	'12.1.0'
    );

	// Load style.css on the front-end
	// Parameters: Unique handle, Source, Dependencies, Version number, Media
	wp_enqueue_style( 
		'school-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' ),
		'all'
	);

// 	wp_enqueue_script(
// 		'mindset-scroll-to-top', 
// 		get_theme_file_uri( 'assets/js/scroll-to-top.js' ), 
// 		array(), 
// 		wp_get_theme()->get( 'Version' ), 
// 		array( 'strategy' => 'defer' ) 
// );

// if(is_page(15)){
// 	wp_enqueue_script(
// 		'mindset-contact-scripts', 
// 		get_theme_file_uri( 'assets/js/contact.js' ), 
// 		array('mindset-scroll-to-top'), //dependency declared here
// 		wp_get_theme()->get( 'Version' ), 
// 		array( 'strategy' => 'defer' ) 
// );
// }

// lightbox gallery
if ( is_front_page() ) {
	wp_enqueue_style(
		'school-lightgallery',
		'https://cdn.jsdelivr.net/npm/lightgallery@2.8.3/css/lightgallery-bundle.min.css',
		array(),
		'2.8.3'
	);

	wp_enqueue_script(
		'school-lightgallery',
		'https://cdn.jsdelivr.net/npm/lightgallery@2.8.3/lightgallery.umd.min.js',
		array(),
		'2.8.3',
		array( 'strategy' => 'defer' )
	);

	wp_enqueue_script(
		'school-lightgallery-thumbnail',
		'https://cdn.jsdelivr.net/npm/lightgallery@2.8.3/plugins/thumbnail/lg-thumbnail.umd.min.js',
		array( 'school-lightgallery' ),
		'2.8.3',
		array( 'strategy' => 'defer' )
	);

	wp_enqueue_script(
		'school-lightbox-settings',
		get_theme_file_uri( 'assets/js/lightbox-settings.js' ),
		array( 'school-lightgallery', 'school-lightgallery-thumbnail' ),
		wp_get_theme()->get( 'Version' ),
		array( 'strategy' => 'defer' )
	);
}

}
add_action( 'wp_enqueue_scripts', 'school_enqueues' );

//Load style.css in the back-end (block editor)
function school_setup() {
	add_editor_style( get_stylesheet_uri() );

// Crop images to 400px by 500px
add_image_size( '400x500', 400, 500, true );

// Crop images to 200px by 250px
add_image_size( '200x250', 200, 250, true );

add_image_size( '400x200', 400, 200, true );
add_image_size( '800x400', 800, 400, true );

}
//loading style.css in the back-end 
add_action( 'after_setup_theme', 'school_setup' );

// Make custom sizes selectable from WordPress admin.
function school_add_custom_image_sizes( $size_names ) {
	$new_sizes = array(
		'400x500' => __( '400x500', 'school-theme' ),
		'200x250' => __( '200x250', 'school-theme' ),

		'400x200' => __( '400x200', 'school-theme' ),
		'800x400' => __( '800x400', 'school-theme' ),
	);
	return array_merge( $size_names, $new_sizes );
}
add_filter( 'image_size_names_choose', 'school_add_custom_image_sizes' );

// Load custom blocks.
require get_theme_file_path() . '/school-blocks/school-blocks.php';

/**
* Custom Post Types & Custom Taxonomies - If you pay attention, the get-theme-file-path() and get-template-directory() are two functions with different names, but their functionality is the same.
*/
require get_template_directory() . '/inc/post-types-taxonomies.php';

