<?php
/**
 * Taxonomy definitions for umtd-plugin.
 *
 * Consumed by umtd_register_taxonomies() in umtd-plugin.php, which applies the
 * umtd_taxonomies filter before registration. All keys are used directly for
 * registration — there are no passthrough keys; the config is the complete definition.
 *
 * @package umtd-plugin
 * @see umtd-plugin.php umtd_register_taxonomies()
 */

return array(

	'umtd_work_type' => array(
		'enabled'      => true,
		'plural'       => 'Work Types',
		'singular'     => 'Work Type',
		'hierarchical' => true,
		'post_types'   => array( 'umtd_works' ),
		'capabilities' => array(
		    'manage_terms' => 'manage_options',
		    'edit_terms'   => 'manage_options',
		    'delete_terms' => 'manage_options',
		    'assign_terms' => 'edit_posts',
		),
	),

	'umtd_event_type' => array(
		'enabled'      => true,
		'plural'       => 'Event Types',
		'singular'     => 'Event Type',
		'hierarchical' => true,
		'post_types'   => array( 'umtd_events' ),
		'capabilities' => array(
		    'manage_terms' => 'manage_options',
		    'edit_terms'   => 'manage_options',
		    'delete_terms' => 'manage_options',
		    'assign_terms' => 'edit_posts',
		),
	),

	'umtd_medium' => array(
	    'enabled'      => true,
	    'plural'       => 'Mediums',
	    'singular'     => 'Medium',
	    'hierarchical' => false,
	    'post_types'   => array( 'umtd_works' ),
		'capabilities' => array(
		    'manage_terms' => 'manage_options',
		    'edit_terms'   => 'manage_options',
		    'delete_terms' => 'manage_options',
		    'assign_terms' => 'edit_posts',
		),
	),

	// Subjects: a controlled, nested vocabulary seeded by the client plugin
	// (e.g. LCSH, with the authority ID as term meta). Editors assign terms;
	// only admins add or change them, so the vocabulary stays controlled.
	'umtd_subject' => array(
		'enabled'      => true,
		'plural'       => 'Subjects',
		'singular'     => 'Subject',
		'hierarchical' => true,
		'post_types'   => array( 'umtd_works' ),
		'capabilities' => array(
		    'manage_terms' => 'manage_options',
		    'edit_terms'   => 'manage_options',
		    'delete_terms' => 'manage_options',
		    'assign_terms' => 'edit_posts',
		),
	),
);
