<?php
/**
 * Plugin Name: MochiTree — 3D 麻薯树装置
 * Plugin URI:  https://github.com/xjsbx8/mochi-tree
 * Description: 把 MochiTree 单文件 3D 装置艺术页以插件方式部署到 WordPress。使用短代码 [mochi_tree] 嵌入任意页面，或在页面属性中选择「MochiTree 全屏」模板获得无主题页头页脚的沉浸页面。three.js、MediaPipe Hands 与 canvas-confetti 均已本地化到插件内，运行时不依赖外部 CDN。
 * Version:     1.2.3
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Author:      xjsbx8
 * Author URI:  https://github.com/xjsbx8
 * License:     MIT
 * License URI: https://opensource.org/licenses/MIT
 * Text Domain: mochi-tree
 *
 * @package MochiTree
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'MOCHI_TREE_VERSION' ) ) {
	define( 'MOCHI_TREE_VERSION', '1.2.3' );
	define( 'MOCHI_TREE_FILE', __FILE__ );
	define( 'MOCHI_TREE_PATH', plugin_dir_path( __FILE__ ) );
	define( 'MOCHI_TREE_URL', plugin_dir_url( __FILE__ ) );
	define( 'MOCHI_TREE_OPTION', 'mochi_tree_settings' );
	define( 'MOCHI_TREE_TEMPLATE', 'mochi-tree-fullscreen' );
}

/**
 * 默认设置。
 *
 * @return array
 */
function mochi_tree_get_defaults() {
	return array(
		'default_height'      => '100vh',
		'lazy'                => 1,
		'fullscreen_template' => 1,
	);
}

/**
 * 清洗短代码里的 CSS 高度/宽度，只允许安全的长度写法。
 *
 * @param mixed  $value    原始值。
 * @param string $fallback 兜底值。
 * @return string
 */
function mochi_tree_sanitize_css_length( $value, $fallback ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return $fallback;
	}
	if ( ctype_digit( $value ) ) {
		return (int) $value . 'px';
	}
	$units = array( '%', 'px', 'vh', 'vw', 'vmin', 'vmax', 'rem', 'em' );
	foreach ( $units as $unit ) {
		$unit_length = strlen( $unit );
		if ( strlen( $value ) <= $unit_length ) {
			continue;
		}
		if ( substr( $value, -$unit_length ) !== $unit ) {
			continue;
		}
		$number = trim( substr( $value, 0, -$unit_length ) );
		if ( ! is_numeric( $number ) ) {
			continue;
		}
		$number = (float) $number;
		if ( $number <= 0 || $number > 10000 ) {
			continue;
		}
		return $number . $unit;
	}
	return $fallback;
}

/**
 * 读取插件设置（含默认值兜底）。
 *
 * @return array
 */
function mochi_tree_get_settings() {
	$defaults = mochi_tree_get_defaults();
	$saved    = get_option( MOCHI_TREE_OPTION, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$settings = array_merge( $defaults, $saved );

	$settings['default_height']      = mochi_tree_sanitize_css_length( $settings['default_height'], $defaults['default_height'] );
	$settings['lazy']                = empty( $settings['lazy'] ) ? 0 : 1;
	$settings['fullscreen_template'] = empty( $settings['fullscreen_template'] ) ? 0 : 1;

	return $settings;
}

/**
 * 短代码 [mochi_tree]，输出同源 iframe 承载 3D 装置。
 *
 * 可用属性：
 *   height  高度，如 100vh / 720px / 900（数字按 px）
 *   width   宽度，默认 100%
 *   title   iframe 标题（无障碍）
 *   loading lazy / eager
 *   class   额外 CSS 类名
 *
 * @param array  $atts    属性。
 * @param string $content 短代码内容（未使用）。
 * @param string $tag     短代码名（未使用）。
 * @return string
 */
function mochi_tree_shortcode( $atts = array(), $content = '', $tag = '' ) {
	$settings = mochi_tree_get_settings();

	$atts = shortcode_atts(
		array(
			'height'  => $settings['default_height'],
			'width'   => '100%',
			'title'   => 'MochiTree 3D 装置',
			'loading' => $settings['lazy'] ? 'lazy' : 'eager',
			'class'   => '',
		),
		$atts,
		'mochi_tree'
	);

	$app_file = MOCHI_TREE_PATH . 'app/index.html';
	if ( ! file_exists( $app_file ) ) {
		if ( current_user_can( 'manage_options' ) ) {
			return '<div class="mochi-tree-error">MochiTree：缺少 app/index.html，请重新安装插件。</div>';
		}
		return '';
	}

	$height  = mochi_tree_sanitize_css_length( $atts['height'], $settings['default_height'] );
	$width   = mochi_tree_sanitize_css_length( $atts['width'], '100%' );
	$loading = ( 'eager' === $atts['loading'] ) ? 'eager' : 'lazy';
	$src     = add_query_arg( 'ver', MOCHI_TREE_VERSION, MOCHI_TREE_URL . 'app/index.html' );

	$classes = array( 'mochi-tree-embed' );
	if ( ! empty( $atts['class'] ) ) {
		foreach ( explode( ' ', (string) $atts['class'] ) as $token ) {
			$token = sanitize_html_class( $token );
			if ( '' !== $token ) {
				$classes[] = $token;
			}
		}
	}

	$html  = '<div class="' . esc_attr( implode( ' ', $classes ) ) . '" style="position:relative;width:' . esc_attr( $width ) . ';max-width:100%;overflow:hidden;background:#06090a;">';
	$html .= '<iframe class="mochi-tree-frame" src="' . esc_url( $src ) . '" title="' . esc_attr( $atts['title'] ) . '" loading="' . esc_attr( $loading ) . '" allow="camera; microphone; autoplay; fullscreen" referrerpolicy="no-referrer-when-downgrade" style="display:block;width:100%;height:' . esc_attr( $height ) . ';border:0;background:#06090a;"></iframe>';
	$html .= '</div>';

	return $html;
}
add_shortcode( 'mochi_tree', 'mochi_tree_shortcode' );

/**
 * 注册设置。
 */
function mochi_tree_register_settings() {
	register_setting(
		'mochi_tree_settings_group',
		MOCHI_TREE_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'mochi_tree_sanitize_settings',
			'default'           => mochi_tree_get_defaults(),
			'show_in_rest'      => false,
		)
	);
}
add_action( 'admin_init', 'mochi_tree_register_settings' );

/**
 * 保存设置时清洗输入。
 *
 * @param mixed $input 表单输入。
 * @return array
 */
function mochi_tree_sanitize_settings( $input ) {
	$defaults = mochi_tree_get_defaults();
	$input    = is_array( $input ) ? $input : array();
	$output   = array();

	$output['default_height'] = isset( $input['default_height'] )
		? mochi_tree_sanitize_css_length( $input['default_height'], $defaults['default_height'] )
		: $defaults['default_height'];
	$output['lazy']                = empty( $input['lazy'] ) ? 0 : 1;
	$output['fullscreen_template'] = empty( $input['fullscreen_template'] ) ? 0 : 1;

	return $output;
}

/**
 * 后台设置页。
 */
function mochi_tree_add_settings_page() {
	add_options_page(
		'MochiTree 设置',
		'MochiTree',
		'manage_options',
		'mochi-tree',
		'mochi_tree_render_settings_page'
	);
}
add_action( 'admin_menu', 'mochi_tree_add_settings_page' );

/**
 * 渲染设置页。
 */
function mochi_tree_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$settings = mochi_tree_get_settings();
	$app_ok   = file_exists( MOCHI_TREE_PATH . 'app/index.html' );
	$vendor   = array(
		'app/vendor/three.r128.min.js'          => 'three.js r128',
		'app/vendor/confetti.browser.min.js'    => 'canvas-confetti 1.9.3',
		'app/vendor/mediapipe/hands.js'         => 'MediaPipe Hands',
		'app/vendor/mediapipe/hand_landmark_lite.tflite' => 'MediaPipe 手势模型',
	);
	?>
	<div class="wrap">
		<h1>MochiTree 设置</h1>
		<p>MochiTree 是一棵挂着 64 只麻薯青蛙的 3D 装置艺术页。插件已把 three.js、MediaPipe Hands、canvas-confetti 等外部资源全部本地化，无需访问任何 CDN。</p>

		<h2>运行状态</h2>
		<table class="widefat striped" style="max-width:760px;">
			<tbody>
				<tr>
					<td>应用页面 app/index.html</td>
					<td><?php echo $app_ok ? '✅ 已就绪' : '❌ 缺失，请重新安装插件'; ?></td>
				</tr>
				<?php foreach ( $vendor as $relative => $label ) : ?>
					<tr>
						<td><?php echo esc_html( $label ); ?></td>
						<td><?php echo file_exists( MOCHI_TREE_PATH . $relative ) ? '✅ 已就绪' : '❌ 缺失'; ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<h2>插入方法</h2>
		<p><strong>方法一：短代码（任意页面 / 文章 / 小工具）</strong></p>
		<p>把下面的短代码粘贴到区块编辑器的「短代码」区块或经典编辑器正文中：</p>
		<p><code>[mochi_tree]</code></p>
		<p>可选参数示例：<code>[mochi_tree height="720px" loading="eager"]</code>（height 支持 100vh、720px、900 等写法）。</p>
		<p><strong>方法二：全屏页面模板（推荐用于独立作品页）</strong></p>
		<p>新建页面 → 在「页面属性 → 模板」中选择「MochiTree 全屏（无主题页头页脚）」→ 发布。该页面会直接输出完整的 3D 装置，不带主题页头、页脚与侧栏。</p>

		<h2>设置</h2>
		<form action="options.php" method="post">
			<?php settings_fields( 'mochi_tree_settings_group' ); ?>
			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row"><label for="mochi_tree_default_height">短代码默认高度</label></th>
						<td>
							<input type="text" id="mochi_tree_default_height" name="<?php echo esc_attr( MOCHI_TREE_OPTION ); ?>[default_height]" value="<?php echo esc_attr( $settings['default_height'] ); ?>" class="regular-text" />
							<p class="description">支持 100vh、80vh、720px、100% 等写法。</p>
						</td>
					</tr>
					<tr>
						<th scope="row">Lazy Load</th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( MOCHI_TREE_OPTION ); ?>[lazy]" value="1" <?php checked( $settings['lazy'], 1 ); ?> />
								为 iframe 启用浏览器原生懒加载（loading="lazy"）
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">全屏页面模板</th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( MOCHI_TREE_OPTION ); ?>[fullscreen_template]" value="1" <?php checked( $settings['fullscreen_template'], 1 ); ?> />
								在页面属性中提供「MochiTree 全屏」模板
							</label>
						</td>
					</tr>
				</tbody>
			</table>
			<?php submit_button( '保存设置' ); ?>
		</form>

		<h2>使用提示</h2>
		<ul style="list-style:disc;padding-left:20px;">
			<li>手势控制（MediaPipe Hands）需要站点使用 HTTPS，并在浏览器弹出摄像头权限时允许；音频感应需要麦克风权限。</li>
			<li>如果页面里没有出现 3D 画面，请先检查「运行状态」中是否全部就绪，再检查是否有安全/缓存插件拦截了 iframe 或 <code>.wasm</code> 文件。</li>
			<li>插件文件位于：<code><?php echo esc_html( MOCHI_TREE_URL ); ?></code></li>
		</ul>
	</div>
	<?php
}

/**
 * 插件列表里的「设置」链接。
 *
 * @param array $links 原有链接。
 * @return array
 */
function mochi_tree_action_links( $links ) {
	$settings_link = '<a href="' . esc_url( admin_url( 'options-general.php?page=mochi-tree' ) ) . '">设置</a>';
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( MOCHI_TREE_FILE ), 'mochi_tree_action_links' );

/**
 * 在页面属性中注册「MochiTree 全屏」模板。
 *
 * @param array $templates 主题已有模板。
 * @return array
 */
function mochi_tree_add_page_template( $templates ) {
	$settings = mochi_tree_get_settings();
	if ( empty( $settings['fullscreen_template'] ) ) {
		return $templates;
	}
	if ( ! is_array( $templates ) ) {
		$templates = array();
	}
	$templates[ MOCHI_TREE_TEMPLATE ] = 'MochiTree 全屏（无主题页头页脚）';
	return $templates;
}
add_filter( 'theme_page_templates', 'mochi_tree_add_page_template' );

/**
 * 选定全屏模板时，改用插件自带模板文件。
 *
 * @param string $template 主题解析出的模板路径。
 * @return string
 */
function mochi_tree_template_include( $template ) {
	if ( ! is_page() ) {
		return $template;
	}
	$page_id = get_queried_object_id();
	if ( ! $page_id ) {
		return $template;
	}
	if ( MOCHI_TREE_TEMPLATE !== get_page_template_slug( $page_id ) ) {
		return $template;
	}
	$custom_template = MOCHI_TREE_PATH . 'templates/fullscreen.php';
	return file_exists( $custom_template ) ? $custom_template : $template;
}
add_filter( 'template_include', 'mochi_tree_template_include', 99 );

/**
 * 给指向「MochiTree 全屏」页面的站点菜单链接加上 data-no-pjax。
 *
 * Sakurairo 等主题的 PJAX 局部刷新会先 fetch 目标页；全屏页是完整独立 HTML，
 * 没有主题的 #page 容器，PJAX 会回退为整页跳转。提前加 data-no-pjax 可以
 * 省掉这次多余的请求与加载动画。
 *
 * @param array    $atts  链接属性。
 * @param WP_Post  $item  菜单项。
 * @param stdClass $args  菜单参数。
 * @param int      $depth 层级。
 * @return array
 */
function mochi_tree_nav_menu_link_attributes( $atts, $item, $args, $depth ) {
	if ( ! is_object( $item ) || empty( $item->object ) || empty( $item->object_id ) ) {
		return $atts;
	}
	if ( 'page' !== $item->object ) {
		return $atts;
	}
	if ( MOCHI_TREE_TEMPLATE !== get_page_template_slug( (int) $item->object_id ) ) {
		return $atts;
	}
	$atts['data-no-pjax'] = 'true';
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'mochi_tree_nav_menu_link_attributes', 10, 4 );

/**
 * 启用插件时写入默认设置。
 */
function mochi_tree_activate() {
	if ( false === get_option( MOCHI_TREE_OPTION, false ) ) {
		add_option( MOCHI_TREE_OPTION, mochi_tree_get_defaults() );
	}
}
register_activation_hook( MOCHI_TREE_FILE, 'mochi_tree_activate' );
