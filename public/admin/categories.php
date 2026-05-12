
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
    $stmt = $pdo-&gt;prepare("DELETE FROM categories WHERE id = ?");
    if ($stmt-&gt;execute([$id])) {
        $message = '分类删除成功';
        $message_type = 'success';
    } else {
        $message = '分类删除失败';
        $message_type = 'danger';
    }
}

// 处理添加/编辑
$editing_category = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $pdo-&gt;prepare("SELECT * FROM categories WHERE id = ?");
    $stmt-&gt;execute([$id]);
    $editing_category = $stmt-&gt;fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : 0;
    
    if (empty($name)) {
        $message = '请填写分类名称';
        $message_type = 'danger';
    } else {
        if ($category_id) {
            // 更新分类
            $stmt = $pdo-&gt;prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
            $stmt-&gt;execute([$name, $description, $category_id]);
            $message = '分类更新成功';
        } else {
            // 添加分类
            $stmt = $pdo-&gt;prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
            $stmt-&gt;execute([$name, $description]);
            $message = '分类添加成功';
        }
        $message_type = 'success';
        $editing_category = null;
    }
}

// 获取分类
$categories = getCategories($pdo);

$page_title = '分类管理';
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
        &lt;?php echo $editing_category ? '编辑分类' : '添加分类'; ?&gt;
    &lt;/div&gt;
    &lt;div class="card-body"&gt;
        &lt;form method="POST"&gt;
            &lt;?php if ($editing_category): ?&gt;
                &lt;input type="hidden" name="category_id" value="&lt;?php echo $editing_category['id']; ?&gt;"&gt;
            &lt;?php endif; ?&gt;
            &lt;div class="mb-3"&gt;
                &lt;label class="form-label"&gt;分类名称 *&lt;/label&gt;
                &lt;input type="text" name="name" class="form-control" value="&lt;?php echo $editing_category ? e($editing_category['name']) : ''; ?&gt;" required&gt;
            &lt;/div&gt;
            &lt;div class="mb-3"&gt;
                &lt;label class="form-label"&gt;分类描述&lt;/label&gt;
                &lt;textarea name="description" class="form-control" rows="3"&gt;&lt;?php echo $editing_category ? e($editing_category['description']) : ''; ?&gt;&lt;/textarea&gt;
            &lt;/div&gt;
            &lt;div class="d-flex gap-2"&gt;
                &lt;button type="submit" class="btn btn-primary"&gt;
                    &lt;?php echo $editing_category ? '更新分类' : '添加分类'; ?&gt;
                &lt;/button&gt;
                &lt;?php if ($editing_category): ?&gt;
                    &lt;a href="categories.php" class="btn btn-secondary"&gt;取消&lt;/a&gt;
                &lt;?php endif; ?&gt;
            &lt;/div&gt;
        &lt;/form&gt;
    &lt;/div&gt;
&lt;/div&gt;

&lt;!-- 分类列表 --&gt;
&lt;div class="card"&gt;
    &lt;div class="card-header"&gt;分类列表&lt;/div&gt;
    &lt;div class="card-body"&gt;
        &lt;?php if (empty($categories)): ?&gt;
            &lt;div class="alert alert-info mb-0"&gt;暂无分类数据&lt;/div&gt;
        &lt;?php else: ?&gt;
            &lt;div class="table-responsive"&gt;
                &lt;table class="table table-hover"&gt;
                    &lt;thead&gt;
                        &lt;tr&gt;
                            &lt;th&gt;ID&lt;/th&gt;
                            &lt;th&gt;分类名称&lt;/th&gt;
                            &lt;th&gt;描述&lt;/th&gt;
                            &lt;th&gt;创建时间&lt;/th&gt;
                            &lt;th&gt;操作&lt;/th&gt;
                        &lt;/tr&gt;
                    &lt;/thead&gt;
                    &lt;tbody&gt;
                        &lt;?php foreach ($categories as $category): ?&gt;
                            &lt;tr&gt;
                                &lt;td&gt;&lt;?php echo $category['id']; ?&gt;&lt;/td&gt;
                                &lt;td&gt;&lt;?php echo e($category['name']); ?&gt;&lt;/td&gt;
                                &lt;td&gt;&lt;?php echo e($category['description']); ?&gt;&lt;/td&gt;
                                &lt;td&gt;&lt;?php echo date('Y-m-d H:i', strtotime($category['created_at'])); ?&gt;&lt;/td&gt;
                                &lt;td&gt;
                                    &lt;a href="categories.php?edit=&lt;?php echo $category['id']; ?&gt;" class="btn btn-sm btn-outline-primary table-action-btn"&gt;编辑&lt;/a&gt;
                                    &lt;a href="categories.php?delete=&lt;?php echo $category['id']; ?&gt;" class="btn btn-sm btn-outline-danger" onclick="return confirmDelete('确定删除此分类吗？')"&gt;删除&lt;/a&gt;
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

