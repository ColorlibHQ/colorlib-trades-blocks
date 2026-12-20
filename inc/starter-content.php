<?php
/** Starter content generated from Unapp .dev/starter-kit/collection/colorlib-trades.txt. */
defined( 'ABSPATH' ) || exit;

function colorlib_trades_starter_briefs() {
	return array(
		'locksmith' => array(
			'key' => 'locksmith',
			'title' => __( 'Locksmith', 'colorlib-trades' ),
			'headline' => __( 'Locksmith services for home & business.', 'colorlib-trades' ),
			'summary' => __( 'Ask about access, replacement keys or a change of locks.', 'colorlib-trades' ),
			'cta' => __( 'Request a call', 'colorlib-trades' ),
			'heading' => __( 'At your door', 'colorlib-trades' ),
			'body' => __( 'We confirm permission and scope before work. You can review the labor charge and cost of any parts before agreeing to proceed.', 'colorlib-trades' ),
			'design' => 'poster',
			'colors' => 'colors-1-signature',
			'type' => 'type-1-heading',
			'items' => array(
				array( __( 'Lockouts', 'colorlib-trades' ), __( 'Ask for availability in your area.', 'colorlib-trades' ) ),
				array( __( 'Rekeying', 'colorlib-trades' ), __( 'Plan a change after moving in.', 'colorlib-trades' ) ),
				array( __( 'Access systems', 'colorlib-trades' ), __( 'Discuss a shared entrance with our team.', 'colorlib-trades' ) ),
			),
			'photos' => array(
				array( 'locksmith-hero-1.jpg', __( 'Keys in a lock', 'colorlib-trades' ) ),
				array( 'locksmith-chooseus-3.jpg', __( 'White door handle', 'colorlib-trades' ) ),
				array( 'locksmith-hero-3.jpg', __( 'Door lever', 'colorlib-trades' ) ),
				array( 'locksmith-chooseus-2.jpg', __( 'Keyhole', 'colorlib-trades' ) ),
				array( 'locksmith-callto-right.jpg', __( 'Workshop tools', 'colorlib-trades' ) ),
				array( 'locksmith-hero-2.jpg', __( 'Rack of keys', 'colorlib-trades' ) ),
			),
		),
		'plumber' => array(
			'key' => 'plumber',
			'title' => __( 'Plumber', 'colorlib-trades' ),
			'headline' => __( 'We’re your plumber.', 'colorlib-trades' ),
			'summary' => __( 'Dripping taps, blocked drains or no hot water? Get a clear price before work begins.', 'colorlib-trades' ),
			'cta' => __( 'Request a plumber', 'colorlib-trades' ),
			'heading' => __( 'Make the visit count', 'colorlib-trades' ),
			'body' => __( 'Let us know when someone can meet us and who approves work. We confirm the visit window and initial cost by phone.', 'colorlib-trades' ),
			'design' => 'split',
			'colors' => 'colors-2-signature',
			'type' => 'type-1-heading',
			'items' => array(
				array( __( 'Leak repairs', 'colorlib-trades' ), __( 'Arrange a visit for a leaking fixture.', 'colorlib-trades' ) ),
				array( __( 'Drain clearing', 'colorlib-trades' ), __( 'Describe the room and the affected drain.', 'colorlib-trades' ) ),
				array( __( 'Bathroom projects', 'colorlib-trades' ), __( 'Plan a survey with the installation team.', 'colorlib-trades' ) ),
			),
			'photos' => array(
				array( 'plumber-header-bg.jpg', __( 'Work beneath a sink', 'colorlib-trades' ) ),
				array( 'plumber-f1.jpg', __( 'Plumbing fitting', 'colorlib-trades' ) ),
				array( 'plumber-a2.jpg', __( 'Pipes and connections', 'colorlib-trades' ) ),
				array( 'plumber-a.jpg', __( 'Plumber examining a fitting', 'colorlib-trades' ) ),
				array( 'plumber-video-bg.jpg', __( 'Water supply valve', 'colorlib-trades' ) ),
				array( 'plumber-a2.jpg', __( 'Pipes and connections', 'colorlib-trades' ) ),
			),
		),
		'roofing' => array(
			'key' => 'roofing',
			'title' => __( 'Roofing', 'colorlib-trades' ),
			'headline' => __( 'Roofing built to last.', 'colorlib-trades' ),
			'summary' => __( 'Inspections and installations for homes, businesses and shared spaces.', 'colorlib-trades' ),
			'cta' => __( 'Request a survey', 'colorlib-trades' ),
			'heading' => __( 'From survey to handover', 'colorlib-trades' ),
			'body' => __( 'We document the existing covering and discuss finish options. You receive a scope of work and a proposed schedule to review.', 'colorlib-trades' ),
			'design' => 'grid',
			'colors' => 'colors-3-signature',
			'type' => 'type-1-heading',
			'items' => array(
				array( __( 'Homes', 'colorlib-trades' ), __( 'Tile and shingle projects.', 'colorlib-trades' ) ),
				array( __( 'Commercial roofs', 'colorlib-trades' ), __( 'Plan work around site access.', 'colorlib-trades' ) ),
				array( __( 'Skylights', 'colorlib-trades' ), __( 'Review the roof opening and finish.', 'colorlib-trades' ) ),
			),
			'photos' => array(
				array( 'roofing-bg-2.jpg', __( 'Installer beside a house', 'colorlib-trades' ) ),
				array( 'roofing-work-9.jpg', __( 'House', 'colorlib-trades' ) ),
				array( 'roofing-work-12.jpg', __( 'Metal roof', 'colorlib-trades' ) ),
				array( 'roofing-work-8.jpg', __( 'Skylight', 'colorlib-trades' ) ),
				array( 'roofing-image-2.jpg', __( 'Roofer at work', 'colorlib-trades' ) ),
				array( 'roofing-bg-1.jpg', __( 'Work on a roof', 'colorlib-trades' ) ),
			),
		),
	);
}

function colorlib_trades_starter_labels() {
	return array(
		'catalog' => __( 'Services', 'colorlib-trades' ),
		'story' => __( 'Our process', 'colorlib-trades' ),
		'contact' => __( 'Contact', 'colorlib-trades' ),
		'item' => __( 'Service', 'colorlib-trades' ),
		'notice' => __( 'Request a callback about your project. For urgent service, contact the team directly.', 'colorlib-trades' ),
		'form' => '[colorlib_trades_form type="quote" layout="stacked"]',
	);
}
