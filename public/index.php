
&lt;?php
require_once '../config/database.php';
require_once '../includes/functions.php';

// 初始化数据库
initDatabase($pdo);

// 获取分类
$categories = getCategories($pdo);

// 获取产品
$category_id = isset($_GET['category']) ? intval($_GET['category']) : null;
$products = getProducts($pdo, $category_id);

$page_title = '产品列表';
require_once '../includes/header.php';
?&gt;

&lt;div class="row mb-4"&gt;
    &lt;div class="col-12"&gt;
        &lt;h1 class="display-5"&gt;产品展示&lt;/h1&gt;
        &lt;p class="lead text-muted"&gt;浏览我们的优质产品&lt;/p&gt;
    &lt;/div&gt;
&lt;/div&gt;

&lt;?php if (empty($products)): ?&gt;
    &lt;div class="alert alert-info"&gt;
        暂无产品数据，请先进入后台添加产品。
    &lt;/div&gt;
&lt;?php else: ?&gt;
    &lt;div class="row g-4"&gt;
        &lt;?php foreach ($products as $product): ?&gt;
            &lt;div class="col-md-4 col-lg-3"&gt;
                &lt;div class="card product-card h-100"&gt;
                    &lt;?php if ($product['image']): ?&gt;
                        &lt;img src="uploads/&lt;?php echo e($product['image']); ?&gt;" class="card-img-top" alt="&lt;?php echo e($product['name']); ?&gt;"&gt;
                    &lt;?php else: ?&gt;
                        &lt;div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;"&gt;
                            &lt;span class="text-muted"&gt;暂无图片&lt;/span&gt;
                        &lt;/div&gt;
                    &lt;?php endif; ?&gt;
                    &lt;div class="card-body"&gt;
                        &lt;h5 class="card-title"&gt;&lt;?php echo e($product['name']); ?&gt;&lt;/h5&gt;
                        &lt;?php if ($product['category_name']): ?&gt;
                            &lt;span class="badge bg-secondary mb-2"&gt;&lt;?php echo e($product['category_name']); ?&gt;&lt;/span&gt;
                        &lt;?php endif; ?&gt;
                        &lt;p class="card-text text-truncate"&gt;&lt;?php echo e($product['description']); ?&gt;&lt;/p&gt;
                        &lt;p class="price mb-3"&gt;¥&lt;?php echo number_format($product['price'], 2); ?&gt;&lt;/p&gt;
                        &lt;a href="product.php?id=&lt;?php echo $product['id']; ?&gt;" class="btn btn-primary w-100"&gt;查看详情&lt;/a&gt;
                    &lt;/div&gt;
                &lt;/div&gt;
            &lt;/div&gt;
        &lt;?php endforeach; ?&gt;
    &lt;/div&gt;
&lt;?php endif; ?&gt;

&lt;?php require_once '../includes/footer.php'; ?&gt;

