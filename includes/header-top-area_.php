<?php $translate['wpml-no'] = mfn_opts_get('translate') ? mfn_opts_get('translate-wpml-no','No translations available for this page') : __('No translations available for this page','betheme'); ?>

<?php if( mfn_opts_get('action-bar')): ?>
	<div id="Action_bar">
		<div class="container">
			<div class="column one">
			
			<ul class="contact_details">
                   <?php
                   $city = $_SERVER['REQUEST_URI'];
                        if ( strpos($city, 'aleksandrov') == true) {
                    echo '<ul class="contact_details">
                    <li class="slogan"><b>Александров</b></li><li class="phone"><i class="icon-phone"></i><a href="tel:&lt;b&gt;8(49244)9-38-39&lt;/b&gt;"><b>8 (49244) 9-38-39</b></a></li><li class="\phone"\><i class="icon-phone"></i><a href="tel:&lt;b&gt;8(920)906-83-80&lt;/b&gt;"><b>8 (920) 906-83-80</b></a></li><li class="mail"><i class="icon-mail-line"></i><a href="mailto:info@cmd-med.ru">info@cmd-med.ru</a></li>                </ul>';
                        }
                        
                        elseif ( strpos($city, 'kirzhach') == true) {
                    echo '<ul class="contact_details">
                    <li class="slogan"><b>Киржач</b></li><li class="phone"><i class="icon-phone"></i><a href="tel:&lt;b&gt;8(49244)9-38-39&lt;/b&gt;"><b>8 (49244) 9-38-39</b></a></li><li class="\phone"\><i class="icon-phone"></i><a href="tel:&lt;b&gt;8(920)906-83-80&lt;/b&gt;"><b>8 (920) 906-83-80</b></a></li><li class="mail"><i class="icon-mail-line"></i><a href="mailto:info@cmd-med.ru">info@cmd-med.ru</a></li>                </ul>';
                        }
                        
                        elseif ( strpos($city, 'pereslavl-zalesskiy') == true) {
                    echo '<ul class="contact_details">
                    <li class="slogan"><b>Переславль-Залесский</b></li><li class="phone"><i class="icon-phone"></i><a href="tel:&lt;b&gt;8(49244)9-38-39&lt;/b&gt;"><b>8 (49244) 9-38-39</b></a></li><li class="\phone"\><i class="icon-phone"></i><a href="tel:&lt;b&gt;8(920)906-83-80&lt;/b&gt;"><b>8 (920) 906-83-80</b></a></li><li class="mail"><i class="icon-mail-line"></i><a href="mailto:info@cmd-med.ru">info@cmd-med.ru</a></li>                </ul>';
                        }
                        else {echo '<ul class="contact_details">
                    <li class="slogan"><b>Общие</b></li><li class="phone"><i class="icon-phone"></i><a href="tel:&lt;b&gt;8(49244)9-38-39&lt;/b&gt;"><b>8 (49244) 9-38-39</b></a></li><li class="\phone"\><i class="icon-phone"></i><a href="tel:&lt;b&gt;8(920)906-83-80&lt;/b&gt;"><b>8 (920) 906-83-80</b></a></li><li class="mail"><i class="icon-mail-line"></i><a href="mailto:info@cmd-med.ru">info@cmd-med.ru</a></li>                </ul>';}

                    ?>

                </ul>

			
			
			
			
				
				
				<?php 
					if( has_nav_menu( 'social-menu' ) ){
						mfn_wp_social_menu();
					} else {
						get_template_part( 'includes/include', 'social' );						
					}
				?>

			</div>
		</div>
	</div>
<?php endif; ?>

<?php 
	if( mfn_header_style( true ) == 'header-overlay' ){
		
		// Overlay ----------
		echo '<div id="Overlay">';
			mfn_wp_overlay_menu();
		echo '</div>';
		
		// Button ----------
		echo '<a class="overlay-menu-toggle" href="#">';
			echo '<i class="open icon-menu-fine"></i>';
			echo '<i class="close icon-cancel-fine"></i>';
		echo '</a>';
		
	}
?>

<!-- .header_placeholder 4sticky  -->
<div class="header_placeholder"></div>

<div id="Top_bar" class="loading">

	<div class="container">
		<div class="column one">
		
			<div class="top_bar_left clearfix">
			
				<!-- Logo -->
				<?php get_template_part( 'includes/include', 'logo' ); ?>
			
				<div class="menu_wrapper">
					<?php 
						if( ( mfn_header_style( true ) != 'header-overlay' ) && ( mfn_opts_get( 'menu-style' ) != 'hide' ) ){
	
							// TODO: modify the mfn_header_style() function to be able to find the text 'header-split' in headers array
							
							// #menu --------------------------
							if( in_array( mfn_header_style(), array( 'header-split', 'header-split header-semi', 'header-below header-split' ) ) ){
								// split -------
								mfn_wp_split_menu();
							} else {
								// default -----
								mfn_wp_nav_menu();
							}
						
							// responsive menu button ---------
							$mb_class = '';
							if( mfn_opts_get('header-menu-mobile-sticky') ) $mb_class .= ' is-sticky';

							echo '<a class="responsive-menu-toggle '. $mb_class .'" href="#">';
								if( $menu_text = trim( mfn_opts_get( 'header-menu-text' ) ) ){
									echo '<span>'. $menu_text .'</span>';
								} else {
									echo '<i class="icon-menu-fine"></i>';
								}  
							echo '</a>';
							
						}
					?>					
				</div>			
				
				<div class="secondary_menu_wrapper">
					<!-- #secondary-menu -->
					<?php mfn_wp_secondary_menu(); ?>
				</div>
				
				<div class="banner_wrapper">
					<?php mfn_opts_show( 'header-banner' ); ?>
				</div>
				
				<div class="search_wrapper">
					<!-- #searchform -->
					
					<?php get_search_form( true ); ?>
					
				</div>				
				
			</div>
			
			<?php 
				if( ! mfn_opts_get( 'top-bar-right-hide' ) ){
					get_template_part( 'includes/header', 'top-bar-right' );
				}
			?>
			
		</div>
	</div>
</div>