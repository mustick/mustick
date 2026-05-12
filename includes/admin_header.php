
&lt;!DOCTYPE html&gt;
&lt;html lang="zh-CN"&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;meta name="viewport" content="width=device-width, initial-scale=1.0"&gt;
    &lt;title&gt;&lt;?php echo isset($page_title) ? e($page_title) . ' - ' : ''; ?&gt;后台管理 - 产品展示网站&lt;/title&gt;
    &lt;link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"&gt;
    &lt;link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css"&gt;
    &lt;link rel="stylesheet" href="../css/style.css"&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;div class="container-fluid"&gt;
        &lt;div class="row"&gt;
            &lt;!-- 侧边栏 --&gt;
            &lt;nav class="col-md-3 col-lg-2 d-md-block sidebar collapse"&gt;
                &lt;div class="position-sticky pt-3"&gt;
                    &lt;h5 class="text-white px-3 mb-3"&gt;后台管理&lt;/h5&gt;
                    &lt;ul class="nav flex-column"&gt;
                        &lt;li class="nav-item"&gt;
                            &lt;a class="nav-link&lt;?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? ' active' : ''; ?&gt;" href="index.php"&gt;
                                &lt;i class="bi bi-speedometer2"&gt;&lt;/i&gt; 仪表盘
                            &lt;/a&gt;
                        &lt;/li&gt;
                        &lt;li class="nav-item"&gt;
                            &lt;a class="nav-link&lt;?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? ' active' : ''; ?&gt;" href="products.php"&gt;
                                &lt;i class="bi bi-box-seam"&gt;&lt;/i&gt; 产品管理
                            &lt;/a&gt;
                        &lt;/li&gt;
                        &lt;li class="nav-item"&gt;
                            &lt;a class="nav-link&lt;?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? ' active' : ''; ?&gt;" href="categories.php"&gt;
                                &lt;i class="bi bi-tags"&gt;&lt;/i&gt; 分类管理
                            &lt;/a&gt;
                        &lt;/li&gt;
                    &lt;/ul&gt;
                    &lt;hr class="my-3"&gt;
                    &lt;ul class="nav flex-column mb-2"&gt;
                        &lt;li class="nav-item"&gt;
                            &lt;a class="nav-link" href="../index.php" target="_blank"&gt;
                                &lt;i class="bi bi-eye"&gt;&lt;/i&gt; 查看前台
                            &lt;/a&gt;
                        &lt;/li&gt;
                        &lt;li class="nav-item"&gt;
                            &lt;a class="nav-link" href="?logout=1"&gt;
                                &lt;i class="bi bi-box-arrow-right"&gt;&lt;/i&gt; 退出登录
                            &lt;/a&gt;
                        &lt;/li&gt;
                    &lt;/ul&gt;
                &lt;/div&gt;
            &lt;/nav&gt;

            &lt;!-- 主内容 --&gt;
            &lt;main class="col-md-9 ms-sm-auto col-lg-10 px-md-4"&gt;
                &lt;div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom"&gt;
                    &lt;h1 class="h2"&gt;&lt;?php echo isset($page_title) ? e($page_title) : '后台管理'; ?&gt;&lt;/h1&gt;
                &lt;/div&gt;

