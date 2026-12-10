<?php
/**
 * Workflow list for the About section.
 *
 * @package Parmezani
 */

$defaults     = parmezani_home_defaults();
$capabilities = parmezani_group_field( 'home_capabilities', $defaults['capabilities'] );
$description_fallbacks = array(
	'design-to-code implementation'    => 'Faithful translation of ambitious creative direction into responsive, production-ready UI.',
	'theme development'                => 'Custom templates, structured components, and durable front-end systems for brand sites.',
	'wordpress theme development'      => 'Custom templates, structured components, and durable front-end systems for brand sites.',
	'acf content architecture'         => 'Flexible editing models that keep polished pages manageable after launch.',
	'ai-assisted development workflow' => 'Modern coding tools used with senior review to speed builds and sharpen execution.',
	'gsap motion systems'              => 'Purposeful reveal, scroll, and interaction details that make pages feel premium.',
	'gsap motion'                      => 'Purposeful reveal, scroll, and interaction details that make pages feel premium.',
	'performance and maintainability'  => 'Responsive testing, tuning passes, and handoff details built for real content teams.',
	'performance tuning'               => 'Responsive testing, tuning passes, and handoff details built for real content teams.',
	'cms handoff and maintainability'  => 'Responsive testing, tuning passes, and handoff details built for real content teams.',
);
?>
<ul class="about__workflow" data-reveal>
	<?php foreach ( parmezani_rows_value( $capabilities['items'] ?? array(), $defaults['capabilities']['items'] ) as $item ) : ?>
		<?php
		$title       = parmezani_text_value( $item['text'] ?? '' );
		$description = parmezani_text_value( $item['description'] ?? '', $description_fallbacks[ strtolower( $title ) ] ?? '' );
		if ( '' === $title && '' === $description ) {
			continue;
		}
		?>
		<li>
			<?php if ( '' !== $title ) : ?>
				<strong><?php echo esc_html( $title ); ?></strong>
			<?php endif; ?>
			<?php if ( '' !== $description ) : ?>
				<p><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>
