
&lt;?php
require_once '../config/database.php';
require_once '../includes/functions.php';

// 获取产品 ID
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$product_id) {
    redirect('index.php');
}

// 初始化数据库
initDatabase($pdo);

// 获取分类
$categories = getCategories($pdo);

// 获取产品
$product = getProduct($pdo, $product_id);
if (!$product) {
    redirect('index.php');
}

$page_title = $product['name'];
require_once '../includes/header.php';
?&gt;

&lt;nav aria-label="breadcrumb" class="mb-4"&gt;
    &lt;ol class="breadcrumb"&gt;
        &lt;li class="breadcrumb-item"&gt;&lt;a href="index.php"&gt;首页&lt;/a&gt;&lt;/li&gt;
        &lt;?php if ($product['category_name']): ?&gt;
            &lt;li class="breadcrumb-item"&gt;&lt;a href="index.php?category=&lt;?php echo $product['category_id']; ?&gt;"&gt;&lt;?php echo e($product['category_name']); ?&gt;&lt;/a&gt;&lt;/li&gt;
        &lt;?php endif; ?&gt;
        &lt;li class="breadcrumb-item active"&gt;&lt;?php echo e($product['name']); ?&gt;&lt;/li&gt;
    &lt;/ol&gt;
&lt;/nav&gt;

&lt;div class="row"&gt;
    &lt;div class="col-md-6 mb-4"&gt;
        &lt;?php if ($product['image']): ?&gt;
            &lt;img src="uploads/&lt;?php echo e($product['image']); ?&gt;" class="img-fluid rounded product-detail-image" alt="&lt;?php echo e($product['name']); ?&gt;"&gt;
        &lt;?php else: ?&gt;
            &lt;div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 400px;"&gt;
                &lt;span class="text-muted"&gt;暂无图片&lt;/span&gt;
            &lt;/div&gt;
        &lt;?php endif; ?&gt;
    &lt;/div&gt;
    &lt;div class="col-md-6"&gt;
        &lt;h1 class="display-5 mb-3"&gt;&lt;?php echo e($product['name']); ?&gt;&lt;/h1&gt;
        &lt;?php if ($product['category_name']): ?&gt;
            &lt;span class="badge bg-primary mb-3"&gt;&lt;?php echo e($product['category_name']); ?&gt;&lt;/span&gt;
        &lt;?php endif; ?&gt;
        &lt;p class="price mb-4"&gt;¥&lt;?php echo number_format($product['price'], 2); ?&gt;&lt;/p&gt;
        &lt;div class="mb-4"&gt;
            &lt;h5&gt;产品描述&lt;/h5&gt;
            &lt;p class="text-muted"&gt;&lt;?php echo nl2br(e($product['description'])); ?&gt;&lt;/p&gt;
        &lt;/div&gt;
        &lt;div class="d-flex gap-2"&gt;
            &lt;a href="index.php" class="btn btn-secondary"&gt;返回列表&lt;/a&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;

&lt;?php require_once '../includes/footer.php'; ?&gt;

