<?php
/**
 * The template for displaying single-outcomes header
*/
$regions        = get_the_term_list( $post->ID, 'regions', '', ', ');
$categories     = get_the_term_list( $post->ID, 'category', '', ', ');
$initiatives    = get_the_term_list( $post->ID, 'initiatives', '', ', ');
?>
<div class="outcomets-post-header">
  <div class="container">
    <h1 class="title"><?php echo get_the_title( $post->ID ); ?></h1>
    <div class="post-meta">
      <span><strong>Publication</strong></span>
      <?php if( !empty( $categories ) ):?>
        <span class="dot"></span>
        <span class="categories"><?php echo $categories; ?></span>
      <?php endif;?>
      <?php if( !empty( $regions ) ):?>
        <span class="dot"></span>
        <span class="tax-regions"><strong>Region:</strong> <?php echo $regions; ?></span>
      <?php endif;?>
      <?php if( !empty( $initiatives ) ):?>
        <span class="dot"></span>
        <span class="tax-initiatives"><strong>Initiative:</strong> <?php echo $initiatives; ?></span>
      <?php endif;?>
    </div>
  </div>
</div>
