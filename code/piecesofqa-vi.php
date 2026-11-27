<?php
/** Plugin Name: Pieces of QA - Việt hoá chữ của theme Graceful */
add_filter('gettext', function ($t, $s, $d) {
	if ($d !== 'graceful' && $d !== 'graceful-aspire-blog') return $t;
	$map = array(
		'Continue Reading' => 'Đọc tiếp', 'Continue reading' => 'Đọc tiếp', 'continue reading' => 'Đọc tiếp', 'Read More' => 'Đọc tiếp', 'read more' => 'Đọc tiếp',
		' - By' => ' - Đăng bởi', 'By' => 'Đăng bởi', 'by' => 'đăng bởi', 'Skip to content' => 'Đến nội dung chính', 'Search...' => 'Tìm kiếm...', 'Search &hellip;' => 'Tìm kiếm...',
		'Previous' => 'Bài trước', 'Next' => 'Bài sau', 'Previous Post' => 'Bài trước', 'Next Post' => 'Bài sau', 'Newer Posts' => 'Bài mới hơn', 'Older Posts' => 'Bài cũ hơn',
		'You May Also Like' => 'Bài liên quan', 'Related Posts' => 'Bài liên quan', 'Category' => 'Chuyên mục', 'All Posts' => 'Tất cả bài viết',
	);
	return $map[$s] ?? $t;
}, 10, 3);
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
add_action('wp_head', function () {
	echo '<style>@media(min-width:769px) and (max-width:1100px){#site-menu>li>a{padding-left:7px!important;padding-right:7px!important;font-size:11px!important;letter-spacing:0!important}#site-menu{padding-right:40px}}</style>';
}, 99);

// Ảnh dọc ở danh sách bài: cắt khung 4:3 để không chiếm cả màn hình.
add_action('wp_head', function(){ echo '<style>article.content-post .site-images>a img{width:100%;aspect-ratio:4/3;object-fit:cover;object-position:center 35%}body.single article.content-post .site-images img{width:100%;max-height:560px;object-fit:cover;object-position:center 35%}</style>'; }, 99);
