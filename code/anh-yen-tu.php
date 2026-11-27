<?php
require_once ABSPATH.'wp-admin/includes/image.php';
$post=get_page_by_path('lich-trinh-hai-ngay-o-vung-nui',OBJECT,'post'); if(!$post) exit('no post');
$up=wp_upload_dir(); $dst=$up['path'].'/quynh-anh-yen-tu-2026.jpg'; copy(getenv('PHOTO'),$dst);
$a=wp_insert_attachment(['post_mime_type'=>'image/jpeg','post_title'=>'Yên Tử, tháng 10/2026','post_status'=>'inherit'],$dst,$post->ID);
wp_update_attachment_metadata($a,wp_generate_attachment_metadata($a,$dst)); update_post_meta($a,'_wp_attachment_image_alt','Quỳnh Anh ở Yên Tử, tháng 10/2026'); set_post_thumbnail($post->ID,$a);
$t='Ảnh chụp trên Yên Tử, tháng 10 năm 2026.';
wp_update_post(['ID'=>$post->ID,'post_title'=>'Yên Tử, tháng 10/2026','post_name'=>'yen-tu-thang-10-2026','post_date'=>'2026-10-16 22:52:00','post_date_gmt'=>get_gmt_from_date('2026-10-16 22:52:00'),'post_excerpt'=>$t,'post_content'=>"<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->"]);
echo 'ok';
