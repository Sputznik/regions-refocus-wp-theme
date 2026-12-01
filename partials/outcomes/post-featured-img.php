<?php
/**
 * The template for displaying single-outcomes featured image
*/
$title          = get_the_title( $post->ID );
$feat_img_id    = get_post_thumbnail_id( $post->ID );
$thumbnail      = wp_get_attachment_image_src( $feat_img_id, 'full' );
$background_img = !empty( $thumbnail ) ? 'style="background-image:url('.$thumbnail[0].');"' : "";
$image_alt      = !empty( $feat_img_id ) ? get_post_meta( $feat_img_id, '_wp_attachment_image_alt', true ) : 'Placeholder featured image for article titled '.$title;
$image_label    = !empty( $image_alt ) ? $image_alt : 'Featured image for the article titled '.$title;

if( !empty( $feat_img_id ) ):
?>
  <div class="orbit-thumbnail-bg" tabindex="0" role="img" aria-label="<?php echo $image_label; ?>" <?php _e( $background_img ); ?>></div>
<?php endif;?>
