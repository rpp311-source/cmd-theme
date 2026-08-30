<?php
 wp_enqueue_script('cookie', '//yandex.st/jquery/cookie/1.0/jquery.cookie.min.js', array('jquery'));


	
add_filter( 'pre_get_document_title', 'filter_function_name_3149' );
function filter_function_name_3149( $title ){
	$city=$_COOKIE['city'];
	if($city=='aleksandrov'):$ind='a'; $ft='в Александрове';
	elseif($city=='kirzhach'):$ind='k';$ft='в Киржаче';
	else:$ind='pz';$ft='в Переславль-Залесском';	
	endif;
$url_path = trim(parse_url(add_query_arg(array()), PHP_URL_PATH), '/');
 $ur=parse_url(add_query_arg(array()), PHP_URL_PATH);
	
	if (strpos($ur, 'aleksandrov') !== false) {
    $ind='a'; $ft='в Александрове'; $redirect='aleksandrov';
}
elseif(strpos($ur, 'kirzhach') !== false) {
    $ind='k';$ft='в Киржаче';$redirect='kirzhach';
}
elseif(strpos($ur, 'pereslavl-zalesskiy') !== false) {
    $ind='pz';$ft='в Переславль-Залесском';$redirect='pereslavl-zalesskiy';
}
	
	
	$quer = get_queried_object(); 
	if(get_term_meta($quer->term_id,'title_'.$ind,true)):
	$title=get_term_meta($quer->term_id,'title_'.$ind,true);
    endif;
	
	global $post; $pageTemplate = get_post_meta($quer->ID, '_wp_page_template', true);
	
	if(is_tax('analyzes', $term )):$title=get_term_meta($quer->term_id,'title_'.$ind,true); 
	
	elseif($pageTemplate=='analiz.php' ):
	$title=get_post_meta($quer->ID,'title_'.$ind,1);
        
	  elseif(is_singular('tests')):
	 if(get_post_meta($quer->ID,'tsena_'.$ind,true)):$cena='за '.get_post_meta($quer->ID,'tsena_'.$ind,1).' руб.'; else:$cena='';endif;  
     $title=get_the_title().' '.$cena.' - сдать анализ '.$ft;
	
	
	 else:
	  $title=get_the_title($quer->ID).' '.get_bloginfo('name').' '.$ft;
	   endif;
	   return $title;
}

  //unset($_COOKIE['city']);
  //setcookie('city', null, -1, '/');
 
 
add_action( 'wp_head', 'head_seo_meta_tags' );



function get_new_search_link(){
$redirect='';
$url_path = trim(parse_url(add_query_arg(array()), PHP_URL_PATH), '/');
$ur=parse_url(add_query_arg(array()), PHP_URL_PATH);
 	
if (strpos($ur, 'aleksandrov') !== false) {
    $ind='a'; $ft='в Александрове'; $redirect='aleksandrov';
}
elseif(strpos($ur, 'kirzhach') !== false) {
    $ind='k';$ft='в Киржаче';$redirect='kirzhach';
}
elseif(strpos($ur, 'pereslavl-zalesskiy') !== false) {
    $ind='pz';$ft='в Переславль-Залесском';$redirect='pereslavl-zalesskiy';
}	
	
 return '/'.$redirect.'/analizy/';	
	
	
	
	
} 


function get_city_data(){
$redirect='';
$answer=array();
$answer['city']='none';

$url_path = trim(parse_url(add_query_arg(array()), PHP_URL_PATH), '/');
$ur=parse_url(add_query_arg(array()), PHP_URL_PATH);
 	
if (strpos($ur, 'aleksandrov') !== false) {
    $ind='a'; $ft='в Александрове'; $answer['citylat']='aleksandrov'; $answer['city']='Александров';
}
elseif(strpos($ur, 'kirzhach') !== false) {
    $ind='k';$ft='в Киржаче';$answer['citylat']='kirzhach';$answer['city']='Киржач';
}
elseif(strpos($ur, 'pereslavl-zalesskiy') !== false) {
    $ind='pz';$ft='в Переславль-Залесском';$answer['citylat']='pereslavl-zalesskiy';$answer['city']='Переславль-Залесский';
}	
	
return $answer;	
}







function head_seo_meta_tags(){

$url_path = trim(parse_url(add_query_arg(array()), PHP_URL_PATH), '/');
$ur=parse_url(add_query_arg(array()), PHP_URL_PATH);


 




$city=$_COOKIE['city'];
	if($city=='aleksandrov'):$ind='a'; $ft='в Александрове';
	elseif($city=='kirzhach'):$ind='k';$ft='в Киржаче';
	elseif($city=='pereslavl-zalesskiy'):$ind='pz';$ft='в Переславль-Залесском';
	else:
	
	$ind='pz';$ft='в Переславль-Залесском';	
	endif;
	
if (strpos($ur, 'aleksandrov') !== false) {
    $ind='a'; $ft='в Александрове'; $redirect='aleksandrov';
}
elseif(strpos($ur, 'kirzhach') !== false) {
    $ind='k';$ft='в Киржаче';$redirect='kirzhach';
}
elseif(strpos($ur, 'pereslavl-zalesskiy') !== false) {
    $ind='pz';$ft='в Переславль-Залесском';$redirect='pereslavl-zalesskiy';
}	
	

if(is_front_page() && isset($_COOKIE['city'])){echo '<script>location.href="/'.$_COOKIE['city'].'"</script>';}

	
//echo $ind.' '.$ft.' '.$redirect;	
	
	
	
	$quer = get_queried_object(); 
    if(is_tax('analyzes', $term )):
   echo '<meta name="description" content="'.get_term_meta($quer->term_id,'description_'.$ind,true).'" />'."\r\n";
   echo '<meta name="keywords" content="'.get_term_meta($quer->term_id,'keywords_'.$ind,true).'" />'."\r\n";
   endif;		 
   /*
   if(is_page()):
   echo 11;
   $title=get_the_title().' '.$ft;
   echo '<meta name="description" content="'.get_term_meta($quer->term_id,'description_'.$ind,true).'" />'."\r\n";
   echo '<meta name="keywords" content="'.get_term_meta($quer->term_id,'keywords_'.$ind,true).'" />'."\r\n";
   endif;
   */
   if(is_singular('tests')):
   if(get_post_meta($quer->ID,'tsena_'.$ind,true)):$cena='за '.get_post_meta($quer->ID,'tsena_'.$ind,1).' руб.'; else:$cena='';endif;  
    $title=get_the_title().' '.$cena.' '.$ft;
    $first_desc='Сдать '.$ft.' '.$cena.' анализ '.get_the_title();
    
   echo '<meta name="description" content="'.$first_desc.'" />'."\r\n";
   echo '<meta name="keywords" content="" />'."\r\n";
   endif;
   global $post;
   if(!empty($post))
    {
        $pageTemplate = get_post_meta($post->ID, '_wp_page_template', true);

        if($pageTemplate == 'analiz.php' )
        {
        echo '<meta name="description" content="'.get_post_meta($post->ID, 'description_'.$ind, true).'" />'."\r\n";
        echo '<meta name="keywords" content="'.get_post_meta($post->ID,'keywords_'.$ind,1).'" />'."\r\n";    
        }
    }
   
   
   
   
   echo '<style>.ui-menu-item {padding:10px !important;display:block;}</style>';
 
}


/* 
if($_COOKIE['city']):
$redirect=$_COOKIE['city'];
//$redirect='kirzhach';
//echo $redirect;
$wp_rewrite->set_permalink_structure( $redirect.'/%postname%/' );	
else:
//echo $redirect;
$wp_rewrite->set_permalink_structure( $redirect.'/%postname%/' );
  
endif;
*/



$redirect='';
$url_path = trim(parse_url(add_query_arg(array()), PHP_URL_PATH), '/');
$ur=parse_url(add_query_arg(array()), PHP_URL_PATH);
 	
if (strpos($ur, 'aleksandrov') !== false) {
    $ind='a'; $ft='в Александрове'; $redirect='aleksandrov';
}
elseif(strpos($ur, 'kirzhach') !== false) {
    $ind='k';$ft='в Киржаче';$redirect='kirzhach';
}
elseif(strpos($ur, 'pereslavl-zalesskiy') !== false) {
    $ind='pz';$ft='в Переславль-Залесском';$redirect='pereslavl-zalesskiy';
}
$wp_rewrite->set_permalink_structure( $redirect.'/%postname%/' );


add_action( 'init', 'cpt_register' );
function cpt_register() {

	register_post_type( 'tests' , array(
		'label' => 'Анализы',
		'singular_label' => 'Анализ',
		'public' => true,
		'menu_position' => 20,
		'show_in_menu'        => TRUE,
        'show_in_nav_menus'   => TRUE,
		'rewrite' => true,
		'has_archive' => true,
		'supports' => array( 'title', 'editor', 'thumbnail','custom-fields')
	) );
	
	
flush_rewrite_rules( false );
}
	
add_action( 'init', 'create_my_taxonomies', 0 );
function create_my_taxonomies() {
   
    register_taxonomy(
        'analyzes',
        'tests',
        array(
            'labels' => array(
                'name' => 'Разделы анализов',
                'add_new_item' => 'Новый раздел',
                'new_item_name' => "Новый раздел1"
            ),
            'show_ui' => true,
            'show_tagcloud' => false,
            'hierarchical' => true
        )
    );
    
 
}
	
	
	
function myprice($id,$type=''){
		
$md=0.5;
if(get_option('mdis'))$md=get_option('mdis');

		
$city=$_COOKIE['city'];

if($city=='aleksandrov'):$ind='a';
elseif($city=='kirzhach'):$ind='k';
else:$ind='pz';	
endif;

$price=get_post_meta($id,'tsena_'.$ind,1);
	
if($type=='discount'):

$price1=$price*$md;
$price2=$price-$price1;
echo round($price2);

else:

echo $price;

endif;	
 		
		
	}	
	
	
	
	
	
add_action('admin_menu', 'omr_create_menu');





function omr_create_menu() {

//создать новое меню верхнего уровня
add_menu_page('Настройки раздела Анализы', 'Настройки раздела Анализы', 'administrator',__FILE__, 'omr_settings_page');
 
//вызвать функцию register settings
add_action( 'admin_init', 'register_mysettings' );
}

function register_mysettings() {
//регистрируем наши настройки
register_setting( 'omr-settings-group', 'aboutcat' );
register_setting( 'omr-settings-group', 'about' ); 
register_setting( 'omr-settings-group', 'mdis' ); 
 
}

function omr_settings_page() {
?>
<div class="wrap">
<h2>Настройки темы</h2>
<style>
.adminka {width:88%;}
.adminshort {width:400px;}
.adminkat {width:90%; height:150px;}
textarea.adminkat {width:90%; height:40px;}
.admblock {background: #f9f9f9; border: 1px solid #ccc; padding: 10px; margin: 30px 0 30px 0}
.cart {display: block; height: 200px; width: auto;}
.carts {display: block; height: 50px; width: auto;}

.imblock{border: 1px solid #ccc; padding: 10px; margin-bottom: 20px; width: 300px; background: #fff}
.imblock img {max-width: 100%; height: auto;}
.textarea {max-width: 600px; display: block; width: 100%}
</style>
<form method="post" action="options.php">

<?php settings_fields('omr-settings-group'); ?>
<p class="submit" style="display:block; position:fixed; top:20px; right:30px; z-index:9999; ">
<input style="font-size:30px; padding:10px; height:45px;" type="submit" class="button-primary" value="<?php _e('Сохранить') ?>" />
</p>
<br>

<br>
<div class="admblock">
 	
	
<p><b>Выберите категорию анализов по умолчанию</b><br>
<p><select name="aboutcat" />
			<?php $sel_v = get_option('aboutcat'); ?>
			<?php
			 $args = array(
				'taxonomy' => 'analyzes',
				'hide_empty' => true,
				);
				$terms = get_terms( $args );
                 
                 if($terms): 
                 foreach($terms as $term):?>
                  <option value="<?php echo $term->term_id;?>" <?php selected( $sel_v, $term->term_id )?> ><?php echo $term->name;?></option>
                 <?php endforeach;
                  endif; ?>
			 
		</select> 
	
	
	
 </p>
 <div style="max-width: 400px">
<p><b>Текст для скидки</b><br>	
<textarea class="textarea" name="about" rows="10"><?php echo get_option('about'); ?></textarea> </p>
<p><b>Скидка в формате 0.1 (10%= 0.1)</b><br>	
<textarea class="textarea" name="mdis" rows="1"><?php echo get_option('mdis'); ?></textarea> </p>
  



</div><!-- admblock -->
 

</form>
</div>
<?php }
	
	
	
add_action('admin_menu', function()
 {
	add_menu_page( 'Импорт цен', 'Импорт цен', 'manage_options', 'priceimport', 'add_my_priceimport', '', 44 );
	add_menu_page( 'Проверка цен', 'Проверка цен', 'manage_options', 'pricecheck', 'add_my_check', '', 44 ); 
 
	 } );	

function add_my_check(){
?>
<h1>Проверка цен</h1>
<table cellpadding="5" border="1">
<tr>
<td>id</td>
<td>Название</td>
<td>art</td>
<td>tsena_a</td>
<td>tsena_k</td>
<td>tsena_pz</td>
</tr>
<?php 
query_posts(array('post_type'=>'tests','posts_per_page'=>-1));	
if (have_posts()) :while (have_posts()) :the_post(); $id=get_the_ID();?>
<tr>
<td><?php echo $id;?></td>
<td><?php the_title();?></td>
<td><nobr><?php echo get_post_meta($id,'art',1);?></nobr></td>
<td><?php echo get_post_meta($id,'tsena_a',1);?></td>
<td><?php echo get_post_meta($id,'tsena_k',1);?></td>
<td><?php echo get_post_meta($id,'tsena_pz',1);?></td>
</tr>
<?php endwhile;endif;?>	
</table>
<?	
}

	
function add_my_priceimport(){
?>	
<h1>Импорт цен</h1>
<p>пусто; артикул; цена-переславль; цена-киржач; цена-александров</p>
<p>http://cmd-med.ru/wp-content/a.csv</p>
<p>http://cmd-med.ru/wp-content/p.csv</p>
<style>
.myinput {display: block; border: 1px solid #ccc; height: 40px; width: 100%; background: #fff; margin: 20px 0px;}
.mybutton {height: 40px; border: 1px solid #ccc;}
</style>
<form method="post" action="">
<input type="url" placeholder="URL CSV" name="csv" class="myinput" required>
    <input type="radio" name="city" value="a" > Александров<br>
    <input type="radio" name="city" value="k" > Киржач<br>
    Подтверждаю<br>
    <input type="checkbox" name="agree" value="1" required>
<br><br>
<button class="mybutton">Загрузить</button>
</form>

<?php if($_POST['agree']){
global $wpdb;	
$row = 1; $ss=0;
if (($handle = fopen($_POST['csv'], "r")) !== FALSE) {
    while (($data = fgetcsv($handle, 1000, "~")) !== FALSE) {
        $num = count($data);
        //echo "<p> $num полей в строке $row: <br /></p>\n";
        $row++;
        
        //echo $data[0].'-'.$data[1].'-'.$data[2].'-'.$data[3].'-'.$data[4].'<br>';
        $key=$data[0];
        
        $fivesdrafts = $wpdb->get_results( "SELECT post_id FROM $wpdb->postmeta WHERE meta_key = 'art' AND meta_value = '[$key]'" );
//        $key='';
        
        if($fivesdrafts[0] && $_POST['city']) {
            try {
                if ($data[2] && is_numeric($data[2]) && $_POST['city'] == 'a') update_post_meta($fivesdrafts[0]->post_id, 'tsena_a', $data[2]);
                if ($data[2] && is_numeric($data[2]) && $_POST['city'] == 'k') update_post_meta($fivesdrafts[0]->post_id, 'tsena_k', $data[2]);
                if ($data[3] && $data[3] != '') update_post_meta($fivesdrafts[0]->post_id, 'srok', $data[3]);
                if(get_the_title($fivesdrafts[0]->post_id) != $data[1]) {
                    $post_update = [
                        'ID' => $fivesdrafts[0]->post_id,
                        'post_title' => $data[1],
                    ];
                    wp_update_post( wp_slash( $post_update ) );

                }
            }catch (Exception $e) {
                $ex = $e->getMessage();
            }

	        $post = get_post($fivesdrafts[0]->post_id);
	        $post_meta = get_post_meta($fivesdrafts[0]->post_id);
	        echo '<hr>'. get_post_meta($fivesdrafts[0]->post_id,'tsena_a',1).'='.get_post_meta($fivesdrafts[0]->post_id,'tsena_k',1).'='.get_post_meta($fivesdrafts[0]->post_id,'tsena_pz',1).'<br>';
	        echo ''. get_post_meta($fivesdrafts[0]->post_id,'srok',1).'<br>';

	        echo 'Обновлены данные в позиции "'.$fivesdrafts[0]->post_id.' арт.'.$key.' '.get_the_title($fivesdrafts[0]->post_id).'"<br>';
	        if($data[4] && $data[4] != '') {
	            try {
                    $cats = explode(";", $data[4]);
                    $cats = $cats;
                    $terms = array();
                    foreach ($cats as $cat) {
                        $c = get_term_by( 'name', $cat, 'analyzes' );
                        $terms[] = $c->term_id;
                        wp_set_post_terms( $fivesdrafts[0]->post_id, $terms, 'analyzes' );
                        $c = $c;
                    }
                }catch (Exception $e) {
                    $ex = $e->getMessage();
                }

            }
            ++$ss;
        }else{
            if($data[0] && $data[1] && $data[2] ) {
                $id = wp_insert_post(array(
                    'post_title'=>$data[1],
                    'post_type'=>'tests',
                    'post_status' => 'publish',
                    'comment_status' => 'closed',
                ));
                if($data[2] && is_numeric($data[2]) && $_POST['city'] == 'a') update_post_meta($id,'tsena_a',$data[2]);
                if($data[2] && is_numeric($data[2]) && $_POST['city'] == 'k') update_post_meta($id,'tsena_k',$data[2]);
                update_post_meta($id,'art','['.$key.']');
                if($data[3] && $data[3] != '') update_post_meta($fivesdrafts[0]->post_id,'srok',$data[3]);
                echo 'Добавлена позиция "' . $key . ' с заголовком '.$data[1].'<br>';
                if($data[4] && $data[4] != '') {
                    try {
                        $cats = explode(";", $data[4]);
                        $cats = $cats;
                        $terms = array();
                        foreach ($cats as $cat) {
                            $c = get_term_by( 'name', $cat, 'analyzes' );
                            $terms[] = $c->term_id;
                            wp_set_post_terms( $id, $terms, 'analyzes' );
                            $c = $c;
                        }
                    }catch (Exception $e) {
                        $ex = $e->getMessage();
                    }

                }

            }else {
                echo 'Позиция "' . $key . ' не найдена, нет цены или не указан город<br>';
            }
        }
        
    }
    fclose($handle);
}	
	
echo '<br>Обновлено '.$ss.' позиций';	
	
 
	
}	
 
}











 
add_action('add_meta_boxes', 'my_extra_fields', 1);

function my_extra_fields() {
	add_meta_box( 'extra_fields', 'Дополнительные поля', 'extra_fields_tests_func', 'tests', 'normal', 'high'  );
	
	global $post;

    if(!empty($post))
    {
       echo  $pageTemplate = get_post_meta($post->ID, '_wp_page_template', true);

        if($pageTemplate == 'analiz.php' )
        {
         add_meta_box( 'extra_fields', 'Параметр SEO  ', 'extra_fields_tests_func', 'page', 'normal', 'high'  );    
        }
    }
	
	
	}

// код блока
function extra_fields_tests_func( $post )
{
?>
<style>
.madblock {max-width: 600px; border: 1px solid #ccc; padding: 20px; background: #fff; margin: 0px 0px 30px 0px;}
.ordertable {border-collapse: collapse; padding: 0px; margin: 0px 0px 30px 0px; width: 100% }
.ordertable td {padding: 10px; border: 1px solid #ccc; }

.madblock input, .madblock textarea {border: 1px solid #aaa; padding: 10px; display: block; width: 100%; margin-bottom: 10px;}
.paramli {display: flex; border: 1px solid #ccc; height: 40px; margin: 3px 0; position: relative; padding: 5px 60px 5px 5px; background: #f3f3f3}

.paramli textarea{width: 40%;}
.paramli input{width: 20%}
.paramli textarea, .paramli input {display: block; height: 40px; margin: 0px 3px; border: 0px solid #ccc; outline: none; background: #fff;}
.adddel {position: absolute; right: 0px; top: 0px; height: 100%; width: 50px; display: flex; align-items: center; justify-content: center}
.row {display: flex; }
.row>.col {width: 50%; padding: 10px;}
.dimblock {max-width: 1000px;}
.ads {margin: 20px; border: 1px solid #000; padding: 20px;}
</style>
<div class="dimblock">
<div class="ads"> 
<h1>Александров</h1>
<p>
<b>Title</b><Br />
<textarea name="extra[title_a]" style="width: 100%" rows="1" placeholder="Название"><?php echo get_post_meta($post->ID,'title_a',1);?></textarea>
</p>
<p>
<b>KeyWords</b><Br />
<textarea name="extra[keywords_a]" style="width: 100%" rows="7" placeholder="Название"><?php echo get_post_meta($post->ID,'keywords_a',1);?></textarea>
</p>
<p>
<b>Description</b><Br />
<textarea name="extra[description_a]" style="width: 100%" rows="7" placeholder="Название"><?php echo get_post_meta($post->ID,'description_a',1);?></textarea>
</p>
 
</div>
<div class="ads">
<h1>Киржач</h1>
<p>
<b>Title</b><Br />
<textarea name="extra[title_k]" style="width: 100%" rows="1" placeholder="Название"><?php echo get_post_meta($post->ID,'title_k',1);?></textarea>
</p>
<p>
<b>KeyWords</b><Br />
<textarea name="extra[keywords_k]" style="width: 100%" rows="7" placeholder="Название"><?php echo get_post_meta($post->ID,'keywords_k',1);?></textarea>
</p>
<p>
<b>Description</b><Br />
<textarea name="extra[description_k]" style="width: 100%" rows="7" placeholder="Название"><?php echo get_post_meta($post->ID,'description_k',1);?></textarea>
</p>
 
</div>
<div class="ads">
<h1>Переславль-Залесский</h1>
<p>
<b>Title</b><Br />
<textarea name="extra[title_pz]" style="width: 100%" rows="1" placeholder="Название"><?php echo get_post_meta($post->ID,'title_pz',1);?></textarea>
</p>
<p>
<b>KeyWords</b><Br />
<textarea name="extra[keywords_pz]" style="width: 100%" rows="7" placeholder="Название"><?php echo get_post_meta($post->ID,'keywords_pz',1);?></textarea>
</p>
<p>
<b>Description</b><Br />
<textarea name="extra[description_pz]" style="width: 100%" rows="7" placeholder="Название"><?php echo get_post_meta($post->ID,'description_pz',1);?></textarea>
</p>
 </div>
</div>
<input type="hidden" name="extra_fields_nonce" value="<?php echo wp_create_nonce(__FILE__); ?>" />
<?php
}

 
// включаем обновление полей при сохранении
add_action('save_post', 'my_extra_fields_update', 0);
 
 
 /* Сохраняем данные, при сохранении поста */
function my_extra_fields_update( $post_id ){
	if ( !wp_verify_nonce($_POST['extra_fields_nonce'], __FILE__) ) return false; // проверка
	if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE  ) return false; // если это автосохранение
	if ( !current_user_can('edit_post', $post_id) ) return false; // если юзер не имеет право редактировать запись

		
    
    if($_POST['params']):update_post_meta($post_id,'params',$_POST['params']);else:delete_post_meta($post_id,'params');endif;

     if( !isset($_POST['extra']) ) return false;

	// Все ОК! Теперь, нужно сохранить/удалить данные
	$_POST['extra'] = array_map('trim', $_POST['extra']);
	foreach( $_POST['extra'] as $key=>$value ){
		if( empty($value) ){
			delete_post_meta($post_id, $key); // удаляем поле если значение пустое
			continue;
		}

		update_post_meta($post_id, $key, $value); // add_post_meta() работает автоматически
	}
	return $post_id;
}














 
function my_analyzes_addimage_meta_field($term) {
  	 $t_id = $term->term_id;
  	$r=get_term_meta($term->term_id);
  	 wp_enqueue_media();
  	 print_r($_POST);
  	
  	  ?>
  	 
<tr class="form-field">
<th scope="row" valign="top"><label>Александров</label></th>
<td >
<div style="max-width: 800px">
 
<p><b>Текст сверху</b><br>
<?php
$args = array( 'wpautop' => 1,
	'media_buttons' => 1,
	'textarea_name' => 'extra[text_1_a]',
	'textarea_rows' => 8,
	'tabindex'      => null,
	'editor_class'  => 'final',
	'teeny'         => 0,
	'dfw'           => 1,
	'tinymce'       => 1,
	'quicktags'     => 1,
	'drag_drop_upload' => false
);
wp_editor(get_term_meta($term->term_id,'text_1_a',true), 'text_1_a', $args);
?>
</p> 
<p><b>Текст снизу</b><br>
<?php
$args = array( 'wpautop' => 1,
	'media_buttons' => 1,
	'textarea_name' => 'extra[text_2_a]',
	'textarea_rows' => 8,
	'tabindex'      => null,
	'editor_class'  => 'final',
	'teeny'         => 0,
	'dfw'           => 1,
	'tinymce'       => 1,
	'quicktags'     => 1,
	'drag_drop_upload' => false
);
wp_editor(get_term_meta($term->term_id,'text_2_a',true), 'text_2_a', $args);
?>
</p>
<p><b>Title</b><br>
<textarea name="extra[title_a]"   style="width: 100%"><?php echo get_term_meta($term->term_id,'title_a',true);?></textarea>			 
</p>
<p><b>keywords</b><br>
<textarea name="extra[keywords_a]" rows="6"  style="width: 100%"><?php echo get_term_meta($term->term_id,'keywords_a',true);?></textarea>			 
</p>
<p><b>description</b><br>
<textarea name="extra[description_a]" rows="6"  style="width: 100%"><?php echo get_term_meta($term->term_id,'description_a',true);?></textarea>			 
</p>
</div>
</td>
</tr>
<tr class="form-field">
<th scope="row" valign="top"><label>Киржач</label></th>
<td >
<div style="max-width: 800px">
 
<p><b>Текст сверху</b><br>
<?php
$args = array( 'wpautop' => 1,
	'media_buttons' => 1,
	'textarea_name' => 'extra[text_1_k]',
	'textarea_rows' => 8,
	'tabindex'      => null,
	'editor_class'  => 'final',
	'teeny'         => 0,
	'dfw'           => 1,
	'tinymce'       => 1,
	'quicktags'     => 1,
	'drag_drop_upload' => false
);
wp_editor(get_term_meta($term->term_id,'text_1_k',true), 'text_1_k', $args);
?>
</p> 
<p><b>Текст снизу</b><br>
<?php
$args = array( 'wpautop' => 1,
	'media_buttons' => 1,
	'textarea_name' => 'extra[text_2_k]',
	'textarea_rows' => 8,
	'tabindex'      => null,
	'editor_class'  => 'final',
	'teeny'         => 0,
	'dfw'           => 1,
	'tinymce'       => 1,
	'quicktags'     => 1,
	'drag_drop_upload' => false
);
wp_editor(get_term_meta($term->term_id,'text_2_k',true), 'text_2_k', $args);
?>
</p>
<p><b>Title</b><br>
<textarea name="extra[title_k]"   style="width: 100%"><?php echo get_term_meta($term->term_id,'title_k',true);?></textarea>			 
</p>
<p><b>keywords</b><br>
<textarea name="extra[keywords_k]" rows="6"  style="width: 100%"><?php echo get_term_meta($term->term_id,'keywords_k',true);?></textarea>			 
</p>
<p><b>description</b><br>
<textarea name="extra[description_k]" rows="6"  style="width: 100%"><?php echo get_term_meta($term->term_id,'description_k',true);?></textarea>			 
</p>
</div>
</td>
</tr>	 	
<tr class="form-field">
<th scope="row" valign="top"><label>Переславль-Залесский</label></th>
<td >
<div style="max-width: 800px">
 
<p><b>Текст сверху</b><br>
<?php
$args = array( 'wpautop' => 1,
	'media_buttons' => 1,
	'textarea_name' => 'extra[text_1_pz]',
	'textarea_rows' => 8,
	'tabindex'      => null,
	'editor_class'  => 'final',
	'teeny'         => 0,
	'dfw'           => 1,
	'tinymce'       => 1,
	'quicktags'     => 1,
	'drag_drop_upload' => false
);
wp_editor(get_term_meta($term->term_id,'text_1_pz',true), 'text_1_pz', $args);
?>
</p> 
<p><b>Текст снизу</b><br>
<?php
$args = array( 'wpautop' => 1,
	'media_buttons' => 1,
	'textarea_name' => 'extra[text_2_pz]',
	'textarea_rows' => 8,
	'tabindex'      => null,
	'editor_class'  => 'final',
	'teeny'         => 0,
	'dfw'           => 1,
	'tinymce'       => 1,
	'quicktags'     => 1,
	'drag_drop_upload' => false
);
wp_editor(get_term_meta($term->term_id,'text_2_pz',true), 'text_2_pz', $args);
?>
</p>
<p><b>Title</b><br>
<textarea name="extra[title_pz]"   style="width: 100%"><?php echo get_term_meta($term->term_id,'title_pz',true);?></textarea>			 
</p>
<p><b>keywords</b><br>
<textarea name="extra[keywords_pz]" rows="6"  style="width: 100%"><?php echo get_term_meta($term->term_id,'keywords_pz',true);?></textarea>			 
</p>
<p><b>description</b><br>
<textarea name="extra[description_pz]" rows="6"  style="width: 100%"><?php echo get_term_meta($term->term_id,'description_pz',true);?></textarea>			 
</p>
</div>
</td>
</tr> 
 	
<?php }
add_action( 'analyzes_edit_form_fields', 'my_analyzes_addimage_meta_field', 10, 2 );
 


function save_taxonomy_custom_meta( $term_id ) {
	
	if ( isset( $_POST['subcats'] ) ) {
		$t_id = $term_id;
		update_term_meta($t_id, 'subcats',$_POST['subcats']);
		 
		
	}
	if ( isset( $_POST['img1'] ) ) {
		$t_id = $term_id;
		update_term_meta($t_id, 'img1',$_POST['img1']);
		 
		
	}
	
	if ( isset( $_POST['extra'] ) ) {
	 
	foreach( $_POST['extra'] as $key=>$value){
	 update_term_meta( $term_id, $key,$value);	
	}
	}
	
	
}  
add_action( 'edited_analyzes', 'save_taxonomy_custom_meta', 10, 2 );
add_action( 'created_analyzes', 'save_taxonomy_custom_meta', 10, 2 );
