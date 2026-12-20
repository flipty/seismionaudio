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

<main>
	
	<section class="main-content text-<?php echo $color;?>" style="background-image: url('<?php echo wp_get_attachment_image_url( $background, 'full' ); ?>');">
		<div class="container">
			<div class="inner">
			<?php the_content();?>
			</div>
		</div>
	</section>

	<section class="secondary-content">
		<div class="secondary-inner">
			<div class="photo">
				<div class="slide">
					<?php while (have_rows('carousel_images')){  
					the_row();
					$image = get_sub_field('carousel_image');
					?>
					<div style="background-image:url('<?php echo wp_get_attachment_image_url( $image, 'full' ); ?>')"></div>
					<?php } ?>
				</div>
			</div>
			<div class="content">
				<div class="inner">
					<?php echo get_field('secondary_content');?>
				</div>
			</div>
		</div>
	</section>
	
	<section class="dealer">
		<div class="dealer-content container">
			<h2><em>FEEL THE DIFFERENCE</em>FIND A SEISMION DEALER</h2>
			<a href="/dealers">
				<em></em>
				<span>CLICK HERE</span>
			</a>
		</div>
	</section>

</main>

<?php
	endwhile;
endif;

get_footer();
?>
