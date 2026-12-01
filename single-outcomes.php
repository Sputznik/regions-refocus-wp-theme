<?php
/**
 * The template for displaying all single posts in CPT outcomes
*/
get_header();
?>
<div class="rgnrfs-single-outcomes">
  <?php
    if( have_posts() ) : while( have_posts() ) : the_post();
    $resource_url   = get_post_meta( $post->ID, 'rgnrfs_resource_url', true );
    $resource_type  = get_post_meta( $post->ID, 'rgnrfs_resource_type', true );
  ?>
    <div class="bg-top-terrain"></div>
    <?php get_template_part('partials/outcomes/post-header'); ?>
    <div class="container layout-wrap">
      <div class="col-left">
        <div class="entry-content rgnrfs-link-color">
          <?php the_content(); ?>
        </div>
        <?php if( !empty( $resource_url ) && !empty( $resource_type ) ): ?>
          <div class="resource-url rgnrfs-link-color">
            <a href="<?php echo $resource_url; ?>" target="_blank" rel="noopener noreferrer" class="font-calibre">
              <?php echo RGNRFS_OUTCOMES_CPT::get_resource_action_text( $resource_type ); ?>
            </a>
          </div>
        <?php endif; ?>
      </div>
      <div class="col-right">
        <?php get_template_part('partials/outcomes/post-featured-img'); ?>
      </div>
    </div>
  <?php endwhile; endif; ?>
</div>
<?php get_footer(); ?>
