<?php
function school_register_custom_post_types() {
    
// Register Student Custom Post Type
$labels = array(
    'name'                  => _x( 'Students', 'post type general name', 'school-theme' ),
    'singular_name'         => _x( 'Student', 'post type singular name', 'school-theme' ),
    'menu_name'             => _x( 'Students', 'admin menu', 'school-theme' ),
    'add_new'               => _x( 'Add New', 'student', 'school-theme' ),
    'add_new_item'          => __( 'Add New Student', 'school-theme' ),
    'new_item'              => __( 'New Student', 'school-theme' ),
    'edit_item'             => __( 'Edit Student', 'school-theme' ),
    'view_item'             => __( 'View Student', 'school-theme'  ),
    'all_items'             => __( 'All Student', 'school-theme' ),
    'search_items'          => __( 'Search Student', 'school-theme' ),
    'parent_item_colon'     => __( 'Parent Student:', 'school-theme' ),
    'not_found'             => __( 'No student found.', 'school-theme' ),
    'not_found_in_trash'    => __( 'No students found in Trash.', 'school-theme' ),
    'item_link'             => __( 'Student link.', 'school-theme' ),
    'item_link_description' => __( 'A link to a student.', 'school-theme' ),
);

$args = array(
    'labels'             => $labels,
    'public'             => true,
    'publicly_queryable' => true,
    'show_ui'            => true,
    'show_in_menu'       => true,
    'show_in_rest'       => true,
    'query_var'          => true,
    'rewrite'            => array( 'slug' => 'students' ),
    'capability_type'    => 'post',
    'has_archive'        => True,
    'hierarchical'       => false,
    'menu_position'      => 5,
    'menu_icon'          => 'dashicons-book',
    'supports'           => array( 'title', 'editor', 'thumbnail'),
    'template_lock'      => 'all',
    'template' => array(
        array( 
            'core/paragraph', 
            array(
                'placeholder' => 'Add Description...',
            )
        ),
        array( 
            'core/button', 
            array(
                'placeholder' => 'See My Profile...',
            )
        ),
    ),
);

register_post_type( 'fwd-student', $args );



// Register Staff Custom Post Type 
$labels = array(
    'name'                  => _x( 'Staff', 'post type general name', 'school-theme' ),
    'singular_name'         => _x( 'Staff Member', 'post type singular name', 'school-theme' ),
    'menu_name'             => _x( 'Staff', 'admin menu', 'school-theme' ),
    'add_new'               => _x( 'Add New', 'staff', 'school-theme' ),
    'add_new_item'          => __( 'Add New Staff Member', 'school-theme' ),
    'new_item'              => __( 'New Staff Member', 'school-theme' ),
    'edit_item'             => __( 'Edit Staff Member', 'school-theme' ),
    'view_item'             => __( 'View Staff Member', 'school-theme'  ),
    'all_items'             => __( 'All Staff Member', 'school-theme' ),
    'search_items'          => __( 'Search Staff Member', 'school-theme' ),
    'parent_item_colon'     => __( 'Parent Staff Member:', 'school-theme' ),
    'not_found'             => __( 'No staff found.', 'school-theme' ),
    'not_found_in_trash'    => __( 'No staff found in Trash.', 'school-theme' ),
    'item_link'             => __( 'Staff Member link.', 'school-theme' ),
    'item_link_description' => __( 'A link to a staff member.', 'school-theme' ),
);

$args = array(
    'labels'             => $labels,
    'public'             => true,
    'publicly_queryable' => true,
    'show_ui'            => true,
    'show_in_menu'       => true,
    'show_in_rest'       => true,
    'query_var'          => true,
    'rewrite'            => array( 'slug' => 'staff' ),
    'capability_type'    => 'post',
    'has_archive'        => false,
    'hierarchical'       => false,
    'menu_position'      => 6,
    'menu_icon'          => 'dashicons-groups',
    'supports'           => array( 'title', 'editor', 'thumbnail'),
    'template_lock'      => 'all',
    'template' => array(
        array( 
            'core/paragraph', 
            array(
                'placeholder' => 'Add Job Title...',
            )
        ),
        array( 
            'core/paragraph', 
            array(
                'placeholder' => 'Add Email Address...',
            )
        ),
    ),
);
register_post_type( 'fwd-staff', $args );

} 


add_action( 'init', 'school_register_custom_post_types' );

//Register Speciality (student) Taxonomy
function school_register_taxonomies() {
    $labels = array(
        'name'                  => _x( 'Specialities', 'taxonomy general name', 'school-theme' ),
        'singular_name'         => _x( 'Speciality', 'taxonomy singular name', 'school-theme' ),
        'search_items'          => __( 'Search Specialities', 'school-theme' ),
        'all_items'             => __( 'All Specialities', 'school-theme' ),
        'parent_item'           => __( 'Parent Speciality', 'school-theme' ),
        'parent_item_colon'     => __( 'Parent Speciality:', 'school-theme' ),
        'edit_item'             => __( 'Edit Speciality', 'school-theme' ),
        'view_item'             => __( 'View Speciality', 'school-theme' ),
        'update_item'           => __( 'Update Speciality', 'school-theme' ),
        'add_new_item'          => __( 'Add New Speciality', 'school-theme' ),
        'new_item_name'         => __( 'New Speciality Name', 'school-theme' ),
        'menu_name'             => __( 'Speciality', 'school-theme' ),
        'not_found'             => __( 'No specialities found.', 'school-theme' ),
        'no_terms'              => __( 'No specialities', 'school-theme' ),
        'items_list_navigation' => __( 'Specialities list navigation', 'school-theme' ),
        'items_list'            => __( 'Specialities list', 'school-theme' ),
        'item_link'             => __( 'Speciality Link', 'school-theme' ),
        'item_link_description' => __( 'A link to a speciality.', 'school-theme' ),
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_in_menu'      => true,
        'show_in_nav_menu'  => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'student-categories' ),
    );
    register_taxonomy( 'fwd-student-category', array( 'fwd-student' ), $args );


 // Register Staff Taxonomy
    $labels = array(
        'name'                  => _x( 'Staff Types', 'taxonomy general name', 'school-theme' ),
        'singular_name'         => _x( 'Staff Type', 'taxonomy singular name', 'school-theme' ),
        'search_items'          => __( 'Search Staff Types', 'school-theme' ),
        'all_items'             => __( 'All Staff Types', 'school-theme' ),
        'parent_item'           => __( 'Parent Staff Type', 'school-theme' ),
        'parent_item_colon'     => __( 'Parent Staff Type:', 'school-theme' ),
        'edit_item'             => __( 'Edit Staff Type', 'school-theme' ),
        'view_item'             => __( 'View Staff Type', 'school-theme' ),
        'update_item'           => __( 'Update Staff Type', 'school-theme' ),
        'add_new_item'          => __( 'Add New Staff Type', 'school-theme' ),
        'new_item_name'         => __( 'New Staff Type Name', 'school-theme' ),
        'menu_name'             => __( 'Staff Type', 'school-theme' ),
        'not_found'             => __( 'No Staff Types found.', 'school-theme' ),
        'no_terms'              => __( 'No Staff Types', 'school-theme' ),
        'items_list_navigation' => __( 'Staff Types list navigation', 'school-theme' ),
        'items_list'            => __( 'Staff Types list', 'school-theme' ),
        'item_link'             => __( 'Staff Type Link', 'school-theme' ),
        'item_link_description' => __( 'A link to a Staff Type.', 'school-theme' ),
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_in_menu'      => true,
        'show_in_nav_menu'  => true,
        'show_in_rest'      => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'staff-types' ),
        // 'capabilities'      => array (
        //     'manage_terms'  =>'do_not_allow',
        //     'edit_terms'  =>'do_not_allow',
        //     'delete_terms'  =>'do_not_allow',
        //     'assign_terms'  =>'edit_posts',
        // ),
    );
    register_taxonomy( 'fwd-staff-type', array( 'fwd-staff' ), $args );
}

add_action( 'init', 'school_register_taxonomies' );

//This function flushes rewrite rules on theme activation to ensure custom post types work correctly.
function school_rewrite_flush() {
    school_register_custom_post_types();
    school_register_taxonomies();
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'school_rewrite_flush' );

//change add title to add student name
function school_student_title_placeholder($title, $post) {
    if ($post->post_type === 'fwd-student') {
        return 'Add student name';
    }
    return $title;
}
add_filter('enter_title_here', 'school_student_title_placeholder', 10, 2);

//change add title to add staff name
function school_staff_title_placeholder($title, $post) {
    if ($post->post_type === 'fwd-staff') {
        return 'Add staff name';
    }
    return $title;
}
add_filter('enter_title_here', 'school_staff_title_placeholder', 10, 2);

