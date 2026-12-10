<?php
/**
 * Homepage content defaults and helpers.
 *
 * @package Parmezani
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function parmezani_home_defaults(): array {
	return array(
		'hero'              => array(
			'heading'                => 'High-end websites for brands with places, stories,',
			'heading_emphasis'       => 'and guests to win over.',
			'intro'                  => 'I\'m Gui Parmezani, a front-end developer building polished WordPress and Next.js sites for hospitality, residential, lifestyle, entertainment, and service brands, with sharp execution, AI-accelerated workflows, faithful design translation, and clean systems behind the scenes.',
			'primary_button_label'   => 'View projects',
			'primary_button_url'     => '#work',
			'secondary_button_label' => 'Let\'s talk',
			'secondary_button_url'   => '#contact',
			'card_one_image'         => 'assets/images/projects/screenshots/camel-club-screenshot.jpg',
			'card_two_image'         => 'assets/images/projects/screenshots/manchester-screenshot.jpg',
			'card_three_image'       => 'assets/images/projects/screenshots/soap-screenshot.jpg',
		),
		'marquee_items'     => array(
			array( 'text' => 'WordPress' ),
			array( 'text' => 'Next.js' ),
			array( 'text' => 'GSAP Motion' ),
			array( 'text' => 'ACF Systems' ),
			array( 'text' => 'AI-Assisted Workflow' ),
			array( 'text' => 'Responsive UI' ),
			array( 'text' => 'Performance' ),
			array( 'text' => 'Design Fidelity' ),
		),
		'about'             => array(
			'heading'    => "How I build\nwebsites and software.",
			'paragraphs' => array(
				array( 'text' => 'You’ll work directly with me from the first conversation through launch. I’ll share working builds early so you can give feedback while changes are still easy, and I’ll flag anything that could affect scope or timing. At handoff, your team gets the code and documentation to maintain the project and make updates.' ),
			),
		),
		'capabilities'      => array(
			'items' => array(
				array(
					'text'        => 'Start with the task',
					'description' => 'I map what people need to do, whether they\'re booking a room, publishing a listing, or managing a lead.',
				),
				array(
					'text'        => 'Build one flow end to end',
					'description' => 'I connect the interface and the data early so I can try the whole flow before adding more features.',
				),
				array(
					'text'        => 'Test what can go wrong',
					'description' => 'I check small screens, empty states, and failed requests before handing the work over.',
				),
				array(
					'text'        => 'Make the handoff easy',
					'description' => 'I set up content controls for editors and document how to run and maintain the project.',
				),
			),
		),
		'contact'           => array(
			'image'     => 'assets/images/projects/screenshots/albatross-screenshot.jpg',
			'image_alt' => 'Hotel Albatross 1881 website screenshot',
			'heading'   => 'Need a polished site built right? Let\'s talk about the next launch.',
			'links'     => array(
				array(
					'label'   => 'guilhermepzn@gmail.com',
					'url'     => 'mailto:guilhermepzn@gmail.com',
					'new_tab' => false,
				),
				array(
					'label'   => 'github.com/guiparmezani',
					'url'     => 'https://github.com/guiparmezani',
					'new_tab' => true,
				),
				array(
					'label'   => 'LinkedIn',
					'url'     => 'https://www.linkedin.com/',
					'new_tab' => true,
				),
			),
		),
		'footer'            => array(
			'left_text'  => 'Guilherme Parmezani',
			'right_text' => 'Portfolio / 2026',
		),
	);
}

function parmezani_is_empty_acf_value( mixed $value ): bool {
	return null === $value || false === $value || '' === $value || array() === $value;
}

function parmezani_home_field( string $field_name, mixed $fallback = null, ?int $post_id = null ): mixed {
	if ( function_exists( 'get_field' ) ) {
		$value = get_field( $field_name, $post_id ?: get_queried_object_id() );

		if ( ! parmezani_is_empty_acf_value( $value ) ) {
			return $value;
		}
	}

	return $fallback;
}

function parmezani_group_field( string $field_name, array $fallback = array() ): array {
	$value = parmezani_home_field( $field_name, $fallback );

	if ( ! is_array( $value ) ) {
		return $fallback;
	}

	$group = $fallback;

	foreach ( $value as $key => $field_value ) {
		if ( ! parmezani_is_empty_acf_value( $field_value ) ) {
			$group[ $key ] = $field_value;
		}
	}

	return $group;
}

function parmezani_text_value( mixed $value, string $fallback = '' ): string {
	return is_scalar( $value ) && '' !== trim( (string) $value ) ? (string) $value : $fallback;
}

function parmezani_rows_value( mixed $value, array $fallback = array() ): array {
	return is_array( $value ) && array() !== $value ? $value : $fallback;
}

function parmezani_image_data( mixed $image, string $fallback_path = '', string $fallback_alt = '' ): array {
	$src = $fallback_path ? get_theme_file_uri( $fallback_path ) : '';
	$alt = $fallback_alt;

	if ( is_array( $image ) ) {
		$src = ! empty( $image['url'] ) ? $image['url'] : $src;
		$alt = ! empty( $image['alt'] ) ? $image['alt'] : $alt;
	} elseif ( is_numeric( $image ) ) {
		$attachment_src = wp_get_attachment_image_url( (int) $image, 'full' );
		$attachment_alt = get_post_meta( (int) $image, '_wp_attachment_image_alt', true );
		$src            = $attachment_src ?: $src;
		$alt            = $attachment_alt ?: $alt;
	} elseif ( is_string( $image ) && '' !== $image ) {
		$src = str_starts_with( $image, 'http' ) ? $image : get_theme_file_uri( $image );
	}

	return array(
		'src' => $src,
		'alt' => $alt,
	);
}
