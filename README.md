# MochiTree — WordPress 插件

> 1.2.5：手机端底部控件收紧（摆位坞 28px 按钮、三态胶囊紧凑），隐藏左下展签；三态胶囊加入原生闲置渐隐；
>
> 1.2.3：公式改成圣诞配色（红绿金白），公式数量多时按黄金角均分；空间模式可把公式排成心形/散点/星云/旋涡，釉色切换公式配色；非麻薯模式隐藏围坐条与表情，空树模式隐藏模式与釉色组。
>
> 1.2.1：三种状态切换（麻薯 / 公式 / 空树）。公式模式下右侧挤出器会随机吐出函数（y = x + 2、f(x) = y 之类）；麻薯专属的摆位、表情、釉色在公式与空树模式自动隐藏或置灰，镜头取景三种模式通用。

把 [MochiTree](https://github.com/xjsbx8/mochi-tree) 这棵「挂着 64 只麻薯青蛙的 3D 装置艺术树」以 WordPress 插件的方式部署到你的网站。

- 功能与原项目一致：three.js 实时渲染、极光穹顶、镜面湖、星光树、64 只麻薯青蛙、调色坞、Web Audio 音效、MediaPipe Hands 挥手控制。
- **完整本地化**：three.js r128、canvas-confetti 1.9.3、MediaPipe Hands 0.4.1675469240（hands.js / wasm / tflite / packed assets / graph）全部放在插件里，页面运行时不访问任何外部 CDN。
- 两种用法：短代码嵌入任意页面；或使用「MochiTree 全屏」页面模板做独立沉浸页。
- 针对 Sakurairo 主题（文档站 docs.fuukei.org）的 PJAX 局部刷新做了兼容处理。

版本：1.2.0 · 许可：MIT（原项目与插件同许可）

---

## 一、环境要求

- WordPress 5.8 及以上（在 WordPress 7.1.5 上验证通过；推荐 6.0+）
- PHP 7.4 及以上（Sakurairo 3.1.0 主题要求 PHP 8.0+）
- 站点使用 HTTPS（摄像头手势、麦克风需要安全上下文）
- 建议给 wp-content、插件目录正常的静态文件访问权限（.html/.js/.wasm/.tflite 可直接访问）

## 二、安装插件

### 方式 A：后台上传（推荐）

1. 后台进入「插件 > 安装插件 > 上传插件」。
2. 选择打包生成的 mochi-tree.zip，点「现在安装」。
3. 安装完成后点「启用插件」。
4. 进入「设置 > MochiTree」确认运行状态全部显示 ✅。

如果提示「超过 upload_max_filesize」：插件完整包约 10 MB，请改用方式 B，或联系主机把 upload_max_filesize 与 post_max_size 调到 20M 以上。

### 方式 B：FTP / 文件管理器上传

1. 解压 mochi-tree.zip，得到 mochi-tree 文件夹。
2. 上传到 wp-content/plugins/ 目录（最终路径应为 wp-content/plugins/mochi-tree/mochi-tree.php）。
3. 后台「插件」列表里找到 MochiTree，点「启用」。

## 三、使用

### 1. 短代码嵌入（任意页面）

新建或编辑页面，在区块编辑器中添加「短代码」区块，或用经典编辑器直接写：

~~~text
[mochi_tree]
~~~

可选参数：

~~~text
[mochi_tree height="720px" width="100%" title="MochiTree 装置" loading="eager" class="hero"]
~~~

| 参数 | 默认 | 说明 |
| --- | --- | --- |
| height | 100vh（后台可改） | iframe 高度，支持 100vh / 80vh / 720px / 100% / 纯数字（按 px） |
| width | 100% | 外层容器宽度 |
| title | MochiTree 3D 装置 | iframe 的 title（无障碍） |
| loading | lazy（后台可改） | lazy / eager，浏览器原生懒加载 |
| class | 空 | 附加到外层容器的 CSS 类名，空格分隔 |

短代码也会输出在文章、小工具（文本小工具）中。建议给页面选择主题的全宽/无侧栏布局，画面更大。

### 2. 全屏页面模板（推荐做独立作品页）

1. 新建页面，标题例如「麻薯树」。
2. 在「页面属性 > 模板」下拉框中选「MochiTree 全屏（无主题页头页脚）」。
3. 发布。该页面会直接输出完整的 3D 装置，不会加载主题页头、页脚、侧栏与主题脚本，整个浏览器窗口都是作品本身。
4. 在「外观 > 菜单」中把该页面加进导航菜单。

说明：
- 模板通过 WordPress 的 theme_page_templates 过滤器注册，适用于经典主题（Sakurairo 就是经典主题）。如果以后换成区块主题（FSE）看不到这个模板选项，请改用短代码方式。
- 全屏页面不加载主题脚本，因此不会被主题的樱花特效、看板娘、导航栏等遮住。
- 插件会自动给站点菜单中指向该页面的链接加上 data-no-pjax，Sakurairo 开启 PJAX 时点菜单会直接整页打开，不会出现先 AJAX 拉取再回退的多余闪烁。
- 浏览器自带「后退」可以离开该页面；如需站点导航，可从菜单/页脚进入。

### 3. 修改默认设置

「设置 > MochiTree」中可以：

- 查看 app/index.html 与本地化资源是否齐全；
- 设置短代码默认高度；
- 开关 iframe 懒加载；
- 开关「MochiTree 全屏」页面模板。

## 四、关于 Sakurairo 主题 / PJAX

Sakurairo 默认开启「PJAX 局部刷新」（主题设置 > 全局设置 > 功能），它会在站内点击链接时先 fetch 目标页，再替换 #page / title 等节点。

- 普通页面（短代码方式）：页面结构完整，PJAX 正常工作，iframe 不受影响。
- 全屏页面（模板方式）：页面是完整独立 HTML，没有主题的 #page 容器。PJAX 检测到节点数量不匹配会抛出错误并自动回退为整页跳转（库的 load() 会 window.location.assign 回退），不会把页面搞坏；插件额外给菜单链接加了 data-no-pjax，让菜单点击直接整页跳转。
- 如果你希望站点完全不用 PJAX，也可以在主题设置里关闭；插件两种模式都兼容。

## 五、摄像头手势与麦克风

- 页面侧边的手势按钮会请求摄像头，开启 MediaPipe Hands（每只手的 21 个关键点）用挥手控制画面。
- 站点必须是 HTTPS（或 localhost），否则浏览器不会给摄像头权限。
- iframe 已声明 allow="camera; microphone; autoplay; fullscreen"，同源 iframe 默认即可弹权限。
- 如果浏览器一直不给权限，检查主机响应头是否含有 Permissions-Policy: camera=() 之类的禁用项；必要时在 Nginx/Apache 中放行 camera、microphone。
- 第一次加载手势会从插件目录读取 MediaPipe 的 wasm 与模型文件（约 18 MB，仅首次，之后走浏览器缓存）。不点手势按钮就不会加载这些文件。

## 六、资源本地化说明（与原项目的差异）

app/index.html 是用原项目 index.html 逐字节复制后只做了四处替换：

1. three.js 的 CDN 地址 → vendor/three.r128.min.js
2. canvas-confetti 的 CDN 地址 → vendor/confetti.browser.min.js
3. MediaPipe hands.js 的 CDN 地址 → vendor/mediapipe/hands.js
4. MediaPipe locateFile 的 CDN 前缀 → 插件内 vendor/mediapipe/（用 document.baseURI 解析，静态页面与全屏页面都正确）

除此之外没有改动任何 HTML、CSS、JavaScript。可对照原仓库的 index.html 自行 diff。

资源清单：

| 文件 | 大小 | 来源 |
| --- | --- | --- |
| vendor/three.r128.min.js | 603 KB | three.js r128（MIT） |
| vendor/confetti.browser.min.js | 11 KB | canvas-confetti 1.9.3（ISC） |
| vendor/mediapipe/hands.js | 45 KB | MediaPipe Hands 0.4.1675469240（Apache-2.0） |
| vendor/mediapipe/hands_solution_simd_wasm_bin.js/.wasm | 276 KB / 6.0 MB | 同上 |
| vendor/mediapipe/hands_solution_wasm_bin.js/.wasm | 276 KB / 5.9 MB | 同上（无 SIMD 浏览器的回退） |
| vendor/mediapipe/hands_solution_packed_assets.data | 4.3 MB | 同上 |
| vendor/mediapipe/hands_solution_packed_assets_loader.js | 8 KB | 同上 |
| vendor/mediapipe/hands.binarypb | 550 B | 同上 |
| vendor/mediapipe/hand_landmark_lite.tflite | 2.1 MB | 同上（代码固定 modelComplexity: 0，只用 lite 模型） |

未包含 hand_landmark_full.tflite（5.5 MB）：原页面 setOptions 固定 modelComplexity: 0，运行时只会请求 lite 模型；如你手动改代码用完整模型，可自行把该文件放进 vendor/mediapipe/。

第三方许可见 THIRD-PARTY-NOTICES.md。

## 七、服务器 MIME 与缓存

插件自带 app/.htaccess（Apache / LiteSpeed 生效），为 .wasm/.data/.binarypb/.tflite 设置 MIME 并加长缓存。

Nginx 请在站点配置里补（按你的配置结构调整）：

~~~nginx
# 为 wasm 指定标准 MIME
location ~* \.wasm$ {
    default_type application/wasm;
}

# 给手势资源加缓存
location ~* \.(wasm|data|binarypb|tflite)$ {
    add_header Cache-Control "public, max-age=2592000";
}
~~~

即使 MIME 是 octet-stream，MediaPipe 用 fetch/XHR 读取通常也能正常工作，设置为 application/wasm 更标准。建议给 app/index.html 与 vendor 资源开启浏览器缓存；插件升级时 iframe URL 会带 ?ver=1.0.0 参数自动刷新。

## 八、目录结构

~~~text
mochi-tree/
├── mochi-tree.php          # 插件入口：短代码、设置页、页面模板、菜单兼容
├── uninstall.php           # 卸载时删除设置
├── readme.txt              # WordPress 插件说明
├── README.md               # 本文件
├── THIRD-PARTY-NOTICES.md  # 第三方许可说明
├── LICENSE                 # MIT
├── templates/
│   └── fullscreen.php      # 全屏页面模板
└── app/
    ├── index.html          # 原项目页面（仅替换资源地址）
    ├── .htaccess           # Apache MIME/缓存
    └── vendor/
        ├── three.r128.min.js
        ├── confetti.browser.min.js
        ├── THREE-LICENSE.txt
        ├── CANVAS-CONFETTI-LICENSE.txt
        └── mediapipe/      # hands.js、wasm、data、tflite、LICENSE
~~~

## 九、常见问题

**Q：页面空白 / 只有背景色？**
A：打开浏览器控制台看报错。常见原因：安全插件/防火墙禁止跨目录访问 .js 或 .wasm；伪静态规则把 /wp-content/plugins/mochi-tree/app/ 下的文件重写到 WordPress；文件上传不完整（到「设置 > MochiTree」核对资源状态）。另外 WebGL 不可用的环境（极老设备）无法显示 3D。

**Q：打开了页面但没有青蛙/树？**
A：等待 2～5 秒让 three.js 完成首帧；老手机性能不足时画面较慢。确认三个 vendor 脚本都返回 200。

**Q：手势按钮点了没反应？**
A：需要 HTTPS + 允许摄像头；如果站点有 Permissions-Policy 限制 camera，请放行。无摄像头设备只影响手势功能，3D 主画面不受影响。

**Q：短代码页面两侧被主题挤得很窄？**
A：选主题的全宽/无侧栏页面模板，或把短代码 height 调大；也可以改用全屏页面模板。

**Q：更新插件会丢设置吗？**
A：不会。覆盖插件文件后，设置仍保存在 WordPress options（mochi_tree_settings）中。

**Q：卸载后残留什么？**
A：uninstall.php 会删除 mochi_tree_settings 选项；页面里已插入的短代码会变成空白文本，建议卸载前删除页面或移除短代码。

## 十、许可与致谢

- MochiTree 原项目：Copyright xjsbx8，MIT。https://github.com/xjsbx8/mochi-tree
- 本 WordPress 插件封装：基于原项目，同样以 MIT 发布。
- three.js（MIT）、canvas-confetti（ISC）、MediaPipe Hands（Apache-2.0）版权归各自作者所有，许可全文见 THIRD-PARTY-NOTICES.md 与 vendor 目录内的 LICENSE 文件。

如果它让你多停了两秒，欢迎给原项目点一颗 Star。
