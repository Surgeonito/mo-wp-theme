<?php
/**
 * Single product title.
 *
 * @author     ThemeFusion
 * @copyright  (c) Copyright by ThemeFusion
 * @link       http://theme-fusion.com
 * @package    Avada
 * @subpackage Core
 * @since      5.1.0
 */

$title_size = ( false === avada_is_page_title_bar_enabled( get_the_ID() ) ? '1' : '2' );
// EDIT Since I disabled titlebar on blog singe post in functions.php file line 493. I am forcefully making Title H1 tag.
$title_size = '1';
?>
<h<?php echo esc_attr( $title_size ); ?> itemprop="name" class="product_title entry-title"><?php the_title(); ?></h<?php echo esc_attr( $title_size ); ?>>
