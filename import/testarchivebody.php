<?php
$quer = get_queried_object();
$mainId=get_option('aboutcat'); 
$city=$_COOKIE['city'];
if($city=='aleksandrov'):$ind='a';
elseif($city=='kirzhach'):$ind='k';
else:$ind='pz';	
endif;


?>
 <? echo '<!-- city '.$city.'-->'?>
<?	
get_header();
$def='';
?>
	
<!-- #Content -->
<link href="<?php bloginfo('template_url');?>/import/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
<link href="<?php bloginfo('template_url');?>/import/easy.css?v=<?php echo rand(5, 115);?>" rel="stylesheet" type="text/css" />
 
<style>


/*# sourceMappingURL=easy-autocomplete.min.css.map */
</style>
 
<div id="Content">
	<div class="content_wrapper clearfix">

		<!-- .sections_group -->
		<div class="sections_group">
		
			<div class="entry-content" itemprop="mainContentOfPage">
			<div class="section_wrapper pad15 mcb-section-inner clearfix">	
			<div>
			<?php echo apply_filters('the_content', get_term_meta($quer->term_id,'text_1_'.$ind,true));?>
			</div>
			<div style="clear: both"></div> 		
			<form method="get" action="<?php echo get_new_search_link();?>">
			<div class="mysearch">	
			<div class="mylabel">Поиск</div>
			<input type="text" name="keyword" id="mysearch" value="<?php echo $_GET['keyword'];?>">
			<button type="submit"><i class="fa fa-search" aria-hidden="true"></i></button>
			</div>
			</form>
			<?php if(isset($_GET['keyword'])){?>
			<div class="myleftcol clearfix"></div>
			<div class="myrightcol clearfix">
			<div class="allanalizes">
			<h2>Результаты поиска по запросу: <?php echo $_GET['keyword'];?></h2>
			<?php
			$search=str_replace('+', ' ', $_GET['keyword']);
			$sql="SELECT ID,post_title FROM $wpdb->posts WHERE post_status = 'publish' AND post_type='tests' AND post_title LIKE '%$search%'";	
			$fivesdrafts = $wpdb->get_results($sql,ARRAY_A);
            if($fivesdrafts){
	         foreach ( $fivesdrafts as $fivesdraft ) {
	         ?>
	         
	        <div class="analizrow linkline" onclick="location.href='<?php echo get_the_permalink($fivesdraft['ID']);?>'">
				<div class="art"><a  href="<?php echo get_the_permalink($fivesdraft['ID']); ?>"><?php echo get_post_meta($fivesdraft['ID'],'art',1);?></a></div>	
				<div class="analizmain">
				<b><?php echo get_the_title($fivesdraft['ID']); ?></b><br>
				<div class="analizdesc"><?php echo get_post_meta($fivesdraft['ID'],'srok',1);?></div>	
				 </div><!-- analizmain -->	
				<div class="analizprice">
				 				
				
				</div>	
				 	
				</div><!-- analizrow --> 
	         
	         <?
             }   
	            
            }
	        else{
		       echo '<h4>Ничего не найдено</h4>';
	        }
				
				
				
				
				
				
				?>	
			</div>	
			</div>
			<?}else{?>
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
				</ul>
				
			</div>
			<div class="myrightcol clearfix">	
				
				<div class="allanalizes">
				<?php 
				
				
					
				query_posts(array('post_type'=>'tests','posts_per_page'=>-1,'analyzes'=>$slug,'s'=>$_POST['keyword'],'meta_key'=>'art', 'orderby'=>'meta_value','order'=>'ASC'));	
				if(have_posts()) : while(have_posts()) : the_post(); $postid = get_the_ID(); ?>
				
				<div class="analizrow linkline" onclick="location.href='<?php the_permalink();?>'">
				<div class="art"><a  href="<?php the_permalink(); ?>"><?php echo get_post_meta($post->ID,'art',1);?></a></div>	
				<div class="analizmain">
				<b><?php the_title(); ?></b><br>
				<div class="analizdesc"><?php echo get_post_meta($post->ID,'srok',1);?></div>	
				 </div><!-- analizmain -->	
				<div class="analizprice">
				<?php if(get_post_meta($id,'tsena_'.$ind,true)):?>
		        <b><?php myprice($post->ID);?></b><br>
				<div class="showdisc"><span>Скидка по акции</span>
				<div class="flotext fl<?php echo $post->ID;?>">
					<button class="closemy" onclick="$('.fl<?php echo $post->ID;?>').css('visibility','hidden');">x</button>
				<?php include (TEMPLATEPATH . '/import/text.php'); ?>					
				</div></div><!-- showdisc  до <?php myprice($post->ID,'discount');?> руб.-->
				<?php else:?>
				Уточняйте в мед.центре
				<?php endif;?>
				
				
				</div>	
				 	
				</div><!-- analizrow -->
				
				 
				 
				
				<?php endwhile; endif;  ?>
				</div><!-- allanalizes -->
			</div><!-- wrap mcb-wrap two-third  column-margin-0px valign-top clearfix-->	
			<?}?>
			<div style="clear: both"></div>
			<div class="term_the_content_<?php echo $def.'_'.$ind;?>">
			<?php echo apply_filters('the_content', get_term_meta($def,'text_2_'.$ind,true));?>
			
			</div>
			<div style="clear: both"></div> 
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