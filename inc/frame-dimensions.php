<?php

function getFrameDimensions() {
    global $product;
    $frame_width = $product->get_attribute( 'pa_frame-width' );
    $temple_lenght = $product->get_attribute( 'pa_temple-length' );
    $lens_width = $product->get_attribute( 'pa_lens-width' );
    $bridge_width = $product->get_attribute( 'pa_bridge-width' );
    $lens_height = $product->get_attribute( 'pa_lens-height' );


?>
<div class="frame_dimensions_wrapper">
    <h3>Frame Dimensions</h3>
    <div class="frame_dimensions">
        <div class="frame_width">
            <div class="image">
                <img src="<?php echo get_stylesheet_directory_uri()?>/images/frame-dimensions/Frame_Width.svg" alt="">
            </div>
            <div class="content"><span>Frame Width</span><?php echo $frame_width; ?></div>
        </div>
        <div class="temple_lenght">
            <div class="image">
                <img src="<?php echo get_stylesheet_directory_uri()?>/images/frame-dimensions/Temple_Lenght.svg" alt="">
            </div>
            <div class="content"><span>Temple Length</span><?php echo $temple_lenght; ?></div>
        </div>
        <div class="lens_width">
            <div class="image">
                <img src="<?php echo get_stylesheet_directory_uri()?>/images/frame-dimensions/Lens_Width.svg" alt="">
            </div>
            <div class="content"><span>Lens Width</span><?php echo $lens_width; ?></div>
        </div>
        <div class="lens_height">
            <div class="image">
                <img src="<?php echo get_stylesheet_directory_uri()?>/images/frame-dimensions/Lens_Height.svg" alt="">
            </div>
            <div class="content"><span>Lens Height</span><?php echo $lens_height; ?></div>
        </div>
        <div class="bridge_width">
            <div class="image">
                <img src="<?php echo get_stylesheet_directory_uri()?>/images/frame-dimensions/Bridge_Width.svg" alt="">
            </div>
            <div class="content"><span>Bridge Width</span><?php echo $bridge_width; ?></div>
        </div>
    </div>
</div>
<?php
}
