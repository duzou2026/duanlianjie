
<body>
    <?php include 'header.php';?>
    <div class="api-page"> <!-- 外层容器添加模块前缀 -->
        <!-- 横幅区域 -->
        <section class="api-banner bg-gradient-to-r from-primary to-secondary py-16 md:py-24 relative overflow-hidden">
            <!-- 装饰背景元素 -->
            <div class="api-banner-decoration absolute inset-0 overflow-hidden opacity-10">
                <div class="api-decoration-circle api-decoration-circle--large absolute -top-20 -left-20 w-64 h-64 rounded-full bg-white"></div>
                <div class="api-decoration-circle api-decoration-circle--xl absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-white"></div>
            </div>
            
            <div class="container mx-auto px-4 md:px-6 relative z-10 text-center">
                <img src="img/news-title.png" style="max-height: 80px; margin-bottom: 20px;" alt="API文档" class="inline-block">
                <h1 class="text-[clamp(1.8rem,4vw,2.8rem)] font-bold text-white mb-4 text-shadow">API文档</h1>
                <p class="text-white/90 text-lg max-w-2xl mx-auto">
                    简单易用的短链接生成API，助力开发者快速集成短链接功能
                </p>
            </div>
        </section>
        <!-- 主要内容区域 -->
        <section class="api-main py-12 md:py-16 bg-light-1">
            <div class="container mx-auto px-4 md:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row gap-8">
                    <!-- 侧边导航 -->
                    <div class="lg:w-1/4">
                        <div class="api-sidebar bg-white rounded-xl shadow-card p-5 sticky top-24">
                            <h3 class="api-sidebar-title text-lg font-bold mb-4 text-primary border-b border-light-2 pb-3">目录导航</h3>
                            <ul class="api-sidebar-menu space-y-3">
                                <li>
                                    <a href="#api-add" class="api-menu-item flex items-center gap-2 text-dark-2 hover:text-primary transition-colors">
                                        <<i class="fa fa-link w-5 text-center"></</i>
                                        <span>生成短链</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#api-list" class="api-menu-item flex items-center gap-2 text-dark-2 hover:text-primary transition-colors">
                                        <<i class="fa fa-list w-5 text-center"></</i>
                                        <span>获取短链列表</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#api-domain" class="api-menu-item flex items-center gap-2 text-dark-2 hover:text-primary transition-colors">
                                        <<i class="fa fa-globe w-5 text-center"></</i>
                                        <span>域名说明</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#api-faq" class="api-menu-item flex items-center gap-2 text-dark-2 hover:text-primary transition-colors">
                                        <<i class="fa fa-question-circle w-5 text-center"></</i>
                                        <span>常见问题</span>
                                    </a>
                                </li>
                            </ul>
                            
                            <div class="api-sidebar-help mt-8 pt-6 border-t border-light-2">
                                <h4 class="api-help-title font-medium mb-3">需要帮助？</h4>
                                <a href="javascript:contact_btn('<img src=media/qrcode.png>')" class="api-help-btn block w-full py-2 text-center bg-primary/10 text-primary rounded-lg hover:bg-primary/20 transition-all">
                                    <<i class="fa fa-comments mr-1"></</i> 联系技术支持
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- 文档内容 -->
                    <div class="lg:w-3/4">
                        <div class="api-content bg-white rounded-xl shadow-card p-6 md:p-8 space-y-10">
                            <!-- 文档介绍 -->
                            <div class="api-intro mb-8">
                                <p class="api-intro-text text-dark-2 leading-relaxed">
                                    欢迎使用我们的短链接API服务。通过以下API接口，您可以轻松实现短链接的生成、管理和查询功能。
                                    所有API均返回JSON格式数据，方便开发者快速集成到各类应用中。
                                </p>
                                <div class="api-intro-tips mt-6 bg-primary/5 border-l-4 border-primary p-4 rounded-r-lg">
                                    <h4 class="api-tips-title font-bold text-primary mb-2">使用提示</h4>
                                    <ul class="api-tips-list text-dark-2 space-y-2 list-disc pl-5">
                                        <li>所有API请求均需要会员key验证，请先注册并获取API key</li>
                                        <li>URL参数需要进行urlencode编码后再传入</li>
                                        <li>永久短链接生成需要账户余额充足</li>
                                        <li>API请求频率限制：10次/秒，超出限制会返回429错误</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <!-- 生成短链API -->
                            <div id="api-add" class="api-section scroll-mt-24">
                                <div class="api-section-header flex items-center gap-3 mb-6">
                                    <div class="api-section-icon w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                                        <<i class="fa fa-link"></</i>
                                    </div>
                                    <h2 class="api-section-title text-2xl font-bold">1. 生成短链</h2>
                                </div>
                                
                                <div class="api-section-meta bg-light-1 rounded-lg p-4 mb-6">
                                    <div class="api-meta-grid flex flex-wrap gap-4 md:gap-8">
                                        <div class="api-meta-item flex items-center gap-2">
                                            <span class="api-meta-label text-dark-2">请求地址：</span>
                                            <code class="api-meta-value bg-dark text-white px-3 py-1 rounded text-sm">
                                                https://api.example.com/api/
                                            </code>
                                        </div>
                                        <div class="api-meta-item flex items-center gap-2">
                                            <span class="api-meta-label text-dark-2">请求方式：</span>
                                            <span class="api-meta-tag bg-primary/10 text-primary px-3 py-1 rounded-full text-sm font-medium">GET</span>
                                        </div>
                                        <div class="api-meta-item flex items-center gap-2">
                                            <span class="api-meta-label text-dark-2">返回格式：</span>
                                            <span class="api-meta-tag bg-secondary/10 text-secondary px-3 py-1 rounded-full text-sm font-medium">JSON</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <h3 class="api-section-subtitle text-lg font-bold mb-4">请求参数</h3>
                                <div class="api-table-container overflow-x-auto mb-8">
                                    <table class="api-data-table w-full border-collapse">
                                        <thead>
                                            <tr class="api-table-header bg-primary/5">
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">请求参数</</th>
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">解释</</th>
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">类型</</th>
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">是否必填</</th>
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">示例</</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">method</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">请求方法</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">文本</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2 text-danger">是</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">add</td>
                                            </tr>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">key</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">会员key，从会员中心获取</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">文本</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2 text-danger">是</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">0cc175b9c0f1b6a831c399e269772661</td>
                                            </tr>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">url</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">原网址</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">文本</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2 text-danger">是</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">http://www.baidu.com</td>
                                            </tr>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">vip</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">短链是否永久，0：临时（30天），1：永久</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">数字</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2 text-warning">否（默认0）</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">1</td>
                                            </tr>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">domain</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">
                                                    选择生成短链的域名
                                                    <div class="mt-2 text-sm text-dark-2">
                                                        0：主域名，1：自定义域名1，2：自定义域名2，-101：微信通道，-102：QQ通道
                                                    </div>
                                                </td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">数字</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2 text-warning">否（默认0）</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">1</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="api-section-alert bg-warning/5 border-l-4 border-warning p-4 rounded-r-lg mb-8">
                                    <h4 class="api-alert-title font-bold text-warning mb-2">重要说明</h4>
                                    <ul class="api-alert-list text-dark-2 space-y-1 list-disc pl-5">
                                        <li>url传入前需要用urlencode转码</li>
                                        <li>如果生成永久链接，请保证账户余额充足</li>
                                        <li>临时链接有效期为30天，到期后自动失效</li>
                                    </ul>
                                </div>
                                
                                <h3 class="api-section-subtitle text-lg font-bold mb-4">请求示例</h3>
                                <div class="api-code-container relative mb-8">
                                    <pre class="api-code-block bg-dark text-white p-4 rounded-lg overflow-x-auto scrollbar-thin scrollbar-thumb-gray"><code class="language-http" id="request-example">https://api.example.com/api/?method=add&key=0cc175b9c0f1b6a831c399e269772661&url=http%3A%2F%2Fwww.baidu.com&vip=1&domain=1</code></pre>
                                    <button class="api-copy-btn absolute top-3 right-3 bg-dark-2 hover:bg-dark-2/80 text-white px-3 py-1 rounded text-sm transition-all" data-target="request-example">
                                        <<i class="fa fa-copy mr-1"></</i> 复制
                                    </button>
                                </div>
                                
                                <h3 class="api-section-subtitle text-lg font-bold mb-4">返回参数</h3>
                                <div class="api-table-container overflow-x-auto mb-8">
                                    <table class="api-data-table w-full border-collapse">
                                        <thead>
                                            <tr class="api-table-header bg-primary/5">
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">返回参数</</th>
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">解释</</th>
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">示例</</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">code</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">返回码</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">success：成功，error：错误</td>
                                            </tr>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">id</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">短链编号</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">1</td>
                                            </tr>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">vip</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">短链是否永久，0：临时（30天），1：永久</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">1</td>
                                            </tr>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">short</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">短链接</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">https://api.example.com/s/d</td>
                                            </tr>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">long</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">原网址</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">http://www.baidu.com</td>
                                            </tr>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">time</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">短链接生成时间</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">2021-01-18 15:38:52</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <h3 class="api-section-subtitle text-lg font-bold mb-4">返回示例</h3>
                                <div class="api-code-container relative mb-4">
                                    <pre class="api-code-block bg-dark text-white p-4 rounded-lg overflow-x-auto scrollbar-thin scrollbar-thumb-gray"><code class="language-json" id="response-example">{
    "code": "success",
    "id": 1,
    "vip": 1,
    "short": "https://api.example.com/s/d",
    "long": "http://www.baidu.com",
    "time": "2021-01-18 15:38:52"
}</code></pre>
                                    <button class="api-copy-btn absolute top-3 right-3 bg-dark-2 hover:bg-dark-2/80 text-white px-3 py-1 rounded text-sm transition-all" data-target="response-example">
                                        <<i class="fa fa-copy mr-1"></</i> 复制
                                    </button>
                                </div>
                                
                                <h3 class="api-section-subtitle text-lg font-bold mb-4">错误码说明</h3>
                                <div class="api-table-container overflow-x-auto">
                                    <table class="api-data-table w-full border-collapse">
                                        <thead>
                                            <tr class="api-table-header bg-primary/5">
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">错误码</</th>
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">说明</</th>
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">解决方案</</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium text-danger">key_error</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">API key错误或不存在</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">检查API key是否正确，从会员中心获取</td>
                                            </tr>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium text-danger">url_error</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">URL格式错误</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">确保URL以http://或https://开头，并正确编码</td>
                                            </tr>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium text-danger">balance_error</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">余额不足，无法生成永久链接</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">充值账户余额，或选择生成临时链接</td>
                                            </tr>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium text-danger">domain_error</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">域名选择错误</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">选择正确的域名ID</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <!-- 获取短链列表API -->
                            <div id="api-list" class="api-section scroll-mt-24">
                                <div class="api-section-header flex items-center gap-3 mb-6">
                                    <div class="api-section-icon w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                                        <<i class="fa fa-list"></</i>
                                    </div>
                                    <h2 class="api-section-title text-2xl font-bold">2. 获取短链列表</h2>
                                </div>
                                
                                <div class="api-section-meta bg-light-1 rounded-lg p-4 mb-6">
                                    <div class="api-meta-grid flex flex-wrap gap-4 md:gap-8">
                                        <div class="api-meta-item flex items-center gap-2">
                                            <span class="api-meta-label text-dark-2">请求地址：</span>
                                            <code class="api-meta-value bg-dark text-white px-3 py-1 rounded text-sm">
                                                https://api.example.com/api/
                                            </code>
                                        </div>
                                        <div class="api-meta-item flex items-center gap-2">
                                            <span class="api-meta-label text-dark-2">请求方式：</span>
                                            <span class="api-meta-tag bg-primary/10 text-primary px-3 py-1 rounded-full text-sm font-medium">GET</span>
                                        </div>
                                        <div class="api-meta-item flex items-center gap-2">
                                            <span class="api-meta-label text-dark-2">返回格式：</span>
                                            <span class="api-meta-tag bg-secondary/10 text-secondary px-3 py-1 rounded-full text-sm font-medium">JSON</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <h3 class="api-section-subtitle text-lg font-bold mb-4">请求参数</h3>
                                <div class="api-table-container overflow-x-auto mb-8">
                                    <table class="api-data-table w-full border-collapse">
                                        <thead>
                                            <tr class="api-table-header bg-primary/5">
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">请求参数</</th>
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">解释</</th>
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">类型</</th>
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">是否必填</</th>
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">示例</</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">method</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">请求方法</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">文本</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2 text-danger">是</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">list</td>
                                            </tr>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">key</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">会员key，从会员中心获取</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">文本</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2 text-danger">是</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">0cc175b9c0f1b6a831c399e269772661</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <h3 class="api-section-subtitle text-lg font-bold mb-4">请求示例</h3>
                                <div class="api-code-container relative mb-8">
                                    <pre class="api-code-block bg-dark text-white p-4 rounded-lg overflow-x-auto scrollbar-thin scrollbar-thumb-gray"><code class="language-http" id="list-request-example">https://api.example.com/api/?method=list&key=0cc175b9c0f1b6a831c399e269772661</code></pre>
                                    <button class="api-copy-btn absolute top-3 right-3 bg-dark-2 hover:bg-dark-2/80 text-white px-3 py-1 rounded text-sm transition-all" data-target="list-request-example">
                                        <<i class="fa fa-copy mr-1"></</i> 复制
                                    </button>
                                </div>
                                
                                <h3 class="api-section-subtitle text-lg font-bold mb-4">返回参数</h3>
                                <div class="api-table-container overflow-x-auto mb-8">
                                    <table class="api-data-table w-full border-collapse">
                                        <thead>
                                            <tr class="api-table-header bg-primary/5">
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">返回参数</</th>
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">解释</</th>
                                                <<th class="api-table-th px-4 py-3 text-left border border-light-2 font-bold">示例</</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">S_vip</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">短链是否永久，0：临时（30天），1：永久</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">1</td>
                                            </tr>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">S_short</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">短链接</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">https://api.example.com/s/d</td>
                                            </tr>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">S_url</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">原网址</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">http://www.baidu.com</td>
                                            </tr>
                                            <tr class="api-table-row hover:bg-light-1 transition-colors">
                                                <td class="api-table-td px-4 py-3 border border-light-2 font-medium">S_time</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">短链生成时间</td>
                                                <td class="api-table-td px-4 py-3 border border-light-2">2021-01-18 15:38:52</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <h3 class="api-section-subtitle text-lg font-bold mb-4">返回示例</h3>
                                <div class="api-code-container relative mb-4">
                                    <pre class="api-code-block bg-dark text-white p-4 rounded-lg overflow-x-auto scrollbar-thin scrollbar-thumb-gray"><code class="language-json" id="list-response-example">{
    "code": "success",
    "count": 2,
    "data": [
        {
            "S_id": 1,
            "S_vip": 1,
            "S_short": "https://api.example.com/s/d",
            "S_url": "http://www.baidu.com",
            "S_time": "2021-01-18 15:38:52"
        },
        {
            "S_id": 2,
            "S_vip": 0,
            "S_short": "https://api.example.com/s/e",
            "S_url": "http://www.google.com",
            "S_time": "2021-01-19 10:20:30"
        }
    ]
}</code></pre>
                                    <button class="api-copy-btn absolute top-3 right-3 bg-dark-2 hover:bg-dark-2/80 text-white px-3 py-1 rounded text-sm transition-all" data-target="list-response-example">
                                        <<i class="fa fa-copy mr-1"></</i> 复制
                                    </button>
                                </div>
                            </div>
                            
                            <!-- 域名说明 -->
                            <div id="api-domain" class="api-section scroll-mt-24">
                                <div class="api-section-header flex items-center gap-3 mb-6">
                                    <div class="api-section-icon w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                                        <<i class="fa fa-globe"></</i>
                                    </div>
                                    <h2 class="api-section-title text-2xl font-bold">3. 域名说明</h2>
                                </div>
                                
                                <div class="api-domain-list bg-white border border-light-2 rounded-lg p-6 mb-6">
                                    <h3 class="api-list-title text-lg font-bold mb-4">支持的域名列表</h3>
                                    <div class="api-domain-grid grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="api-domain-item bg-light-1 p-4 rounded-lg">
                                            <div class="api-item-name font-medium mb-1">主域名</div>
                                            <div class="api-item-id text-dark-2">ID: 0</div>
                                            <div class="api-item-domain text-dark-2">域名: api.example.com</div>
                                        </div>
                                        <div class="api-domain-item bg-light-1 p-4 rounded-lg">
                                            <div class="api-item-name font-medium mb-1">自定义域名</div>
                                            <div class="api-item-id text-dark-2">ID: 1</div>
                                            <div class="api-item-domain text-dark-2">域名: short.example.com</div>
                                        </div>
                                        <div class="api-domain-item bg-light-1 p-4 rounded-lg">
                                            <div class="api-item-name font-medium mb-1">特殊通道</div>
                                            <div class="api-item-id text-dark-2">ID: -101</div>
                                            <div class="api-item-type text-dark-2">类型: 微信随机通道</div>
                                        </div>
                                        <div class="api-domain-item bg-light-1 p-4 rounded-lg">
                                            <div class="api-item-name font-medium mb-1">特殊通道</div>
                                            <div class="api-item-id text-dark-2">ID: -102</div>
                                            <div class="api-item-type text-dark-2">类型: QQ随机通道</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="api-domain-tips bg-primary/5 border-l-4 border-primary p-4 rounded-r-lg">
                                    <h4 class="api-tips-title font-bold text-primary mb-2">域名选择建议</h4>
                                    <ul class="api-tips-list text-dark-2 space-y-1 list-disc pl-5">
                                        <li>普通推广场景：选择主域名（ID: 0）</li>
                                        <li>微信内推广：选择微信随机通道（ID: -101）</li>
                                        <li>QQ内推广：选择QQ随机通道（ID: -102）</li>
                                        <li>品牌推广：选择自定义域名</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <!-- 常见问题 -->
                            <div id="api-faq" class="api-section scroll-mt-24">
                                <div class="api-section-header flex items-center gap-3 mb-6">
                                    <div class="api-section-icon w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                                        <<i class="fa fa-question-circle"></</i>
                                    </div>
                                    <h2 class="api-section-title text-2xl font-bold">4. 常见问题</h2>
                                </div>
                                
                                <div class="api-faq-container space-y-4">
                                    <div class="api-faq-item bg-white border border-light-2 rounded-lg overflow-hidden">
                                        <button class="api-faq-toggle w-full flex justify-between items-center p-4 text-left font-medium" data-target="faq1">
                                            <span class="api-faq-question">如何获取API key？</span>
                                            <<i class="api-faq-icon fa fa-chevron-down text-primary transition-transform"></</i>
                                        </button>
                                        <div id="faq1" class="api-faq-content hidden p-4 pt-0 border-t border-light-2 text-dark-2">
                                            <p class="api-faq-answer">注册账号并登录后，进入会员中心，在API管理页面可以查看您的专属API key。每个账号对应一个唯一的API key，请妥善保管，不要泄露给他人。</p>
                                        </div>
                                    </div>
                                    
                                    <div class="api-faq-item bg-white border border-light-2 rounded-lg overflow-hidden">
                                        <button class="api-faq-toggle w-full flex justify-between items-center p-4 text-left font-medium" data-target="faq2">
                                            <span class="api-faq-question">API请求频率限制是多少？</span>
                                            <<i class="api-faq-icon fa fa-chevron-down text-primary transition-transform"></</i>
                                        </button>
                                        <div id="faq2" class="api-faq-content hidden p-4 pt-0 border-t border-light-2 text-dark-2">
                                            <p class="api-faq-answer">为保证服务稳定性，API请求频率限制为10次/秒。如果超出限制，会返回429状态码和频率限制提示。建议在代码中添加请求间隔，避免集中请求。</p>
                                        </div>
                                    </div>
                                    
                                    <div class="api-faq-item bg-white border border-light-2 rounded-lg overflow-hidden">
                                        <button class="api-faq-toggle w-full flex justify-between items-center p-4 text-left font-medium" data-target="faq3">
                                            <span class="api-faq-question">如何处理URL编码问题？</span>
                                            <<i class="api-faq-icon fa fa-chevron-down text-primary transition-transform"></</i>
                                        </button>
                                        <div id="faq3" class="api-faq-content hidden p-4 pt-0 border-t border-light-2 text-dark-2">
                                            <p class="api-faq-answer">在调用API时，需要对url参数进行urlencode编码。例如：</p>
                                        <ul class="faq-list list-disc pl-5 mt-2 space-y-1">
                                            <li>原URL：http://www.baidu.com/search?keyword=短链接</li>
                                            <li>编码后：http%3A%2F%2Fwww.baidu.com%2Fsearch%3Fkeyword%3D%E7%9F%AD%E9%93%BE%E6%8E%A5</li>
                                        </ul>
                                        <p class="faq-answer mt-2">各种编程语言都有对应的urlencode函数，例如PHP中的urlencode()、JavaScript中的encodeURIComponent()等。</p>
                                    </div>
                                </div>
                                
                                <div class="faq-item bg-white border border-light-2 rounded-lg overflow-hidden">
                                    <button class="faq-toggle w-full flex justify-between items-center p-4 text-left font-medium" data-target="faq4">
                                        <span class="faq-question">永久短链接和临时短链接有什么区别？</span>
                                        <i class="faq-icon fa fa-chevron-down text-primary transition-transform"></i>
                                    </button>
                                    <div id="faq4" class="faq-content hidden p-4 pt-0 border-t border-light-2 text-dark-2">
                                        <ul class="faq-list list-disc pl-5 space-y-1">
                                            <li>永久短链接：无有效期限制，一直有效，生成需要消耗账户余额</li>
                                            <li>临时短链接：有效期为30天，到期后自动失效，生成免费</li>
                                            <li>两者都支持访问统计和数据查看</li>
                                        </ul>
                                    </div>
                                </div>
                                
                                <div class="faq-item bg-white border border-light-2 rounded-lg overflow-hidden">
                                    <button class="faq-toggle w-full flex justify-between items-center p-4 text-left font-medium" data-target="faq5">
                                        <span class="faq-question">API返回结果中的错误如何处理？</span>
                                        <i class="faq-icon fa fa-chevron-down text-primary transition-transform"></i>
                                    </button>
                                    <div id="faq5" class="faq-content hidden p-4 pt-0 border-t border-light-2 text-dark-2">
                                        <p class="faq-answer">当API返回code为error时，表示请求失败。返回结果中会包含error_msg字段，说明具体的错误原因。常见的错误处理方式：</p>
                                        <ul class="faq-list list-disc pl-5 mt-2 space-y-1">
                                            <li>key_error：检查API key是否正确</li>
                                            <li>url_error：检查URL格式和编码是否正确</li>
                                            <li>balance_error：充值账户余额或选择临时链接</li>
                                            <li>frequency_limit：降低请求频率</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 复制成功提示 -->
    <div class="copy-toast fixed bottom-6 right-6 bg-success text-white px-4 py-2 rounded-lg shadow-lg opacity-0 pointer-events-none transition-all duration-300 transform translate-y-4">
        <i class="fa fa-check-circle mr-2"></i> 复制成功！
    </div>

</body>
<?php include 'footer.php';?>
<script src="js/api-docs.js"></script>