<?php include 'header.php';?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>短链接生成平台 - 首页</title>
    <!-- 引入顺序：基础→组件→页面 -->
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
    <div class="home-banner">
        <img src="img/index_title.png" class="home-banner_img">
        <div class="home-input">
            <form id="form">
                <input type="text" name="url" class="home-url" placeholder="请输入 http:// 或 https:// 开头的网址">
                <div class="home-search-btn">生成短链接</div>
                <p style="color:#fff" id="d">
                    <select name="type">
                        <option value="0">普通跳转</option>
                        <option value="1">防红跳转</option>
                        <option value="2">强开直链</option>
                    </select>
                </p>
            </form>
        </div>
        <!-- 新增弹窗遮罩层 -->
        <div id="shortBoxMask"></div>
        <!-- 短链接弹窗主体（新增关闭按钮） -->
        <div class="home-short-box" id="shortBox">
            <!-- 新增关闭按钮 -->
            <div class="home-close-btn" onclick="closeShortBox()">×</div>
            
            <div>
                <img src="" id="qrcode">
                <div class="home-urlinfo">
                    <div class="home-creat_time">生成时间：<span id="time"></span></div>
                    <div>短链接：<span style="color:#4587FF" id="short"></span> 
                    <div class="home-copy-button">复制</div> <span id="typeText"></span></div>
                    <p class="home-long_url" id="long"></p>
                </div>
            </div>
            <div>
                <p>注意：此短链接有效期 <span style="color:#4587FF">30天</span> ，登录后永久有效并可查看完整访问数据</p>
                <div class="home-login_btn" id="login_btn">立即登录</div>
            </div>
        </div>
    </div>
    <div class="home-main">
        <div class="home-title">· 特色功能 ·</div>
        <div class="home-intro">八大基础功能特性，让连接管理、数据统计、AB测试更方便</div>
        <div class="home-feature-container">
            <div class="home-box">
                <img src="img/scene1-1.png">
                <div class="home-btitle">链接缩短</div>
                <div class="home-bintro">将原始链接快速转为短链接</div>
            </div>
            <div class="home-box">
                <img src="img/scene1-2.png">
                <div class="home-btitle">永久有效</div>
                <div class="home-bintro">生成短连接永久有效</div>
            </div>
            <div class="home-box">
                <img src="img/scene1-3.png">
                <div class="home-btitle">智能跳转</div>
                <div class="home-bintro">同一段链接自定义跳转不同地址</div>
            </div>
            <div class="home-box">
                <img src="img/scene1-4.png">
                <div class="home-btitle">访问统计</div>
                <div class="home-bintro">多维度数据统计，一键生成报表</div>
            </div>
            <div class="home-box">
                <img src="img/scene1-5.png">
                <div class="home-btitle">随时修改</div>
                <div class="home-bintro">随时修改短链接跳转地址</div>
            </div>
            <div class="home-box">
                <img src="img/scene1-6.png">
                <div class="home-btitle">批量创建</div>
                <div class="home-bintro">批量创建操作让连接生产更高效</div>
            </div>
            <div class="home-box">
                <img src="img/scene1-7.png">
                <div class="home-btitle">分组管理</div>
                <div class="home-bintro">分组让短链接管理更方便</div>
            </div>
            <div class="home-box">
                <img src="img/scene1-8.png">
                <div class="home-btitle">推广模板</div>
                <div class="home-bintro">极简生成各类推广模板</div>
            </div>
        </div>
    </div>
    <div style="background:#FBFBFB">
        <div class="home-main">
            <div class="home-title">· 应用场景 ·</div>
            <div class="home-intro">助力电商推广、社群推广、短信推广、产品推广等领域内有效提升推广效果</div>
            <div class="home-bboxs">
                <div class="home-bbox">
                    <div class="home-xtitle">电商推广</div>
                    <div class="home-xtitle2">短信营销必备工具</div>
                    <div class="home-xintro">电商精细化运营利器，为店铺、商品、活动页生成渠道短链接，统计不同渠道访问量，缩短店铺、商品、活动链接，降低短信计费字数；轻松实现推广场景、文案、不同规格的对比测试；不同渠道投放不同链接，统计各个渠道点击量，并可生成美观的数据报表</div>
                </div>
                <div class="home-bbox">
                    <img src="img/A.png">
                </div>
                <div class="home-bbox">
                    <img src="img/B.png">
                </div>
                <div class="home-bbox">
                    <div class="home-xtitle">社群推广</div>
                    <div class="home-xtitle2">短链接让聊天内容更易读</div>
                    <div class="home-xintro">告别冗长的复杂链接，使用短链接转换后发送，聊天内容更易读，转为短链接后发朋友圈，让内容更美观、阅读更方便；精确统计每个链接的点击量，将不同群聊、产品的链接放置在不同分组，条理清晰、方便管理，并可查看分组统计数据</div>
                </div>
                <div class="home-bbox">
                    <div class="home-xtitle">市场营销</div>
                    <div class="home-xtitle2">任何人都可轻松上手的渠道统计工具</div>
                    <div class="home-xintro">无需技术埋点、无需设置复杂的UTM参数，只需要将原始链接转换为短链接，任何人都可轻松掌握的网页统计方法；详细记录每一次访问，数据报告支持一键导出，让结案工作更高效；输入不同的渠道名称即可快速生成不同渠道短链接；随机跳转功能让AB测试更简单</div>
                </div>
                <div class="home-bbox">
                    <img src="img/C.png">
                </div>
                <div class="home-bbox">
                    <img src="img/D.png">
                </div>
                <div class="home-bbox">
                    <div class="home-xtitle">产品推广</div>
                    <div class="home-xtitle2">无需埋点，使用短链接进行分发</div>
                    <div class="home-xintro">根据用户画像，让不同类型用户跳转不同推广页面，有效提升产品的推广效果，将产品链接、调查问卷链接、活动链接等转为短链接后在App、网站、微信中进行分发，生成的数据报告可以最大程度展示访客信息，随时掌握访客动向，轻松统计每个链接的访问量</div>
                </div>
                <div class="home-bbox">
                    <div class="home-xtitle">自媒体</div>
                    <div class="home-xtitle2">文章、视频作品的渠道分发、阅读量统计必备工具</div>
                    <div class="home-xintro">自媒体平台内容链接一般较长，在消息对话框、评论留言中不美观，转为短链接美化消息内容，方便传播、提高点击率，精确统计每个渠道的点击量，数据报告可查看访客地区分布、时间分布、设备信息、高频ip等数据，详细记录每一次访问，数据报告支持一键导出</div>
                </div>
                <div class="home-bbox">
                    <img src="img/E.png">
                </div>
            </div>
        </div>
    </div>
    <?php include 'footer.php';?>
    <script src="js/index.js"></script>
</body>
</html>