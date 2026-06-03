<?php 
 $taxonomy_name = 'company-news';
$terms = get_the_terms( get_the_ID(), $taxonomy_name );
$term_list = wp_list_pluck( $terms, 'slug' );
$query = array(
    'post_type' => 'recent-news',     //Related Post
    'post_status' => 'publish',
    'orderby' => 'date',
    'order' => 'desc',
    'post__not_in' => array( get_the_ID() ),
    'posts_per_page' => 3,
    'tax_query' => array(
		array(
			'taxonomy' => $taxonomy_name,
			'field' => 'slug',
			'terms' => $term_list
		)
	)                 
); 
$allpost = new WP_Query($query); 
$count_allpost = $allpost->post_count;         
?>
<?php if ( $allpost->have_posts() ) {  ?>
<section class="related-posts-section overflow-hidden max-w-full relative padding-large">
  <div class="container mx-auto ">    
      <div class="w-full text-center">
                <h2 class="text-ah-midnight mb-[40px]">Recommended Articles</h23>
       </div>  
       <div class="w-full">
       <div id="posts-container" class="relative z-[2] flex flex-col flex-wrap md:flex-row md:-mx-4 gap-y-[32px]" data-aos="fade-up"> 
            <?php while($allpost->have_posts()) : $allpost->the_post();  ?>            
                   <div class="post-item w-full md:w-1/2 lg:w-1/3 md:px-5 mt-4 shape-post">
                         <div class="w-full h-full flex flex-col group relative">                                 
                                <div class="overflow-hidden post-image flex w-full relative z-[1] h-[15em] sm:h-[20em] md:h-[200px] 2xl:h-[225px]">
                                    <a href="<?php the_permalink(); ?>" aria-label="<?php the_title(); ?>" title="<?php the_title(); ?>" tabindex="0" class="w-full block h-[15em] sm:h-[20em] md:h-[200px] 2xl:h-[225px]"><?php the_post_thumbnail('full'); ?> </a>
                                </div>                                                   
                            <div class="post-content bg-ah-light-blue-tint flex-grow p-[40px] flex flex-col">                               
                                <h4 class="post-title text-ah-midnight hover:text-ah-dark-blue"><a href="<?php the_permalink(); ?>" aria-label="<?php the_title(); ?>" title="<?php the_title(); ?>" tabindex="0"><?php the_title(); ?></a></h4>
                            </div>  
                         </div>   
                    </div>
                <?php endwhile; ?>      
            </div>        
        
        </div>  
    </div>    
</section>
<?php  wp_reset_postdata(); } ?> 
