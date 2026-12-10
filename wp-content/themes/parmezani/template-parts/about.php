<?php
/**
 * About section.
 *
 * @package Parmezani
 */

$defaults         = parmezani_home_defaults()['about'];
$about            = parmezani_group_field( 'home_about', $defaults );
$heading          = parmezani_text_value( $about['heading'] ?? '', $defaults['heading'] );
$heading_lines    = preg_split( '/\R/', trim( $heading ), 2 );
$heading_emphasis = trim( $heading_lines[1] ?? '' );
?>
<section class="about section-pad" id="about" aria-labelledby="about-title">
	<h2 class="about__title" id="about-title" data-reveal>
		<?php echo esc_html( $heading_lines[0] ); ?>
		<?php if ( '' !== $heading_emphasis ) : ?>
			<em><?php echo esc_html( $heading_emphasis ); ?></em>
		<?php endif; ?>
	</h2>
	<div class="about__grid">
		<div class="about__copy" data-reveal>
			<?php foreach ( parmezani_rows_value( $about['paragraphs'] ?? array(), $defaults['paragraphs'] ) as $paragraph ) : ?>
				<p><?php echo esc_html( parmezani_text_value( $paragraph['text'] ?? '' ) ); ?></p>
			<?php endforeach; ?>
		</div>
		<?php get_template_part( 'template-parts/capabilities' ); ?>
	</div>
</section>
