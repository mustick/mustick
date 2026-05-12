
&lt;?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/session.php';

// 初始化数据库
initDatabase($pdo);

// 检查登录
requireLogin();

// 退出登录
if (isset($_GET['logout'])) {
    logoutUser();
}

// 获取统计数据
$stmt = $pdo-&gt;query("SELECT COUNT(*) FROM products");
$product_count = $stmt-&gt;fetchColumn();

$stmt = $pdo-&gt;query("SELECT COUNT(*) FROM categories");
$category_count = $stmt-&gt;fetchColumn();

$stmt = $pdo-&gt;query("SELECT COUNT(*) FROM admins");
$admin_count = $stmt-&gt;fetchColumn();

// 获取最新产品
$stmt = $pdo-&gt;query("SELECT * FROM products ORDER BY created_at DESC LIMIT 5");
$recent_products = $stmt-&gt;fetchAll(PDO::FETCH_ASSOC);

$page_title = '仪表盘';
require_once '../../includes/admin_header.php';
?&gt;

&lt;div class="row g-3 mb-4"&gt;
    &lt;div class="col-md-4"&gt;
        &lt;div class="card stat-card"&gt;
            &lt;div class="card-body"&gt;
                &lt;div class="d-flex align-items-center"&gt;
                    &lt;div class="rounded-circle bg-primary text-white p-3 me-3"&gt;
                        &lt;i class="bi bi-box-seam fs-4"&gt;&lt;/i&gt;
                    &lt;/div&gt;
                    &lt;div&gt;
                        &lt;h5 class="card-title mb-0"&gt;&lt;?php echo $product_count; ?&gt;&lt;/h5&gt;
                        &lt;p class="text-muted mb-0"&gt;产品总数&lt;/p&gt;
                    &lt;/div&gt;
                &lt;/div&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/div&gt;
    &lt;div class="col-md-4"&gt;
        &lt;div class="card stat-card"&gt;
            &lt;div class="card-body"&gt;
                &lt;div class="d-flex align-items-center"&gt;
                    &lt;div class="rounded-circle bg-success text-white p-3 me-3"&gt;
                        &lt;i class="bi bi-tags fs-4"&gt;&lt;/i&gt;
                    &lt;/div&gt;
                    &lt;div&gt;
                        &lt;h5 class="card-title mb-0"&gt;&lt;?php echo $category_count; ?&gt;&lt;/h5&gt;
                        &lt;p class="text-muted mb-0"&gt;分类总数&lt;/p&gt;
                    &lt;/div&gt;
                &lt;/div&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/div&gt;
    &lt;div class="col-md-4"&gt;
        &lt;div class="card stat-card"&gt;
            &lt;div class="card-body"&gt;
                &lt;div class="d-flex align-items-center"&gt;
                    &lt;div class="rounded-circle bg-info text-white p-3 me-3"&gt;
                        &lt;i class="bi bi-people fs-4"&gt;&lt;/i&gt;
                    &lt;/div&gt;
                    &lt;div&gt;
                        &lt;h5 class="card-title mb-0"&gt;&lt;?php echo $admin_count; ?&gt;&lt;/h5&gt;
                        &lt;p class="text-muted mb-0"&gt;管理员&lt;/p&gt;
                    &lt;/div&gt;
                &lt;/div&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/div&gt;

&lt;div class="card"&gt;
    &lt;div class="card-header d-flex justify-content-between align-items-center"&gt;
        &lt;span&gt;最新产品&lt;/span&gt;
        &lt;a href="products.php" class="btn btn-sm btn-primary"&gt;查看全部&lt;/a&gt;
    &lt;/div&gt;
    &lt;div class="card-body"&gt;
        &lt;?php if (empty($recent_products)): ?&gt;
            &lt;div class="alert alert-info mb-0"&gt;暂无产品数据&lt;/div&gt;
        &lt;?php else: ?&gt;
            &lt;div class="table-responsive"&gt;
                &lt;table class="table table-hover mb-0"&gt;
                    &lt;thead&gt;
                        &lt;tr&gt;
                            &lt;th&gt;产品名称&lt;/th&gt;
                            &lt;th&gt;价格&lt;/th&gt;
                            &lt;th&gt;创建时间&lt;/th&gt;
                            &lt;th&gt;操作&lt;/th&gt;
                        &lt;/tr&gt;
                    &lt;/thead&gt;
                    &lt;tbody&gt;
                        &lt;?php foreach ($recent_products as $product): ?&gt;
                            &lt;tr&gt;
                                &lt;td&gt;&lt;?php echo e($product['name']); ?&gt;&lt;/td&gt;
                                &lt;td&gt;¥&lt;?php echo number_format($product['price'], 2); ?&gt;&lt;/td&gt;
                                &lt;td&gt;&lt;?php echo date('Y-m-d H:i', strtotime($product['created_at'])); ?&gt;&lt;/td&gt;
                                &lt;td&gt;
                                    &lt;a href="products.php?edit=&lt;?php echo $product['id']; ?&gt;" class="btn btn-sm btn-outline-primary table-action-btn"&gt;编辑&lt;/a&gt;
                                &lt;/td&gt;
                            &lt;/tr&gt;
                        &lt;?php endforeach; ?&gt;
                    &lt;/tbody&gt;
                &lt;/table&gt;
            &lt;/div&gt;
        &lt;?php endif; ?&gt;
    &lt;/div&gt;
&lt;/div&gt;

&lt;?php require_once '../../includes/admin_footer.php'; ?&gt;

