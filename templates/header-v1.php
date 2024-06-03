<?php
/**
 * Header-v1 template.
 *
 * @author     ThemeFusion
 * @copyright  (c) Copyright by ThemeFusion
 * @link       http://theme-fusion.com
 * @package    Avada
 * @subpackage Core
 */

// Do not allow directly accessing this file.
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'Direct script access denied.' );
}

require_once( get_stylesheet_directory() . '/inc/Mobile_Detect.php' );
$detect = new Mobile_Detect;
?>
<div class="fusion-header-sticky-height"></div>
<div class="fusion-header">
	<div class="fusion-row">
		<?php if ( 'flyout' === Avada()->settings->get( 'mobile_menu_design' ) ) : ?>
			<div class="fusion-header-has-flyout-menu-content">
		<?php endif; ?>
		<?php avada_logo(); ?>
		<?php require_once( get_stylesheet_directory() . '/inc/header-menu.php' ); ?>
		<?php
		if( !$detect->isMobile() && !$detect->isTablet() ){ ?>
			<?php if(is_cart() || is_checkout()):?>
				<?php mo_header_cart_checkout_menu(); ?>
			<?php //elseif( is_blog()): ?>
				<?php //mo_header_blog_menu(); ?>
			<?php else:?>
				<?php avada_main_menu(); ?>
			<?php endif;?>
		<?php }else{ ?>
			<?php avada_main_menu(); ?>
		<?php } ?>

		<?php if( $detect->isMobile() || $detect->isTablet() ){ ?>
			<?php avada_mobile_menu_search(); ?>
		<?php } ?>
		<?php if ( 'flyout' === Avada()->settings->get( 'mobile_menu_design' ) ) : ?>
			</div>
		<?php endif; ?>
	</div>
</div>
