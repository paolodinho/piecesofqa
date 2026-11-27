<?php
$u=get_users(['role'=>'administrator','number'=>1])[0];
wp_update_user(['ID'=>$u->ID,'display_name'=>'Pieces of QA','nickname'=>'Pieces of QA','locale'=>'']);
foreach(get_posts(['post_type'=>['post','page'],'numberposts'=>-1]) as $p) wp_update_post(['ID'=>$p->ID,'post_author'=>$u->ID]);
$h=fn($t)=>['content'=>"<!-- wp:heading -->\n<h2 class=\"widget-title\">$t</h2>\n<!-- /wp:heading -->"];
update_option('widget_search',[2=>['title'=>''],'_multiwidget'=>1]);
update_option('widget_recent-posts',[2=>['title'=>'Bài mới','number'=>5],'_multiwidget'=>1]);
update_option('widget_categories',[2=>['title'=>'Chuyên mục','count'=>0,'hierarchical'=>0,'dropdown'=>0],'_multiwidget'=>1]);
$s=get_option('sidebars_widgets');
foreach($s as $k=>$v) if(is_array($v)) $s[$k]=[];
$s['sidebar-right']=['search-2','recent-posts-2','categories-2'];
update_option('sidebars_widgets',$s);
echo 'ok';
