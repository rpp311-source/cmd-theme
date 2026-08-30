<?php
$city=$_COOKIE['city'];
if($city=='aleksandrov'):$ind='a'; $ft='в Александрове';
elseif($city=='kirzhach'):$ind='k';$ft='в Киржаче';
else:$ind='pz';$ft='в Переславль-Залесском';	
endif;

if(get_post_meta($post->ID,'tsena_'.$ind,true)):$cena='за '.get_post_meta($post->ID,'tsena_'.$ind,1).' руб.'; else:$cena='';endif;  
$title=get_the_title().' '.$cena.' '.$ft;
$first_desc='Сдать '.$ft.' '.$cena.'. '.get_the_title();
 
//echo '<title>'.$title.'</title>'; 
get_header();
$quer = get_queried_object();
$term_list = wp_get_post_terms($post->ID, 'analyzes');
if($term_list):
$current=$term_list[0]->term_id;
$mainId=$current;
else:
	$mainId=get_option('aboutcat'); 
endif;
$searchId=get_option('aboutcat');



?>
<meta name="Keywords" content=""> 
<meta name="description" content="<?php echo $first_desc;?>">	
<!-- #Content -->
<link href="<?php bloginfo('template_url');?>/import/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
<link href="<?php bloginfo('template_url');?>/import/easy.css?v=<?php echo rand(5, 115);?>" rel="stylesheet" type="text/css" />
 
<style>
#Subheader .title {line-height: 45px};
 
@media (max-width: 767px) {
#Subheader .title {line-height: 25px};
}
 
</style>

<div id="Content">
	<div class="content_wrapper clearfix">

		<!-- .sections_group -->
		<div class="sections_group">
		
			<div class="entry-content" itemprop="mainContentOfPage">
			<div class="section_wrapper pad15  mcb-section-inner clearfix">	
			
			
			<form method="get" action="<?php echo get_new_search_link();?>">
			<div class="mysearch">	
			<div class="mylabel">Поиск</div>
			<input type="text" name="keyword" id="mysearch" value="<?php echo $_GET['keyword'];?>">
			<button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
			</div>
			</form>
			 
			<div class="myleftcol clearfix">
				<ul class="anas">
				
				 <?php 
				//назначаем рубрику по умолчанию
				if($quer->term_id):
				$def=$quer->term_id;
				else:
				$def=$mainId;	
				endif; 
				$te = get_term_by('id', $def, 'analyzes');
				$slug=$te->slug;	 
			    $args = array(
				'taxonomy' => 'analyzes',
				'hide_empty' => true,
				);
				$terms = get_terms( $args );
                 
                 if($terms):?>
                 <li class="titleli openmenu"><?php echo $te->name;?></li>
	                 <?php 
                 foreach($terms as $term):?>
                 <li class="term<?php echo $term->term_id;?> <?php if($def==$term->term_id){echo 'activecat';};?>"><a href="<?php echo get_term_link($term);?>"><?php echo $term->name;?></a></li>
                 
                 <?php endforeach;
                 
                 endif;

				?>
				
				
			</div>
			<div class="myrightcol clearfix">	
				
				<div class="allanalizsingle">
				<?php 
					
				 if(have_posts()) : while(have_posts()) : the_post(); $postid = get_the_ID(); ?>
				<div class="myrows">
				<div class="mytitle"><span class="blue"><?php echo get_post_meta($post->ID,'art',1);?></span> <?php the_title();?></div>
				<div style="display: none"><?php $pri=get_post_meta($post->ID);print_r($pri);?></div>
				<?php 
				echo '<!-- MainId: ',  $mainId, "-->";
				?>
				<a class="back" href="<?php 
				try {
				  echo get_term_link((int)$mainId,'analyzes');
				}
				catch (Exception $e) {
				    echo '<!-- Caught exception: ',  $e->getMessage(), "-->";
				}
				?>">Назад в категорию</a>
				</div>
				<div class="mydesc rowborder">
					<b>Краткое описание</b><br>
					<?php echo get_post_meta($post->ID,'kr_opis',1);?>
				</div><!-- mydesc -->
				
				<div class="myrow">
				<div class="myrowleft">Цена услуги</div>
				<div class="myrowright">
				<?php if(get_post_meta($id,'tsena_'.$ind,true)):?>
					<b><?php myprice($post->ID,'tsena_');?></b> руб. 
				<div class="showdisc"><span>Скидка по акции</span>
				<div class="flotext fl<?php echo $post->ID;?>">
					<button class="closemy" onclick="$('.fl<?php echo $post->ID;?>').css('visibility','hidden');">x</button>
					<?php include (TEMPLATEPATH . '/import/text.php'); ?>
					
				
					
				</div></div><!-- showdisc --> до <?php myprice($post->ID,'discount');?> руб.
				<?php else:?>
				Уточняйте в мед.центре
				
				<?php endif;?>	
				 </div>	
				 </div><!-- myrow -->
				
				<?php if(get_post_meta($post->ID,'srok',true)):?>
				<div class="myrow">
				<div class="myrowleft">Срок выполнения</div>
				<div class="myrowright"><?php echo get_post_meta($post->ID,'srok',1);?></div>	
				 </div><!-- myrow -->
				 <?php endif;?>
				 
			    <?php /*	if(get_post_meta($post->ID,'usl_vzyatie',true)):?>
				<div class="myrow">
				<div class="myrowleft">Услуги по сбору (взятию) биоматериала</div>
				<div class="myrowright"><?php echo get_post_meta($post->ID,'usl_vzyatie',1);?></div>	
				 </div><!-- myrow -->
				 <?php endif;*/?>
				 
				 <?php /*if(get_post_meta($post->ID,'sostav',true)):?>
				  <div class="myrow">
				<div class="myrowleft">Состав</div>
				<div class="myrowright"><?php echo get_post_meta($post->ID,'sostav',1);?></div>	
				 </div><!-- myrow -->
				 <?php endif;*/?>
				 
				 <?php if(get_post_meta($post->ID,'podgotovka',true)):?>
				  <div class="myrow">
				<div class="myrowleft">Подготовка</div>
				<div class="myrowright"><?php echo get_post_meta($post->ID,'podgotovka',1);?></div>	
				 </div><!-- myrow -->
				 <?php endif;?>
				 
				 <?php if(get_post_meta($post->ID,'metod',true)):?><div class="myrow">
				<div class="myrowleft">Метод</div>
				<div class="myrowright"><?php echo get_post_meta($post->ID,'metod',1);?></div>	
				 </div><!-- myrow -->
				 <?php endif;?>
				 
				 
				
				
				<div class="mydesc rowborder">
					<?php the_content();?>
				</div><!-- mydesc -->
				
				    
				 
				
				 
				 
				
				<?php endwhile; endif;  ?>
				</div><!-- allanalizes -->
			</div><!-- wrap mcb-wrap two-third  column-margin-0px valign-top clearfix-->	
			</div><!-- section_wrapper mcb-section-inner -->	
				
			</div>
			
			 
	
		</div>
	 
	</div>
</div>

<?php get_footer();?>
<script src="https://code.jquery.com/jquery-1.11.3.js" type="text/javascript"></script>
<script>
$( document ).ready(function() {
$("body").on('click', ' .openmenu', function() {
	
$(this).toggleClass('active');
$('.anas').toggleClass('active');	
	
});  

});
</script>