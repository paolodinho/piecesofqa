<?php
require_once ABSPATH.'wp-admin/includes/image.php';
function poq_att($n,$pid,$alt){
  $had=get_posts(['post_type'=>'attachment','meta_key'=>'_poq_src','meta_value'=>$n,'post_status'=>'inherit','fields'=>'ids']); if($had) return $had[0];
  $up=wp_upload_dir(); $dst=$up['path']."/quynh-anh-$n.jpg"; copy(getenv('PHOTOS')."/poq-$n.jpg",$dst);
  $a=wp_insert_attachment(['post_mime_type'=>'image/jpeg','post_title'=>$alt,'post_status'=>'inherit'],$dst,$pid);
  wp_update_attachment_metadata($a,wp_generate_attachment_metadata($a,$dst));
  update_post_meta($a,'_wp_attachment_image_alt',$alt); update_post_meta($a,'_poq_src',$n); return $a;
}
// slug cũ (hoặc rỗng = bài mới), tiêu đề, chuyên mục, ngày, câu dẫn, ảnh đại diện (rỗng = giữ), ảnh trong bài, alt
$bai=[
 ['chuyen-di-thang-10-2021','Chuyến đi tháng 10/2021','du-lich','2021-10-13 09:00:00','Vài bức ảnh trong chuyến đi tháng 10 năm 2021.','',['67','60'],'Cảnh trong chuyến đi tháng 10/2021'],
 ['yen-tu-thang-10-2026','Yên Tử, tháng 10/2026','du-lich','2026-10-16 22:52:00','Ảnh chụp trên Yên Tử, tháng 10 năm 2026.','',['07'],'Quỳnh Anh bên mốc Yên Tử 1068 m'],
 ['','Bên bờ nước ngày nhiều mây','du-lich','2026-09-23 09:00:00','Ảnh chụp ngày 23 tháng 9 năm 2026.','08',['10'],'Quỳnh Anh bên bờ nước ngày nhiều mây'],
 ['phoi-do-di-lam-voi-nam-mon-co-ban','Áo trắng và áo kẻ đỏ','thoi-trang','2026-11-07 22:48:00','Áo khoác trắng mỏng, áo kẻ đỏ và kính râm.','02',['01','03'],'Quỳnh Anh mặc áo khoác trắng và áo kẻ đỏ'],
 ['','Xuống phố ngày 30/4','thoi-trang','2025-04-30 09:00:00','Áo khoác nâu, quần jeans và lá cờ đỏ sao vàng, ngày 30 tháng 4 năm 2025.','37',[],'Quỳnh Anh cầm cờ trên phố ngày 30/4'],
 ['bua-toi-nhanh-voi-rau-theo-mua','Ăn gì trong chuyến đi tháng 10/2021','do-an','2021-10-13 10:00:00','Những món đã ăn trong chuyến đi tháng 10 năm 2021.','64',['49','68','65','59','58'],'Món ăn trong chuyến đi tháng 10/2021'],
 ['don-lai-goc-lam-viec-cuoi-tuan','Cà phê và một buổi xem trưng bày','phong-cach-song','2021-10-13 11:00:00','Một tách cà phê và một không gian trưng bày, tháng 10 năm 2021.','55',['57'],'Cà phê và không gian trưng bày'],
 ['','Hiến tóc, tháng 6/2026','phong-cach-song','2026-06-03 09:00:00','Lọn tóc được cắt để hiến, ngày 3 tháng 6 năm 2026.','24',[],'Lọn tóc được cắt để hiến'],
];
foreach($bai as [$slug,$t,$cat,$date,$text,$thumb,$imgs,$alt]){
  $old=get_page_by_path($slug?:sanitize_title($t),OBJECT,'post');
  $arr=['post_title'=>$t,'post_name'=>sanitize_title($t),'post_status'=>'publish','post_type'=>'post','post_date'=>$date,'post_date_gmt'=>get_gmt_from_date($date),'edit_date'=>true,'post_excerpt'=>$text,'post_category'=>[get_category_by_slug($cat)->term_id]];
  if($old) $arr['ID']=$old->ID;
  $id=wp_insert_post($arr+['post_content'=>$text]);
  $c="<!-- wp:paragraph -->\n<p>$text</p>\n<!-- /wp:paragraph -->";
  $blk=[]; foreach($imgs as $n){ $a=poq_att($n,$id,$alt); $u=wp_get_attachment_image_url($a,'large');
    $blk[]="<!-- wp:image {\"id\":$a,\"sizeSlug\":\"large\"} -->\n<figure class=\"wp-block-image size-large\"><img src=\"$u\" alt=\"$alt\" class=\"wp-image-$a\"/></figure>\n<!-- /wp:image -->"; }
  if(count($blk)>1) $c.="\n<!-- wp:gallery {\"linkTo\":\"none\"} -->\n<figure class=\"wp-block-gallery has-nested-images columns-default is-cropped\">".implode("\n",$blk)."</figure>\n<!-- /wp:gallery -->";
  elseif($blk) $c.="\n".$blk[0];
  wp_update_post(['ID'=>$id,'post_content'=>$c]);
  if($thumb) set_post_thumbnail($id,poq_att($thumb,$id,$alt));
  echo "$id $t\n";
}
