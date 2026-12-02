<?php

/* Template Name: Home Page */

get_header();

if(have_posts()):
	while(have_posts()): the_post();
?>
<?php 
$background = get_field('main_background');
$color = get_field('main_text_color');
?>

<main style="background-image: url('<?php echo wp_get_attachment_image_url( $background, 'full' ); ?>');">
	<div class="container">
		<div class="home-main-content text-<?php echo $color;?>">
			<?php the_content();?>
		</div>
	</div>
</main>
<?php
	endwhile;
endif;

get_footer();
?>
