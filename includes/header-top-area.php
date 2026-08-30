<?php $translate['wpml-no'] = mfn_opts_get('translate') ? mfn_opts_get('translate-wpml-no','No translations available for this page') : __('No translations available for this page','betheme'); ?>

<?php
$GLOBALS['city_titles']=array();
$GLOBALS['cities']=array();
$GLOBALS['cities'][]='aleksandrov';	
$GLOBALS['cities'][]='kirzhach';	
// $GLOBALS['cities'][]='pereslavl-zalesskiy';	
$GLOBALS['city_titles']['aleksandrov']='Александров';	
$GLOBALS['city_titles']['kirzhach']='Киржач';	
// $GLOBALS['city_titles']['pereslavl-zalesskiy']='Переславль-Залесский';	

$st=get_city_data();
//print_r($st);
//print_r($_COOKIE['city']);

 //unset($_COOKIE['city']);
 //setcookie('city', null, -1, '/');



?>
 



<?php if( mfn_opts_get('action-bar')): ?>
	<div id="Action_bar">
		<div class="container">
			<div class="column one">
 			
				
				
 <script>
(function($){
	
$("body").on('click', '.ws-city-link', function(e) {
e.preventDefault();
var link=$(this).attr('href');
var city=$(this).attr('data-city');

//alert(city);
$.cookie('city', city, {
		expires: 365,
		path: '/'
	});
 location.href=link;

});	
	
	
	
	
	
	
	
	
    "use strict";
	$(document).ready(function(){
		$('.ws-link-city').on('click', function(e){
			e.preventDefault();
			$('#modal-city-choice').toggle();
		});
		$('.close-city').on('click', function(e){
			e.preventDefault();
			$('#modal-city-choice').hide();
		});
	<?php if (empty($_COOKIE['city']))	{ ?>
		$('#modal-city-choice').show();
		/*
		$('a:not(.ws-city-link)').on('click', function(e)
		
		{
			e.preventDefault();
			$('html, body').animate({scrollTop: 0},0);
			var target_link = $(this).attr('href').replace(/https?:\/\/<?=$_SERVER['HTTP_HOST']?>/g,"");
			
			
	<?php
		 
		 foreach ($GLOBALS['cities'] as $c)	{ ?>
			target_link = target_link.replace(/\/<?=$c?>/g,"");
	<?php } ?>
			$('#modal-city-choice-main a.ws-city-link').each(function(){
				$(this).attr('href', '/'+$(this).data('city')+target_link);
			});
			//$('#modal-city-choice').hide();
			//$('#modal-city-choice').fadeIn();
			$.fancybox.open({
				//src  : '#modal-city-choice-main',
				//type : 'inline',
			});
		});
		*/
	<?php } ?>
	});	
})(jQuery);

</script>
	<div style="display: none;" id="modal-city-choice-main">
	<h2 class="page-title">Выберите ваш город</h2>
 
		<div class="close-city"></div>	
	<?php foreach ($GLOBALS['cities'] as $c)	{ ?>
			<a class="ws-city-link" data-city="<?=$c?>" href="/<?=$c?>/<?=$link?>" class=""><?=$GLOBALS['city_titles'][$c]?></a>
	<?php } ?>
			 
</div>
	
			
			<ul class="contact_details">
<li class="slogan">Ваш город: <span class="city-container"><a class="ws-link-city" href="#">
<?php
$link = str_replace('/'.$_COOKIE['city'].'/', '', $_SERVER['REQUEST_URI']);
	
	if($st['city']!='none'){
	echo $st['city'];	
	$_COOKIE['city']=$st['citylat'];
	
	}
	else{
	if (!empty($_COOKIE['city']))	
		echo $GLOBALS['city_titles'][$_COOKIE['city']].'=1';
		
	 else 
		echo 'выберите город...';	
	}
	
	 
	
	 
	
		
		
	?></a>
	
	<div style="display: none;" id="modal-city-choice">
<!--	<h2 class="page-title">Выберите ваш город</h2>
--> 
		<div class="close-city"></div>
	<?php foreach ($GLOBALS['cities'] as $c)	{ ?>
			<a class="ws-city-link" data-city="<?=$c?>" href="/<?=$c?>/" class=""><?=$GLOBALS['city_titles'][$c]?></a>
	<?php } ?>
			 
</div>
	
	
	</span></li>
	

	
	<?php




//*
			
$top_line = array(
	'aleksandrov' => '<li class="phone"><i class="icon-phone"></i><a href="tel:84924493839"><b>8 (492) 449-38-39</b></a></li><li class="phone"><i class="icon-phone"></i><a href="tel:84924498229"><b>8 (492) 449-82-29</b></a></li><li class="\phone"\><i class="icon-phone"></i><a href="tel:&lt;b&gt;8(920)906-83-80&lt;/b&gt;"><b>8 (920) 906-83-80</b></a></li><li class="phone"><i class="icon-phone"></i><a href="tel:&lt;b&gt;8 (904) 039-67-68&lt;/b&gt;"><b>8 (904) 039-67-68</b></a></li><li class="phone"><i class="icon-phone"></i><a href="tel:&lt;b&gt;8 (999) 774-89-94&lt;/b&gt;"><b>8 (999) 774-89-94</b></a></li><li class="icon-clock"><!--<i class="icon-mail-line"></i><a href="mailto:info@cmd-med.ru">info@cmd-med.ru</a>--> ПН-ПТ 7-19, СБ 8-16, ВС 8-14</li><li class="order"><button >Запись на прием</button></li>',

	'kirzhach' => '<li class="phone"><i class="icon-phone"></i><a href="tel:84923729959"><b>8 (49237) 2-99-59</b></a></li><li class="phone"><i class="icon-phone"></i><a href="tel:89190228968"><b>8 (919) 022-89-68</b></a></li><li class="mail"><!--<i class="icon-mail-line"></i><a href="mailto:info@cmd-med.ru">info@cmd-med.ru</a>-->время работы: ПН-ПТ 7-19, СБ 8-16, ВС 8-14</li><li class="orderk"><button >Запись на прием</button></li>',

	'pereslavl-zalesskiy' => '<li class="phone"><i class="icon-phone"></i><a href="tel:84853531551"><b>8 (48535) 3-15-51</b></a></li><li class="phone"><i class="icon-phone"></i><a href="tel:89622107410"><b>8 (962) 210-74-10</b></a></li><li class="mail"><!--<i class="icon-mail-line"></i><a href="mailto:info@cmd-med.ru">info@cmd-med.ru</a>-->ПН-ПТ 8-17, СБ 8-14, ВС - выходной</li><li class="orderp"><button >Запись на прием</button></li>',
);				   
				   
				   
	if (!empty($_COOKIE['city']))	
		echo $top_line[$_COOKIE['city']];
	else 
		echo 'выберите Ваш город слева';
	
	
	//*/
				   
				   
				   
				   
				   
				   
				   
					//	$city = '';
					//	if (!empty($_COOKIE['city'])) {
					//		$city = $_COOKIE['city'];
					//	}
					//	if (empty($city)) $city = $_SERVER['REQUEST_URI'];

                      /*  if ( strpos($_COOKIE['city'], 'kirzhach') !== false) {
                    echo '<ul class="contact_details">
                    <li class="slogan">Ваш город: <a class="ws-link-city" data-fancybox data-src="#modal-city-choice" href="javascript:;">Киржач</a></li><li class="phone"><i class="icon-phone"></i><a href="tel:&lt;b&gt;8 (49237) 2-99-59&lt;/b&gt;"><b>8 (49237) 2-99-59</b></a></li><li class="\phone"\><i class="icon-phone"></i><a href="tel:&lt;b&gt;8 (919) 022-89-68&lt;/b&gt;"><b>8 (919) 022-89-68</b></a></li><li class="mail"><!--<i class="icon-mail-line"></i><a href="mailto:info@cmd-med.ru">info@cmd-med.ru</a>--> с 7:00 до 20:00, без выходных</li>                </ul>';
						
                        }
                        
                        elseif ( strpos($_COOKIE['city'], 'pereslavl-zalesskiy') !== false) {
                    echo '<ul class="contact_details">
                    <li class="slogan">Ваш город: <a class="ws-link-city" data-fancybox data-src="#modal-city-choice" href="javascript:;">Переславль-Залесский</a></li><li class="phone"><i class="icon-phone"></i><a href="tel:&lt;b&gt;8 (48535) 3-15-51&lt;/b&gt;"><b>8 (48535) 3-15-51</b></a></li><li class="\phone"\><i class="icon-phone"></i><a href="tel:&lt;b&gt;8 (962) 210-74-10&lt;/b&gt;"><b>8 (962) 210-74-10</b></a></li><li class="mail"><!--<i class="icon-mail-line"></i><a href="mailto:info@cmd-med.ru">info@cmd-med.ru</a>-->с 7:00 до 20:00, без выходных</li>                </ul>';
                        }
                        else  {
                    echo '<ul class="contact_details">
                    <li class="slogan">Ваш город: <a class="ws-link-city" data-fancybox data-src="#modal-city-choice" href="javascript:;">Александров</a></li><li class="phone"><i class="icon-phone"></i><a href="tel:&lt;b&gt;8 (49244) 9-38-39&lt;/b&gt;"><b>8 (49244) 9-38-39</b></a></li><li class="\phone"\><i class="icon-phone"></i><a href="tel:&lt;b&gt;8(920)906-83-80&lt;/b&gt;"><b>8 (920) 906-83-80</b></a></li><li class="mail"><!--<i class="icon-mail-line"></i><a href="mailto:info@cmd-med.ru">info@cmd-med.ru</a>-->с 7:00 до 20:00, без выходных          </li>      </ul>';
                        }//*/
                        /*
                        else {echo '<ul class="contact_details">
                    <li class="slogan"><b>Общие</b></li><li class="phone"><i class="icon-phone"></i><a href="tel:&lt;b&gt;8(49244)9-38-39&lt;/b&gt;"><b>8 (49244) 9-38-39</b></a></li><li class="\phone"\><i class="icon-phone"></i><a href="tel:&lt;b&gt;8(920)906-83-80&lt;/b&gt;"><b>8 (920) 906-83-80</b></a></li><li class="mail"><i class="icon-mail-line"></i><a href="mailto:info@cmd-med.ru">info@cmd-med.ru</a></li>                </ul>';}//*/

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