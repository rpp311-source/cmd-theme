<meta charset="utf-8" />
<?php
require_once( $_SERVER['DOCUMENT_ROOT'] . '/wp-load.php' );
global $wpdb;
$fivesdrafts = $wpdb->get_results("SELECT * FROM $wpdb->posts WHERE post_status = 'publish' AND post_type = 'tests'");
//print_r($fivesdrafts);
if($fivesdrafts ):
$all=array();
foreach ($fivesdrafts as $fivesdraft) {
	 
	$all[]['name']=$fivesdraft->post_name;
	 
}

echo json_encode($all);

endif;