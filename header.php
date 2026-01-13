<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>网站头部导航</title>
    <!-- 引入顺序：基础→组件→页面→工具 -->
    <link rel="stylesheet" href="css/base.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/api-docs.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="https://cdn.bootcdn.net/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header">
        <div class="header-container">
            <!-- Logo 区域 -->
            <a href="index.php" class="logo">
                <div class="logo-img">LOGO</div>
                <span class="logo-text">网址工具平台</span>
            </a>
            <!-- 导航菜单容器（包含所有导航项+登录按钮） -->
            <div class="nav-container">
                <ul class="nav-menu" id="navMenu">
                    <!-- 导航项 -->
                    <li class="nav-item"><a href="index.php" class="nav-link">首页</a></li>
                    <li class="nav-item"><a href="urls.php" class="nav-link">批量生成</a></li>
                    <li class="nav-item"><a href="custom.php" class="nav-link">自定义后缀</a></li>
                    <li class="nav-item"><a href="api.php" class="nav-link">API文档</a></li>
                    <li class="nav-item"><a href="news.php" class="nav-link">新闻资讯</a></li>
                    
                    <!-- 登录/注册按钮（放到新闻资讯后，同一行） -->
                    <li class="nav-item auth-item">
                        <a href="login.php" class="btn-login">登录/注册</a>
                    </li>
                </ul>
                <!-- 移动端菜单按钮 -->
                <div class="menu-toggle" id="menuToggle">
                    ☰
                </div>
            </div>
        </div>
    </header>
    <script>
        // 移动端菜单切换逻辑
        const menuToggle = document.getElementById('menuToggle');
        const navMenu = document.getElementById('navMenu');
        menuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            // 切换菜单图标（☰ / ✕）
            menuToggle.innerHTML = navMenu.classList.contains('active') ? '✕' : '☰';
        });
        // 点击移动端导航链接后关闭菜单
        const navLinks = document.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 1024) { // 统一断点为1024px
                    navMenu.classList.remove('active');
                    menuToggle.innerHTML = '☰';
                }
            });
        });
    </script>
</body>
</html>