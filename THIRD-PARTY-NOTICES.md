# 第三方组件许可说明 / Third-Party Notices

本插件（MochiTree for WordPress）包含以下第三方组件。各组件的版权归其作者所有，按其原许可分发。

## 1. MochiTree（原项目）

- 项目：https://github.com/xjsbx8/mochi-tree
- 版权：Copyright (c) xjsbx8
- 许可：MIT
- 位置：app/index.html（逐字节复制，仅替换资源地址）
- 许可全文：插件根目录 LICENSE

## 2. three.js r128

- 项目：https://threejs.org / https://github.com/mrdoob/three.js
- 版权：Copyright © 2010-2021 three.js authors
- 许可：MIT
- 位置：app/vendor/three.r128.min.js
- 许可见：app/vendor/THREE-LICENSE.txt

## 3. canvas-confetti 1.9.3

- 项目：https://github.com/catdad/canvas-confetti
- 版权：Copyright (c) 2020, Kiril Vatev
- 许可：ISC
- 位置：app/vendor/confetti.browser.min.js
- 许可见：app/vendor/CANVAS-CONFETTI-LICENSE.txt

## 4. MediaPipe Hands 0.4.1675469240

- 项目：https://github.com/google-ai-edge/mediapipe
- 版权：Copyright 2023 Google LLC
- 许可：Apache License 2.0
- 位置：app/vendor/mediapipe/ 下的 hands.js、wasm、data、binarypb、tflite 等文件
- 许可见：app/vendor/mediapipe/LICENSE.txt

Apache License 2.0 要求保留版权与许可声明；本插件保留了所有原始文件及其 LICENSE 文件。MediaPipe 的模型文件（hand_landmark_lite.tflite）同样以 Apache-2.0 分发。

## 关于 CDN 本地化

以上组件原本由原项目通过 cdnjs.cloudflare.com 与 cdn.jsdelivr.net 加载。本插件把这些文件下载到本地并改写引用，页面运行时不再向任何外部域名请求资源（页面中仅保留一个指向原 GitHub 仓库的文字链接，不会发起请求）。
