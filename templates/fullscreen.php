<?php
/**
 * MochiTree 全屏页面模板。
 *
 * 直接输出插件内完整的 app/index.html，不加载主题的页头、页脚与侧栏，
 * 保证 3D 装置以全屏方式运行（与原项目功能一致）。
 *
 * 通过页面属性选择「MochiTree 全屏（无主题页头页脚）」即可使用。
 *
 * @package MochiTree
 */

defined( 'ABSPATH' ) || exit;

$mochi_tree_app_file = MOCHI_TREE_PATH . 'app/index.html';

if ( ! is_readable( $mochi_tree_app_file ) ) {
	wp_die(
		esc_html( 'MochiTree 应用文件缺失：请重新安装插件。' ),
		'MochiTree',
		array( 'response' => 500 )
	);
}

$mochi_tree_html = file_get_contents( $mochi_tree_app_file );

if ( false === stripos( $mochi_tree_html, '<base' ) ) {
	$mochi_tree_base = '<base href="' . esc_url( MOCHI_TREE_URL . 'app/' ) . '" />';
	$mochi_tree_html = str_replace( '<head>', '<head>' . $mochi_tree_base, $mochi_tree_html );
}

if ( ! headers_sent() ) {
	header( 'Content-Type: text/html; charset=utf-8' );
	header( 'X-Content-Type-Options: nosniff' );
}

echo $mochi_tree_html;
exit;
