
&lt;!DOCTYPE html&gt;
&lt;html lang="zh-CN"&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;meta name="viewport" content="width=device-width, initial-scale=1.0"&gt;
    &lt;title&gt;&lt;?php echo isset($page_title) ? e($page_title) . ' - ' : ''; ?&gt;产品展示网站&lt;/title&gt;
    &lt;link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"&gt;
    &lt;link rel="stylesheet" href="css/style.css"&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;nav class="navbar navbar-expand-lg navbar-dark bg-primary"&gt;
        &lt;div class="container"&gt;
            &lt;a class="navbar-brand" href="index.php"&gt;产品展示&lt;/a&gt;
            &lt;button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"&gt;
                &lt;span class="navbar-toggler-icon"&gt;&lt;/span&gt;
            &lt;/button&gt;
            &lt;div class="collapse navbar-collapse" id="navbarNav"&gt;
                &lt;ul class="navbar-nav me-auto"&gt;
                    &lt;li class="nav-item"&gt;
                        &lt;a class="nav-link&lt;?php echo !isset($_GET['category']) ? ' active' : ''; ?&gt;" href="index.php"&gt;全部产品&lt;/a&gt;
                    &lt;/li&gt;
                    &lt;?php 
                    if (isset($categories)) {
                        foreach ($categories as $cat) {
                            $active = isset($_GET['category']) &amp;&amp; $_GET['category'] == $cat['id'] ? ' active' : '';
                            echo '&lt;li class="nav-item"&gt;&lt;a class="nav-link' . $active . '" href="index.php?category=' . $cat['id'] . '"&gt;' . e($cat['name']) . '&lt;/a&gt;&lt;/li&gt;';
                        }
                    }
                    ?&gt;
                &lt;/ul&gt;
                &lt;ul class="navbar-nav"&gt;
                    &lt;li class="nav-item"&gt;
                        &lt;a class="nav-link" href="admin/login.php"&gt;后台管理&lt;/a&gt;
                    &lt;/li&gt;
                &lt;/ul&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/nav&gt;
    &lt;main class="container mt-4"&gt;

