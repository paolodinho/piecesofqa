<?php
$u=get_users(['role'=>'administrator','number'=>1])[0];
$a=(int)get_post_field('post_author',get_page_by_path('podcast-quynh-anh-o-ha-noi',OBJECT,'post')->ID) ?: $u->ID;
wp_update_user(['ID'=>$a,'display_name'=>'Quỳnh Anh','nickname'=>'Quỳnh Anh']);
global $wpdb; foreach(get_posts(['post_type'=>['post','attachment'],'post_status'=>'any','numberposts'=>-1]) as $p){ if(!$p->post_author){ $wpdb->update($wpdb->posts,['post_author'=>$a],['ID'=>$p->ID]); clean_post_cache($p->ID);} }
$h=get_page_by_path('thoi-quen-ngu-dung-gio-trong-mot-thang',OBJECT,'post');
wp_update_post(['ID'=>$h->ID,'post_date'=>'2021-01-01 09:00:00','post_date_gmt'=>get_gmt_from_date('2021-01-01 09:00:00'),'edit_date'=>true]);
echo "ok author $a";
