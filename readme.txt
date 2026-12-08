=== MochiTree — 3D 麻薯树装置 ===
Contributors: xjsbx8
Tags: 3d, threejs, mediapipe, art, shortcode, page-template
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.2.5
License: MIT
License URI: https://opensource.org/licenses/MIT

把 MochiTree 3D 装置艺术页以插件方式部署到 WordPress：短代码嵌入任意页面，或用「MochiTree 全屏」页面模板做成独立沉浸页。

== Description ==

MochiTree 是一棵挂着 64 只麻薯青蛙的 3D 装置艺术页，包含极光穹顶、镜面湖、星光树、玻璃彩球、调色坞与 Web Audio 拟音，可选接入 MediaPipe Hands 用摄像头挥手控制。

本插件把原项目（https://github.com/xjsbx8/mochi-tree，MIT 许可）的单文件页面原样打包，只把外部 CDN 依赖全部下载到插件内：three.js r128、canvas-confetti 1.9.3、MediaPipe Hands 0.4.1675469240（含 wasm、模型与资源包）。运行时不再请求任何外部 CDN，页面功能与原项目一致。

主要特性：
* 短代码 [mochi_tree] 可嵌在任意页面、文章或小工具里，支持自定义高度、宽度、标题、懒加载与额外 class。
* 「MochiTree 全屏」页面模板直接输出完整 3D 页面，不带主题页头、页脚与侧栏，适合做作品页。
* 后台设置页可查看运行状态、修改默认高度，自动给指向全屏页的菜单链接加 data-no-pjax，兼容 Sakurairo 等主题的 PJAX 局部刷新。
* 手势与音频功能所需权限已在 iframe 上声明（camera / microphone / autoplay / fullscreen）。

== Installation ==

1. 后台「插件 > 安装插件 > 上传插件」，选择 mochi-tree.zip，安装并启用。
   如果提示超过上传大小限制，请把 mochi-tree 文件夹用 FTP / 文件管理器上传到 wp-content/plugins/ 后启用。
2. 进入「设置 > MochiTree」确认运行状态全部为「已就绪」。
3. 新建页面，在正文中加入短代码 [mochi_tree] 并发布；或在页面属性「模板」中选择「MochiTree 全屏（无主题页头页脚）」后发布。
4. 把页面加入站点菜单即可。全屏页面需要 HTTPS 才能使用摄像头手势。

== Frequently Asked Questions ==

= 为什么页面里没有画面？ =
先在「设置 > MochiTree」确认 app/index.html 与 vendor 资源都存在；再检查安全插件是否拦截了 iframe 或 .wasm 文件。

= 摄像头手势不工作？ =
站点必须是 HTTPS（或 localhost），并且在浏览器里允许摄像头权限。部分主机的 Permissions-Policy 响应头会禁用 camera，需要放行。iframe 已带 allow="camera; microphone"。

= 上传 zip 提示文件太大？ =
完整包约 10 MB。若主机 upload_max_filesize / post_max_size 更小，请用 FTP 上传解压方式安装。

= 用 Nginx 需要额外配置吗？ =
建议为 .wasm 设置 application/wasm，其余文件用 application/octet-stream 即可；详细片段见插件目录 README.md。

= 会修改原项目功能吗？ =
不会。app/index.html 仅替换了三个外部脚本地址与 MediaPipe locateFile 指向，其他内容逐字节保留。

== Screenshots ==

1. MochiTree 全屏页面效果

== Changelog ==

= 1.0.0 =
* 首次发布：本地化 three.js r128、canvas-confetti 1.9.3、MediaPipe Hands 0.4.1675469240。
* 提供 [mochi_tree] 短代码与「MochiTree 全屏」页面模板。
* 后台设置页、运行状态检查、PJAX 菜单链接兼容。

== Credits ==

* 原项目：MochiTree by xjsbx8 — https://github.com/xjsbx8/mochi-tree （MIT）
* three.js r128 — MIT
* canvas-confetti 1.9.3 — ISC
* MediaPipe Hands 0.4.1675469240 — Apache-2.0
