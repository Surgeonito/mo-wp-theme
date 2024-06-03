<?php


function layout_content($before)
{
    require_once 'inc/Mobile_Detect.php';
    $detect = new Mobile_Detect;
    $deviceType = ($detect->isMobile() ? ($detect->isTablet() ? 'tablet' : 'mobile') : 'desktop');
    //echo '$deviceType = '.$deviceType;
    $term = get_queried_object();

    if( $layout_sections =  get_field('content', $term) ):
        ?>

        <?php if($before == true){ ?>

            <style type="text/css">
            .fusion-button.button-1 .fusion-button-text, .fusion-button.button-1 i {color:#ffffff;}.fusion-button.button-1 {border-width:3px;border-color:#ffffff;}.fusion-button.button-1 .fusion-button-icon-divider{border-color:#ffffff;}.fusion-button.button-1:hover .fusion-button-text, .fusion-button.button-1:hover i,.fusion-button.button-1:focus .fusion-button-text, .fusion-button.button-1:focus i,.fusion-button.button-1:active .fusion-button-text, .fusion-button.button-1:active{color:#ffffff;}.fusion-button.button-1:hover, .fusion-button.button-1:focus, .fusion-button.button-1:active{border-width:3px;border-color:#ffffff;}.fusion-button.button-1:hover .fusion-button-icon-divider, .fusion-button.button-1:hover .fusion-button-icon-divider, .fusion-button.button-1:active .fusion-button-icon-divider{border-color:#ffffff;}.fusion-button.button-1{background: #427ed1;}.fusion-button.button-1:hover,.button-1:focus,.fusion-button.button-1:active{background: #86ade0;}.fusion-button.button-1{width:auto;}.fusion-text-para-margin p{margin-top:0px;margin-bottom:20px}

            #main { padding-left: 0; padding-right: 0; }
            #main > .fusion-row { max-width: 100%; }
            .archive #main .catalog-ordering { padding-right: 24px; }
            .catalog-ordering,
            .products,
            .woocommerce-pagination,
            .term-description { padding-left: 30px; padding-right: 30px; margin: 0 auto; }
            .woocommerce-pagination{ float: none; }
            .videoWrapper {
              position: relative;
              padding-bottom: 56.25%; /* 16:9 */
              height: 0;
            }
            .videoWrapper iframe {
              position: absolute;
              top: 0;
              left: 0;
              width: 100%;
              height: 100%;
            }

            </style>
        <?php } ?>

        <?php

        while ( have_rows('content', $term) ) : the_row();
            $get_row_layout	=	get_row_layout();

            if($get_row_layout == 'product_grid' && $before == true){
                break;
                exit;
            }

            switch($get_row_layout){
        	    case ('banner'):
                ?>
                    <?php
                    $visibile_on = get_sub_field('visibile_on', $term);
                    if($visibile_on == 'both' || $visibile_on == $deviceType){ ?>
                    	<section class="category__banner visibile_on_<?php the_sub_field('visibile_on', $term); ?>">
                            <?php $src = get_sub_field('image', $term); ?>
                            <img style="width:100%; max-width:1520px; margin:0 auto;" src="<?php echo $src; ?>" alt="">
                            <?php /*
                            <picture>
                                <?php if(check_webp_image_exists($src)){ ?>
                                    <source type="image/webp"
                                srcset="<?php echo convert_extension_to_webp($src); ?>"
                                />
                                <?php } ?>
                    		    <img style="width:100%; max-width:1520px; margin:0 auto;" src="<?php echo $src; ?>" alt="">
                            </picture>
                            */ ?>
                    	</section>
                    <?php } ?>

                <?php
            	break;
                case ('main_heading'):
                ?>
                <?php
                $visibile_on = get_sub_field('visibile_on', $term);
                if($visibile_on == 'both' || $visibile_on == $deviceType){ ?>
                    <section class="category__shop visibile_on_<?php the_sub_field('visibile_on'); ?>" style="margin-top:40px; margin-bottom:20px;">
                        <div class="fusion-layout-column fusion_builder_column fusion_builder_column_1_1  fusion-one-full fusion-column-first fusion-column-last fusion-column-no-min-height 1_1">
                            <div class="fusion-column-wrapper">
                                <div class="fusion-title title fusion-title-center fusion-title-size-one">
                                    <div class="title-sep-container title-sep-container-left">
                                        <div class="title-sep sep-single sep-solid"></div>
                                    </div>
                                    <?php
                                        $title = get_sub_field('title');
                                        $caption =  $title['caption'];
                                        $tag = (!empty($title['heading_style']) ? $title['heading_style']: 'h2');
                                    ?>
                                    <<?php echo $tag?> style="font-size: 36px; line-height: 40px; text-align: center;">
                                        <?php echo $caption; ?>
                                    </<?php echo $tag; ?>>
                                    <div class="title-sep-container title-sep-container-right">
                                        <div class="title-sep sep-single sep-solid"></div>
                                    </div>
                                </div>
                                <?php
                                    $subtitle = get_sub_field('subtitle');
                                    $caption =  $subtitle['caption'];
                                    $tag = (!empty($subtitle['heading_style']) ? $subtitle['heading_style']: 'h2');
                                ?>
                                <div class="fusion-text">
                                    <<?php echo $tag;?> style="font-size: 20px; line-height: 24px; letter-spacing: 3px; text-align: center;"><?php echo $caption; ?></<?php echo $tag;?>>
                                </div>
                                <div class="fusion-clearfix"></div>
                            </div>
                        </div>
                    </section>
                <?php } ?>


                <?php
                break;
                case ('category_collection'):
                ?>
                <?php
                $visibile_on = get_sub_field('visibile_on', $term);
                if($visibile_on == 'both' || $visibile_on == $deviceType){ ?>

                <section class="category__collection visibile_on_<?php the_sub_field('visibile_on'); ?>">
                    <div class="fusion-fullwidth fullwidth-box nonhundred-percent-fullwidth non-hundred-percent-height-scrolling" style="padding:40px 0 20px 0;">
                       <div class="fusion-builder-row fusion-row ">
                          <div class="fusion-layout-column fusion_builder_column fusion_builder_column_1_1  fusion-one-full fusion-column-first fusion-column-last fusion-column-no-min-height 1_1">
                             <div class="fusion-column-wrapper">
                                    <div class="fusion-title title fusion-title-center fusion-title-size-one" style="margin-top:0px;margin-bottom:5px;">
                                       <div class="title-sep-container title-sep-container-left">
                                          <div class="title-sep sep-single sep-solid"></div>
                                       </div>
                                       <?php
                                           $title = get_sub_field('title');
                                           $caption =  $title['caption'];
                                           $tag = (!empty($title['heading_style']) ? $title['heading_style']: 'h2');
                                       ?>
                                       <<?php echo $tag; ?> style="font-size: 36px; line-height: 40px; text-align: center;"><?php echo $caption; ?></<?php echo $tag; ?>>
                                       <div class="title-sep-container title-sep-container-right">
                                          <div class="title-sep sep-single sep-solid"></div>
                                       </div>
                                    </div>
                                    <div class="fusion-text">
                                        <?php
                                            $subtitle = get_sub_field('subtitle');
                                            $caption =  $subtitle['caption'];
                                            $tag = (!empty($subtitle['heading_style']) ? $subtitle['heading_style']: 'h2');
                                        ?>
                                       <<?php echo $tag; ?> style="font-size: 20px; line-height: 24px; letter-spacing: 3px; text-align: center;"><?php echo $caption; ?></<?php echo $tag; ?>>
                                    </div>
                                <div class="fusion-clearfix"></div>
                             </div>
                          </div>

                            <?php
                            // check if the repeater field has rows of data
                            if( have_rows('categories') ):

                                // loop through the rows of data
                                while ( have_rows('categories') ) : the_row();
                            ?>

                                <?php
                                    $categories = get_sub_field('category');
                                    if( $categories ):
                                        $c=0;
                                ?>
                                    <?php foreach( $categories as $category ): ?>

                                            <?php
                                                $c++;
                                                $id = $category;
                                                $term_product = get_term_by( 'id', $id, 'product_cat' );

                                                /*echo "<div style='display:none'>";
                                                    print_r($term_product);
                                                echo "</div>";*/
                                                $term_link = get_term_link( $term_product );
                                            ?>
                                            <?php
                                                    // Category Image
                                                    //$thumbnail_id = get_woocommerce_term_meta( $id, 'thumbnail_id', true );
                                                    $thumbnail_id = get_term_meta( $id, 'thumbnail_id', true );


                                                    // get the image URL
                                                    $image = wp_get_attachment_url( $thumbnail_id );

                                                    if(empty($image)){
                                                        $image = get_template_directory_uri().'-child/images/no-image-cat.jpg';
                                                    }

                                                    // print the IMG HTML
                                                    //echo '<a href="'.$term_link.'"><img src="'.$image.'" alt="" /></a>';

                                                    $class = '';
                                                    $margin = '4%';

                                                    if(($c%4) == 0){
                                                        $class = 'fusion-column-last';
                                                        $margin = 0;
                                                    }

                                            ?>

                                          <div class="fusion-layout-column fusion_builder_column fusion_builder_column_1_4 <?php echo $class; ?> fusion-one-fourth fusion-blend-mode 1_4" style="margin-top:15px;margin-bottom:15px;width:22%; margin-right: <?php echo $margin; ?>;">
                                             <div class="fusion-column-wrapper">
                                                <div class="imageframe-align-center">
                                                    <span class="fusion-imageframe imageframe-none imageframe-8 hover-type-zoomin">
                                                        <a class="fusion-no-lightbox" href="<?php echo $term_link; ?>" target="_self" aria-label="">
                                                            <img src="<?php echo $image; ?>" width="322" height="238" alt="" class="img-responsive">
                                                            <?php /*
                                                            <picture>
                                                                <?php if(check_webp_image_exists($image)){ ?>
                                                                    <source type="image/webp" srcset="<?php echo convert_extension_to_webp($image); ?>"
                                                                />
                                                                <?php } ?>
                                                                <img src="<?php echo $image; ?>" width="322" height="238" alt="" class="img-responsive">
                                                            </picture>
                                                            */ ?>

                                                        </a>
                                                    </span>
                                                </div>
                                                <div class="fusion-text">
                                                   <h3 style="text-align: center; padding:0 10px" data-inline-fontsize="true" data-inline-lineheight="true" data-fontsize="16" data-lineheight="30"><a href="<?php echo $term_link; ?>"><?php echo $term_product->name; ?></a></h3>
                                                </div>
                                                <div class="fusion-clearfix"></div>
                                             </div>
                                          </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>


                            <?php
                                endwhile;
                            endif;
                            ?>

                       </div>
                    </div>
                </section>
                <?php } ?>



                <?php
                break;
                case ('brand_collection'):
                ?>
                <?php
                $visibile_on = get_sub_field('visibile_on', $term);
                if($visibile_on == 'both' || $visibile_on == $deviceType){ ?>

                <section class="brand__collection visibile_on_<?php the_sub_field('visibile_on'); ?>">
                    <div class="fusion-fullwidth fullwidth-box nonhundred-percent-fullwidth non-hundred-percent-height-scrolling" style="padding:40px 0 20px 0;">
                       <div class="fusion-builder-row fusion-row ">
                          <div class="fusion-layout-column fusion_builder_column fusion_builder_column_1_1  fusion-one-full fusion-column-first fusion-column-last fusion-column-no-min-height 1_1">
                             <div class="fusion-column-wrapper">
                                    <div class="fusion-title title fusion-title-center fusion-title-size-one" style="margin-top:0px;margin-bottom:5px;">
                                       <div class="title-sep-container title-sep-container-left">
                                          <div class="title-sep sep-single sep-solid"></div>
                                       </div>
                                       <?php
                                           $title = get_sub_field('title');
                                           $caption =  $title['caption'];
                                           $tag = (!empty($title['heading_style']) ? $title['heading_style']: 'h2');
                                       ?>
                                       <<?php echo $tag; ?> style="font-size: 36px; line-height: 40px; text-align: center;"><?php echo $caption; ?></<?php echo $tag; ?>>
                                       <div class="title-sep-container title-sep-container-right">
                                          <div class="title-sep sep-single sep-solid"></div>
                                       </div>
                                    </div>
                                    <div class="fusion-text">
                                        <?php
                                            $subtitle = get_sub_field('subtitle');
                                            $caption =  $subtitle['caption'];
                                            $tag = (!empty($subtitle['heading_style']) ? $subtitle['heading_style']: 'h2');
                                        ?>
                                       <<?php echo $tag; ?> style="font-size: 20px; line-height: 24px; letter-spacing: 3px; text-align: center;"><?php echo $caption; ?></<?php echo $tag; ?>>
                                    </div>
                                <div class="fusion-clearfix"></div>
                             </div>
                          </div>

                            <?php
                            // check if the repeater field has rows of data
                            if( have_rows('brands') ):

                                // loop through the rows of data
                                while ( have_rows('brands') ) : the_row();
                            ?>

                                <?php
                                    $categories = get_sub_field('brand');
                                    if( $categories ):
                                        $c=0;
                                ?>
                                    <?php foreach( $categories as $category ): ?>

                                            <?php
                                                $c++;
                                                $id = $category;
                                                $term_product = get_term_by( 'id', $id, 'product_brand' );

                                                /*echo "<div style='display:none'>";
                                                    print_r($term_product);
                                                echo "</div>";*/
                                                $term_link = get_term_link( $term_product );
                                            ?>
                                            <?php
                                                    // Category Image
                                                    //$thumbnail_id = get_woocommerce_term_meta( $id, 'thumbnail_id', true );
                                                    $thumbnail_id = get_term_meta( $id, 'thumbnail_id', true );


                                                    // get the image URL
                                                    $image = wp_get_attachment_url( $thumbnail_id );

                                                    if(empty($image)){
                                                        $image = get_template_directory_uri().'-child/images/no-image-cat.jpg';
                                                    }

                                                    // print the IMG HTML
                                                    //echo '<a href="'.$term_link.'"><img src="'.$image.'" alt="" /></a>';

                                                    $class = '';
                                                    $margin = '4%';

                                                    if(($c%4) == 0){
                                                        $class = 'fusion-column-last';
                                                        $margin = 0;
                                                    }

                                            ?>

                                          <div class="fusion-layout-column fusion_builder_column fusion_builder_column_1_4 <?php echo $class; ?> fusion-one-fourth fusion-blend-mode 1_4" style="margin-top:15px;margin-bottom:15px;width:22%; margin-right: <?php echo $margin; ?>;">
                                             <div class="fusion-column-wrapper">
                                                <div class="imageframe-align-center">
                                                    <span class="fusion-imageframe imageframe-none imageframe-8 hover-type-zoomin">
                                                        <a class="fusion-no-lightbox" href="<?php echo $term_link; ?>" target="_self" aria-label="">
                                                            <img src="<?php echo $image; ?>" width="322" height="238" alt="" class="img-responsive">
                                                            <?php /*
                                                            <picture>
                                                                <?php if(check_webp_image_exists($image)){ ?>
                                                                    <source type="image/webp" srcset="<?php echo convert_extension_to_webp($image); ?>"
                                                                />
                                                                <?php } ?>
                                                                <img src="<?php echo $image; ?>" width="322" height="238" alt="" class="img-responsive">
                                                            </picture>
                                                            */ ?>

                                                        </a>
                                                    </span>
                                                </div>
                                                <div class="fusion-text">
                                                   <h3 style="text-align: center; padding:0 10px" data-inline-fontsize="true" data-inline-lineheight="true" data-fontsize="16" data-lineheight="30"><a href="<?php echo $term_link; ?>"><?php echo $term_product->name; ?></a></h3>
                                                </div>
                                                <div class="fusion-clearfix"></div>
                                             </div>
                                          </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>


                            <?php
                                endwhile;
                            endif;
                            ?>

                       </div>
                    </div>
                </section>
                <?php } ?>

                <?php
                break;
                case ('blog_collection'):
                ?>
                <?php
                $visibile_on = get_sub_field('visibile_on', $term);
                if($visibile_on == 'both' || $visibile_on == $deviceType){ ?>


                <section class="category__collection visibile_on_<?php the_sub_field('visibile_on'); ?>">
                    <div class="fusion-fullwidth fullwidth-box nonhundred-percent-fullwidth non-hundred-percent-height-scrolling" style="padding:40px 0 20px 0;">
                       <div class="fusion-builder-row fusion-row ">
                          <div class="fusion-layout-column fusion_builder_column fusion_builder_column_1_1  fusion-one-full fusion-column-first fusion-column-last fusion-column-no-min-height 1_1">
                             <div class="fusion-column-wrapper">
                                    <div class="fusion-title title fusion-title-center fusion-title-size-one" style="margin-top:0px;margin-bottom:5px;">
                                       <div class="title-sep-container title-sep-container-left">
                                          <div class="title-sep sep-single sep-solid"></div>
                                       </div>
                                       <?php
                                           $title = get_sub_field('title');
                                           $caption =  $title['caption'];
                                           $tag = (!empty($title['heading_style']) ? $title['heading_style']: 'h2');
                                       ?>
                                       <<?php echo $tag; ?> style="font-size: 36px; line-height: 40px; text-align: center;"><?php echo $caption; ?></<?php echo $tag; ?>>
                                       <div class="title-sep-container title-sep-container-right">
                                          <div class="title-sep sep-single sep-solid"></div>
                                       </div>
                                    </div>
                                    <div class="fusion-text">
                                        <?php
                                            $subtitle = get_sub_field('subtitle');
                                            $caption =  $subtitle['caption'];
                                            $tag = (!empty($subtitle['heading_style']) ? $subtitle['heading_style']: 'h2');
                                        ?>
                                       <<?php echo $tag; ?> style="font-size: 20px; line-height: 24px; letter-spacing: 3px; text-align: center;"><?php echo $caption; ?></<?php echo $tag; ?>>
                                    </div>
                                <div class="fusion-clearfix"></div>
                             </div>
                          </div>

                            <?php
                            // check if the repeater field has rows of data
                            if( have_rows('categories') ):

                                // loop through the rows of data
                                while ( have_rows('categories') ) : the_row();
                            ?>

                                <?php
                                    $categories = get_sub_field('category');
                                    if( $categories ):
                                        $c=0;
                                ?>
                                    <?php foreach( $categories as $category_id ): ?>

                                        <?php
                                            $c++;
                                            $title = get_the_title($category_id);
                                            $term_link = get_post_permalink( $category_id );
                                            $image = get_the_post_thumbnail_url($category_id, 'portfolio-one');

                                            if(empty($image)){
                                                $image = get_template_directory_uri().'-child/images/no-image-cat.jpg';
                                            }

                                            $class = '';
                                            $margin = '4%';

                                            if(($c%4) == 0){
                                                $class = 'fusion-column-last';
                                                $margin = 0;
                                            }

                                        ?>

                                          <div class="fusion-layout-column fusion_builder_column fusion_builder_column_1_4 <?php echo $class; ?> fusion-one-fourth fusion-blend-mode 1_4" style="margin-top:15px;margin-bottom:15px;width:22%; margin-right: <?php echo $margin; ?>;">
                                             <div class="fusion-column-wrapper">
                                                <div class="imageframe-align-center">
                                                    <span class="fusion-imageframe imageframe-none imageframe-8 hover-type-zoomin">
                                                        <a class="fusion-no-lightbox" href="<?php echo $term_link; ?>" target="_self" aria-label="">
                                                            <img src="<?php echo $image; ?>" width="322" height="238" alt="" class="img-responsive">
                                                        </a>
                                                    </span>
                                                </div>
                                                <div class="fusion-text">
                                                   <h3 itemprop="name" style="text-align: center; padding:0 10px" data-inline-fontsize="true" data-inline-lineheight="true" data-fontsize="16" data-lineheight="30"><a href="<?php echo $term_link; ?>"><?php echo $title; ?></a></h3>
                                                </div>
                                                <div class="fusion-clearfix"></div>
                                             </div>
                                          </div>

                                    <?php endforeach; ?>
                                <?php endif; ?>
                            <?php
                                endwhile;
                            endif;
                            ?>
                       </div>
                    </div>
                </section>
                <?php } ?>


                <?php
                break;
                case ('video_blocks_section'):
                ?>
                <?php
                $visibile_on = get_sub_field('visibile_on', $term);
                if($visibile_on == 'both' || $visibile_on == $deviceType){ ?>

                <section class="category__video_blocks_section visibile_on_<?php the_sub_field('visibile_on'); ?>">

                    <div class="fusion-fullwidth fullwidth-box nonhundred-percent-fullwidth non-hundred-percent-height-scrolling" style="background-color: #eaeaea; padding-top:30px;padding-right:30px;padding-bottom:20px;padding-left:30px;margin-bottom: 20px;">
                       <div class="fusion-builder-row fusion-row ">
                          <div class="fusion-layout-column fusion_builder_column fusion_builder_column_1_1  fusion-one-full fusion-column-first fusion-column-last fusion-column-no-min-height 1_1" style="margin-top:20px;margin-bottom:0px;">
                             <div class="fusion-column-wrapper">
                                   <div class="fusion-title title fusion-title-center fusion-title-size-one" style="margin-top:0px;margin-bottom:5px;">
                                      <div class="title-sep-container title-sep-container-left">
                                         <div class="title-sep sep-single sep-solid"></div>
                                      </div>
                                      <?php
                                          $title = get_sub_field('title');
                                          $caption =  $title['caption'];
                                          $tag = (!empty($title['heading_style']) ? $title['heading_style']: 'h2');
                                      ?>
                                      <<?php echo $tag; ?> style="font-size: 36px; line-height: 40px; text-align: center;"><?php echo $caption; ?></<?php echo $tag; ?>>
                                      <div class="title-sep-container title-sep-container-right">
                                         <div class="title-sep sep-single sep-solid"></div>
                                      </div>
                                   </div>
                                   <div class="fusion-text">
                                       <?php
                                           $subtitle = get_sub_field('subtitle');
                                           $caption =  $subtitle['caption'];
                                           $tag = (!empty($subtitle['heading_style']) ? $subtitle['heading_style']: 'h2');
                                       ?>
                                      <<?php echo $tag; ?> style="font-size: 20px; line-height: 24px; letter-spacing: 3px; text-align: center;"><?php echo $caption; ?></<?php echo $tag; ?>>
                                   </div>
                                <div class="fusion-clearfix"></div>
                             </div>
                          </div>


                          <?php
                          // check for rows (parent repeater)
                          if( have_rows('column_1') ): ?>
                             <?php
                             while( have_rows('column_1') ): the_row(); ?>
                                <div class="fusion-layout-column fusion_builder_column fusion_builder_column_1_2  fusion-one-half fusion-blend-mode 1_2" style="margin-top:15px;margin-bottom:5px;width:48%; margin-right: 4%;">
                                   <div class="fusion-column-wrapper" style="background-color:#eaeaea;padding: 0px 0px 5px 0px;">
                                      <div class="fusion-title title fusion-title-center fusion-title-size-three" style="margin-top:0px;margin-bottom:30px;">
                                         <div class="title-sep-container title-sep-container-left">
                                            <div class="title-sep sep-single"></div>
                                         </div>
                                         <h3 class="title-heading-center"><strong><?php the_sub_field('video_title'); ?></strong></h3>
                                         <div class="title-sep-container title-sep-container-right">
                                            <div class="title-sep sep-single"></div>
                                         </div>
                                      </div>
                                      <div class="videoWrapper">
                                          <iframe id="video_frame" src="<?php the_sub_field('video_link'); ?>" width="560" height="349" frameborder="0" allowfullscreen=""></iframe>
                                      </div>
                                      <div class="fusion-text">
                                         <p><?php the_sub_field('video_description'); ?></p>
                                      </div>
                                      <div class="fusion-clearfix"></div>
                                   </div>
                                </div>
                             <?php endwhile; ?>
                          <?php endif; ?>

                          <?php
                          // check for rows (parent repeater)
                          if( have_rows('column_2') ): ?>
                             <?php
                             while( have_rows('column_2') ): the_row(); ?>
                                <div class="fusion-layout-column fusion_builder_column fusion_builder_column_1_2  fusion-one-half fusion-blend-mode 1_2" style="margin-top:15px;margin-bottom:5px;width:48%;">
                                   <div class="fusion-column-wrapper">
                                      <div class="fusion-title title fusion-title-center fusion-title-size-three" style="margin-top:0px;margin-bottom:30px;">
                                         <div class="title-sep-container title-sep-container-left">
                                            <div class="title-sep sep-single"></div>
                                         </div>
                                         <h3 class="title-heading-center"><strong><?php the_sub_field('video_title'); ?></strong></h3>
                                         <div class="title-sep-container title-sep-container-right">
                                            <div class="title-sep sep-single"></div>
                                         </div>
                                      </div>
                                      <div class="videoWrapper">
                                          <iframe id="video_frame" src="<?php the_sub_field('video_link'); ?>" width="560" height="349" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen=""></iframe>
                                      </div>
                                      <div class="fusion-text">
                                         <p><?php the_sub_field('video_description'); ?></p>
                                      </div>
                                      <div class="fusion-clearfix"></div>
                                   </div>
                                </div>
                             <?php endwhile; ?>
                          <?php endif; ?>


                       </div>
                    </div>

                </section>
                <?php } ?>


                <?php
                break;
                case ('image_and_text_blocks'):
                ?>
                <?php
                $visibile_on = get_sub_field('visibile_on', $term);
                if($visibile_on == 'both' || $visibile_on == $deviceType){ ?>


                <section class="category__image_and_text_blocks visibile_on_<?php the_sub_field('visibile_on'); ?>">

                    <div class="fusion-fullwidth fullwidth-box nonhundred-percent-fullwidth non-hundred-percent-height-scrolling fusion-equal-height-columns" style="background-color: #eaeaea;padding-top:30px;padding-right:30px;padding-bottom:10px;padding-left:30px;margin-bottom: 20px;">
                       <div class="fusion-builder-row fusion-row ">
                          <div class="fusion-layout-column fusion_builder_column fusion_builder_column_1_1  fusion-one-full fusion-column-first fusion-column-last fusion-column-no-min-height 1_1" style="margin-top:20px;margin-bottom:0px;">
                             <div class="fusion-column-wrapper">
                                   <div class="fusion-title title fusion-title-center fusion-title-size-one" style="margin-top:0px;margin-bottom:5px;">
                                      <div class="title-sep-container title-sep-container-left">
                                         <div class="title-sep sep-single sep-solid"></div>
                                      </div>
                                      <?php
                                          $title = get_sub_field('title');
                                          $caption =  $title['caption'];
                                          $tag = (!empty($title['heading_style']) ? $title['heading_style']: 'h2');
                                      ?>
                                      <<?php echo $tag; ?> style="font-size: 36px; line-height: 40px; text-align: center;"><?php echo $caption; ?></<?php echo $tag; ?>>
                                      <div class="title-sep-container title-sep-container-right">
                                         <div class="title-sep sep-single sep-solid"></div>
                                      </div>
                                   </div>
                                   <div class="fusion-text">
                                       <?php
                                           $subtitle = get_sub_field('subtitle');
                                           $caption =  $subtitle['caption'];
                                           $tag = (!empty($subtitle['heading_style']) ? $subtitle['heading_style']: 'h2');
                                       ?>
                                      <<?php echo $tag; ?> style="font-size: 20px; line-height: 24px; letter-spacing: 3px; text-align: center;"><?php echo $caption; ?></<?php echo $tag; ?>>
                                   </div>
                                <div class="fusion-clearfix"></div>
                             </div>
                          </div>


                            <?php
                            // check if the repeater field has rows of data
                            if( have_rows('image_and_text_repeater') ):

                                // loop through the rows of data
                                $i = 1;
                                while ( have_rows('image_and_text_repeater') ) : the_row();

                                $float_img = ' float:'.get_sub_field('image_alignment').';';
                                if ($i % 2 == 0) {
                                    $item_margin_right = '';
                                }
                                else {
                                    $item_margin_right = ' margin-right: 4%;';
                                }
                            ?>
                            <div class="" style="clear:both;">

                                  <div class="fusion-layout-column fusion_builder_column fusion_builder_column_1_2  fusion-one-half fusion-column-first fusion-blend-mode 1_2" style="margin-top:15px;margin-bottom:15px;width:48%;<?php echo $float_img.$item_margin_right ?>">
                                     <div class="fusion-column-wrapper">
                                        <div class="fusion-column-content-centered">
                                           <div class="fusion-column-content">
                                              <div class="imageframe-align-center"><span class="fusion-imageframe imageframe-none imageframe-15 hover-type-none">
                                                  <?php $img_src = get_sub_field('image'); ?>
                                                  <img src="<?php echo $img_src; ?>" width="121" height="100" alt="" title="" class="img-responsive">
                                                  <?php /*
                                                  <picture>
                                                      <?php if(check_webp_image_exists($img_src)){ ?>
                                                          <source type="image/webp" srcset="<?php echo convert_extension_to_webp($img_src); ?>"
                                                      />
                                                      <?php } ?>
                                                      <img src="<?php echo $img_src; ?>" width="121" height="100" alt="" title="" class="img-responsive">
                                                  </picture>
                                                  */ ?>
                                              </span></div>
                                           </div>
                                        </div>
                                        <div class="fusion-clearfix"></div>
                                     </div>
                                  </div>
                                  <div class="fusion-layout-column fusion_builder_column fusion_builder_column_1_2  fusion-one-half fusion-column-last fusion-blend-mode 1_2" style="margin-top:15px;margin-bottom:15px;width:48%">
                                     <div class="fusion-column-wrapper" style="padding: 5% 5% 5% 5%;">
                                        <div class="fusion-column-content-centered">
                                           <div class="fusion-column-content">
                                              <div class="fusion-title title fusion-title-size-one" style="margin-top:0px;margin-bottom:30px;">

                                                 <?php
                                                     $title = get_sub_field('title');
                                                     $caption =  $title['caption'];
                                                     $tag = (!empty($title['heading_style']) ? $title['heading_style']: 'h3');
                                                 ?>
                                                <<?php echo $tag; ?> style="font-size: 24px; letter-spacing: 3px; text-align: left; color: #333333;"><?php echo $caption; ?></<?php echo $tag; ?>>

                                                 <div class="title-sep-container">
                                                    <div class="title-sep sep-single"></div>
                                                 </div>
                                              </div>
                                              <div class="fusion-text"><?php the_sub_field('description'); ?></div>
                                           </div>
                                        </div>
                                        <div class="fusion-clearfix"></div>
                                     </div>
                                  </div>
                            </div>
                            <?php
                                $i++;
                                endwhile;
                            endif;
                            ?>

                       </div>
                    </div>
                </section>
                <?php } ?>

                <?php
                break;
                case ('brief_description'):
                    $visibile_on = get_sub_field('visibile_on', $term);
                    if($visibile_on == 'both' || $visibile_on == $deviceType){ ?>
                        <section class="category__brief_description term-description" style="padding:0; margin-top:30px; margin-bottom:30px; padding:20px;">
                            <?php the_sub_field('editor', $term); ?>
                        </section>
                <?php
                    }
                break;
            }

        endwhile;
    endif;

}

/*
function WC_before_main_content_func(){
    echo '<div style="display:none;">';
        layout_content();
    echo '</div>';
}
add_action( 'woocommerce_before_main_content', 'WC_before_main_content_func');
*/
/*
function WC_after_main_content_func(){
echo '<div style="display:none;">';
    layout_content();
echo '</div>';
}
add_action( 'woocommerce_after_main_content', 'WC_after_main_content_func');
*/


function WC_before_shop_loop_func(){
    layout_content(true);
    /*$current_user = wp_get_current_user();
    if($current_user->user_email == "mansoormunib@gmail.com"){
        layout_content(true);
    }*/
}
add_action( 'woocommerce_before_shop_loop', 'WC_before_shop_loop_func');



function WC_after_shop_loop_func(){
    layout_content(false);
    /*$current_user = wp_get_current_user();
    if($current_user->user_email == "mansoormunib@gmail.com"){
        layout_content(false);
    }*/
}
add_action( 'woocommerce_after_shop_loop', 'WC_after_shop_loop_func');
