<?php
require_once ABSPATH.'wp-admin/includes/image.php';
function p($h){return "<!-- wp:paragraph -->\n<p>$h</p>\n<!-- /wp:paragraph -->\n";}
update_option('blogname','Pieces of Quỳnh Anh'); update_option('blogdescription','Xin chào, mình là Quỳnh Anh');
$about=get_page_by_path('gioi-thieu'); wp_update_post(['ID'=>$about->ID,'post_content'=>p('Xin chào, mình là Quỳnh Anh!').p('Blog và podcast "Quỳnh" là một mảnh ghép nhỏ của mình. Cảm ơn bạn đã ghé thăm nhà mình.')]);
$c=get_page_by_path('lien-he'); wp_update_post(['ID'=>$c->ID,'post_content'=>p('Email: <a href="mailto:piecesofquynhanh@gmail.com">piecesofquynhanh@gmail.com</a>').p('Facebook: <a href="https://www.facebook.com/quyzhazh">Quynh Vu</a>').p('Telegram: <a href="https://t.me/vuquynhanh">t.me/vuquynhanh</a>').p('Podcast: <a href="https://open.spotify.com/show/320F5QUZe97CbsZJ1eIc0I">Quỳnh trên Spotify</a>')]);
$cat=get_category_by_slug('phong-cach-song')->term_id; $u=get_users(['role'=>'administrator','number'=>1])[0]->ID;
if(!get_page_by_path('podcast-quynh-anh-o-ha-noi',OBJECT,'post')) wp_insert_post(['post_author'=>$u,'post_status'=>'publish','post_title'=>'Podcast: Quỳnh Anh ở Hà Nội','post_name'=>'podcast-quynh-anh-o-ha-noi','post_category'=>[$cat],'post_date'=>'2021-08-31 09:00:00','post_content'=>p('Tập đầu tiên của podcast "Quỳnh", đăng ngày 31/08/2021.')."<!-- wp:embed {\"url\":\"https://open.spotify.com/show/320F5QUZe97CbsZJ1eIc0I\"} -->\n<figure class=\"wp-block-embed\"><div class=\"wp-block-embed__wrapper\">\nhttps://open.spotify.com/show/320F5QUZe97CbsZJ1eIc0I\n</div></figure>\n<!-- /wp:embed -->"]);
$post=get_page_by_path('mot-sang-di-bo-trong-thung-lung',OBJECT,'post');
if($post){ $up=wp_upload_dir(); $dst=$up['path'].'/quynh-anh-chuyen-di-2021.jpg'; copy(getenv('PHOTO'),$dst);
 $a=wp_insert_attachment(['post_mime_type'=>'image/jpeg','post_title'=>'Chuyến đi tháng 10/2021','post_status'=>'inherit'],$dst,$post->ID);
 wp_update_attachment_metadata($a,wp_generate_attachment_metadata($a,$dst)); update_post_meta($a,'_wp_attachment_image_alt','Quỳnh Anh trong chuyến đi tháng 10/2021'); set_post_thumbnail($post->ID,$a);
 wp_update_post(['ID'=>$post->ID,'post_title'=>'Chuyến đi tháng 10/2021','post_name'=>'chuyen-di-thang-10-2021','post_excerpt'=>'Vài bức ảnh trong chuyến đi tháng 10 năm 2021.','post_content'=>p('Vài bức ảnh trong chuyến đi tháng 10 năm 2021.')]); }
echo 'ok';
