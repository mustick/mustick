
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

$message = '';
$message_type = '';

// 处理删除
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // 获取旧图片
    $stmt = $pdo-&gt;prepare("SELECT image FROM products WHERE id = ?");
    $stmt-&gt;execute([$id]);
    $product = $stmt-&gt;fetch(PDO::FETCH_ASSOC);
    
    if ($product) {
        // 删除产品
        $stmt = $pdo-&gt;prepare("DELETE FROM products WHERE id = ?");
        if ($stmt-&gt;execute([$id])) {
            // 删除图片文件
            if ($product['image']) {
                $file_path = '../uploads/' . $product['image'];
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
            }
            $message = '产品删除成功';
            $message_type = 'success';
        } else {
            $message = '产品删除失败';
            $message_type = 'danger';
        }
    }
}

// 处理添加/编辑
$editing_product = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $pdo-&gt;prepare("SELECT * FROM products WHERE id = ?");
    $stmt-&gt;execute([$id]);
    $editing_product = $stmt-&gt;fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = floatval($_POST['price'] ?? 0);
    $category_id = !empty($_POST['category_id']) ? intval($_POST['category_id']) : null;
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    
    if (empty($name)) {
        $message = '请填写产品名称';
        $message_type = 'danger';
    } else {
        $image = null;
        
        // 处理图片上传
        if (isset($_FILES['image']) &amp;&amp; $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $image = uploadImage($_FILES['image'], '../uploads/');
        }
        
        if ($product_id) {
            // 更新产品
            if ($image) {
                // 删除旧图片
                $stmt = $pdo-&gt;prepare("SELECT image FROM products WHERE id = ?");
                $stmt-&gt;execute([$product_id]);
                $old_product = $stmt-&gt;fetch(PDO::FETCH_ASSOC);
                if ($old_product &amp;&amp; $old_product['image']) {
                    $old_file = '../uploads/' . $old_product['image'];
                    if (file_exists($old_file)) {
                        unlink($old_file);
                    }
                }
                $stmt = $pdo-&gt;prepare("UPDATE products SET name = ?, description = ?, price = ?, category_id = ?, image = ? WHERE id = ?");
                $stmt-&gt;execute([$name, $description, $price, $category_id, $image, $product_id]);
            } else {
                $stmt = $pdo-&gt;prepare("UPDATE products SET name = ?, description = ?, price = ?, category_id = ? WHERE id = ?");
                $stmt-&gt;execute([$name, $description, $price, $category_id, $product_id]);
            }
            $message = '产品更新成功';
        } else {
            // 添加产品
            $stmt = $pdo-&gt;prepare("INSERT INTO products (name, description, price, category_id, image) VALUES (?, ?, ?, ?, ?)");
            $stmt-&gt;execute([$name, $description, $price, $category_id, $image]);
            $message = '产品添加成功';
        }
        $message_type = 'success';
        $editing_product = null;
    }
}

// 获取分类
$categories = getCategories($pdo);

// 获取产品
$products = getProducts($pdo);

$page_title = '产品管理';
require_once '../../includes/admin_header.php';
?&gt;

&lt;?php if ($message): ?&gt;
    &lt;div class="alert alert-&lt;?php echo $message_type; ?&gt;"&gt;
        &lt;?php echo e($message); ?&gt;
    &lt;/div&gt;
&lt;?php endif; ?&gt;

&lt;!-- 添加/编辑表单 --&gt;
&lt;div class="card mb-4"&gt;
    &lt;div class="card-header"&gt;
        &lt;?php echo $editing_product ? '编辑产品' : '添加产品'; ?&gt;
    &lt;/div&gt;
    &lt;div class="card-body"&gt;
        &lt;form method="POST" enctype="multipart/form-data"&gt;
            &lt;?php if ($editing_product): ?&gt;
                &lt;input type="hidden" name="product_id" value="&lt;?php echo $editing_product['id']; ?&gt;"&gt;
            &lt;?php endif; ?&gt;
            &lt;div class="row"&gt;
                &lt;div class="col-md-6 mb-3"&gt;
                    &lt;label class="form-label"&gt;产品名称 *&lt;/label&gt;
                    &lt;input type="text" name="name" class="form-control" value="&lt;?php echo $editing_product ? e($editing_product['name']) : ''; ?&gt;" required&gt;
                &lt;/div&gt;
                &lt;div class="col-md-6 mb-3"&gt;
                    &lt;label class="form-label"&gt;价格&lt;/label&gt;
                    &lt;input type="number" name="price" step="0.01" class="form-control" value="&lt;?php echo $editing_product ? $editing_product['price'] : '0.00'; ?&gt;"&gt;
                &lt;/div&gt;
            &lt;/div&gt;
            &lt;div class="mb-3"&gt;
                &lt;label class="form-label"&gt;分类&lt;/label&gt;
                &lt;select name="category_id" class="form-select"&gt;
                    &lt;option value=""&gt;选择分类&lt;/option&gt;
                    &lt;?php foreach ($categories as $cat): ?&gt;
                        &lt;option value="&lt;?php echo $cat['id']; ?&gt;" &lt;?php echo $editing_product &amp;&amp; $editing_product['category_id'] == $cat['id'] ? 'selected' : ''; ?&gt;&gt;
                            &lt;?php echo e($cat['name']); ?&gt;
                        &lt;/option&gt;
                    &lt;?php endforeach; ?&gt;
                &lt;/select&gt;
            &lt;/div&gt;
            &lt;div class="mb-3"&gt;
                &lt;label class="form-label"&gt;产品描述&lt;/label&gt;
                &lt;textarea name="description" class="form-control" rows="3"&gt;&lt;?php echo $editing_product ? e($editing_product['description']) : ''; ?&gt;&lt;/textarea&gt;
            &lt;/div&gt;
            &lt;div class="mb-3"&gt;
                &lt;label class="form-label"&gt;产品图片&lt;/label&gt;
                &lt;input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(this, 'image-preview')"&gt;
                &lt;?php if ($editing_product &amp;&amp; $editing_product['image']): ?&gt;
                    &lt;img src="../uploads/&lt;?php echo e($editing_product['image']); ?&gt;" id="image-preview" class="img-preview"&gt;
                &lt;?php else: ?&gt;
                    &lt;img id="image-preview" class="img-preview" style="display: none;"&gt;
                &lt;?php endif; ?&gt;
            &lt;/div&gt;
            &lt;div class="d-flex gap-2"&gt;
                &lt;button type="submit" class="btn btn-primary"&gt;
                    &lt;?php echo $editing_product ? '更新产品' : '添加产品'; ?&gt;
                &lt;/button&gt;
                &lt;?php if ($editing_product): ?&gt;
                    &lt;a href="products.php" class="btn btn-secondary"&gt;取消&lt;/a&gt;
                &lt;?php endif; ?&gt;
            &lt;/div&gt;
        &lt;/form&gt;
    &lt;/div&gt;
&lt;/div&gt;

&lt;!-- 产品列表 --&gt;
&lt;div class="card"&gt;
    &lt;div class="card-header"&gt;产品列表&lt;/div&gt;
    &lt;div class="card-body"&gt;
        &lt;?php if (empty($products)): ?&gt;
            &lt;div class="alert alert-info mb-0"&gt;暂无产品数据&lt;/div&gt;
        &lt;?php else: ?&gt;
            &lt;div class="table-responsive"&gt;
                &lt;table class="table table-hover"&gt;
                    &lt;thead&gt;
                        &lt;tr&gt;
                            &lt;th&gt;图片&lt;/th&gt;
                            &lt;th&gt;产品名称&lt;/th&gt;
                            &lt;th&gt;分类&lt;/th&gt;
                            &lt;th&gt;价格&lt;/th&gt;
                            &lt;th&gt;创建时间&lt;/th&gt;
                            &lt;th&gt;操作&lt;/th&gt;
                        &lt;/tr&gt;
                    &lt;/thead&gt;
                    &lt;tbody&gt;
                        &lt;?php foreach ($products as $product): ?&gt;
                            &lt;tr&gt;
                                &lt;td&gt;
                                    &lt;?php if ($product['image']): ?&gt;
                                        &lt;img src="../uploads/&lt;?php echo e($product['image']); ?&gt;" style="width: 50px; height: 50px; object-fit: cover;"&gt;
                                    &lt;?php else: ?&gt;
                                        &lt;span class="text-muted"&gt;-&lt;/span&gt;
                                    &lt;?php endif; ?&gt;
                                &lt;/td&gt;
                                &lt;td&gt;&lt;?php echo e($product['name']); ?&gt;&lt;/td&gt;
                                &lt;td&gt;&lt;?php echo $product['category_name'] ? e($product['category_name']) : '-'; ?&gt;&lt;/td&gt;
                                &lt;td&gt;¥&lt;?php echo number_format($product['price'], 2); ?&gt;&lt;/td&gt;
                                &lt;td&gt;&lt;?php echo date('Y-m-d H:i', strtotime($product['created_at'])); ?&gt;&lt;/td&gt;
                                &lt;td&gt;
                                    &lt;a href="products.php?edit=&lt;?php echo $product['id']; ?&gt;" class="btn btn-sm btn-outline-primary table-action-btn"&gt;编辑&lt;/a&gt;
                                    &lt;a href="products.php?delete=&lt;?php echo $product['id']; ?&gt;" class="btn btn-sm btn-outline-danger" onclick="return confirmDelete('确定删除此产品吗？')"&gt;删除&lt;/a&gt;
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

