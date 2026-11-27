<?php
require_once ABSPATH.'wp-admin/includes/image.php';
update_option('blogname','Pieces of QA'); update_option('blogdescription','Blog cá nhân của tôi');
update_option('timezone_string','Asia/Ho_Chi_Minh'); update_option('date_format','d/m/Y');
update_option('default_comment_status','closed');
foreach(get_posts(['post_type'=>['post','page'],'post_status'=>'any','numberposts'=>-1]) as $p) wp_delete_post($p->ID,true);
$cats=['du-lich'=>'Du lịch','phong-cach-song'=>'Phong cách sống','suc-khoe'=>'Sức khỏe','thoi-trang'=>'Thời trang','do-an'=>'Đồ ăn'];
$ids=[]; foreach($cats as $s=>$n){$t=term_exists($s,'category')?:wp_insert_term($n,'category',['slug'=>$s]);$ids[$s]=(int)$t['term_id'];}
$posts=[
 ['du-lich','Một sáng đi bộ trong thung lũng','Đường mòn buổi sớm vắng người, sương còn đọng trên cỏ. Bài này ghi lại lịch trình, thời điểm đi và vài thứ nên mang theo.'],
 ['phong-cach-song','Dọn lại góc làm việc cuối tuần','Bớt đồ trên bàn, thêm một chậu cây và đổi hướng đèn. Ba thay đổi nhỏ giúp góc làm việc gọn hơn.'],
 ['suc-khoe','Thói quen ngủ đúng giờ trong một tháng','Giữ giờ ngủ và giờ dậy cố định, cất điện thoại trước khi lên giường. Đây là ghi chép sau bốn tuần.'],
 ['thoi-trang','Phối đồ đi làm với năm món cơ bản','Sơ mi trắng, quần ống đứng, áo khoác mỏng, giày bệt và túi vải đủ cho cả tuần làm việc.'],
 ['do-an','Bữa tối nhanh với rau theo mùa','Rau theo mùa, một ít đậu phụ và nước sốt mè. Nấu trong khoảng hai mươi phút.'],
 ['du-lich','Lịch trình hai ngày ở vùng núi','Ngày đầu đi chợ phiên và bản làng, ngày hai ngắm bình minh trên đèo rồi về.'],
];
$up=wp_upload_dir(); $i=0; global $argv_dir;
foreach($posts as $i=>$p){
 $body="<!-- wp:paragraph -->\n<p>{$p[2]}</p>\n<!-- /wp:paragraph -->\n<!-- wp:paragraph -->\n<p>Đây là bài viết mẫu để xem bố cục. Chủ blog thay bằng nội dung và hình ảnh thật trong mục Bài viết của trang quản trị.</p>\n<!-- /wp:paragraph -->";
 $id=wp_insert_post(['post_title'=>$p[1],'post_name'=>sanitize_title($p[1]),'post_content'=>$body,'post_excerpt'=>$p[2],'post_status'=>'publish','post_category'=>[$ids[$p[0]]],'post_date'=>date('Y-m-d H:i:s',strtotime("2026-11-26 09:00 -$i days"))]);
 $f='anh-mau-'.($i+1).'.jpg'; $dst=$up['path'].'/'.$f; copy(getenv('IMGDIR').'/'.$f,$dst);
 $a=wp_insert_attachment(['post_mime_type'=>'image/jpeg','post_title'=>$p[1],'post_status'=>'inherit'],$dst,$id);
 wp_update_attachment_metadata($a,wp_generate_attachment_metadata($a,$dst)); update_post_meta($a,'_wp_attachment_image_alt',$p[1]); set_post_thumbnail($id,$a);
}
$pages=[];
foreach(['gioi-thieu'=>['Giới thiệu','Pieces of QA là blog cá nhân ghi lại những chuyến đi, thói quen sống, sức khỏe, trang phục và món ăn. Phần này chờ chủ blog viết lời giới thiệu.'],'lien-he'=>['Liên hệ','Thông tin liên hệ (email, mạng xã hội) chờ chủ blog bổ sung.']] as $s=>$v)
 $pages[$s]=wp_insert_post(['post_type'=>'page','post_title'=>$v[0],'post_name'=>$s,'post_content'=>"<!-- wp:paragraph -->\n<p>{$v[1]}</p>\n<!-- /wp:paragraph -->",'post_status'=>'publish']);
$old=wp_get_nav_menu_object('Menu chính'); if($old) wp_delete_nav_menu($old->term_id);
$m=wp_create_nav_menu('Menu chính');
wp_update_nav_menu_item($m,0,['menu-item-title'=>'Trang chủ','menu-item-url'=>home_url('/'),'menu-item-type'=>'custom','menu-item-status'=>'publish']);
foreach($cats as $s=>$n) wp_update_nav_menu_item($m,0,['menu-item-title'=>$n,'menu-item-object'=>'category','menu-item-object-id'=>$ids[$s],'menu-item-type'=>'taxonomy','menu-item-status'=>'publish']);
foreach($pages as $s=>$pid) wp_update_nav_menu_item($m,0,['menu-item-title'=>get_the_title($pid),'menu-item-object'=>'page','menu-item-object-id'=>$pid,'menu-item-type'=>'post_type','menu-item-status'=>'publish']);
$loc=[]; foreach(array_keys(get_registered_nav_menus()) as $l) if($l!=='special-links' && $l!=='top') { if(stripos($l,'main')!==false) $loc[$l]=$m; }
set_theme_mod('nav_menu_locations',$loc);
$o=get_option('graceful_aspire_blog_options',[]); $o['special_links_show']=false; $o['aspirepost_slider_show']=true; update_option('graceful_aspire_blog_options',$o);
echo json_encode([get_registered_nav_menus(),$loc]);
