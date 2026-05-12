
&lt;?php
// 公共函数文件

/**
 * 安全输出 HTML
 */
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * 重定向
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * 获取所有分类
 */
function getCategories($pdo) {
    $stmt = $pdo-&gt;query("SELECT * FROM categories ORDER BY name");
    return $stmt-&gt;fetchAll(PDO::FETCH_ASSOC);
}

/**
 * 获取所有产品
 */
function getProducts($pdo, $category_id = null) {
    if ($category_id) {
        $stmt = $pdo-&gt;prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.category_id = ? ORDER BY p.created_at DESC");
        $stmt-&gt;execute([$category_id]);
    } else {
        $stmt = $pdo-&gt;query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
    }
    return $stmt-&gt;fetchAll(PDO::FETCH_ASSOC);
}

/**
 * 获取单个产品
 */
function getProduct($pdo, $id) {
    $stmt = $pdo-&gt;prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
    $stmt-&gt;execute([$id]);
    return $stmt-&gt;fetch(PDO::FETCH_ASSOC);
}

/**
 * 上传图片
 */
function uploadImage($file, $upload_dir) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = $file['type'];
    
    if (!in_array($file_type, $allowed_types)) {
        return null;
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $extension;
    $filepath = $upload_dir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return $filename;
    }
    
    return null;
}

/**
 * 初始化数据库表
 */
function initDatabase($pdo) {
    // 分类表
    $pdo-&gt;exec("CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    
    // 产品表
    $pdo-&gt;exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(200) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) DEFAULT 0.00,
        image VARCHAR(255),
        category_id INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    
    // 管理员表
    $pdo-&gt;exec("CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    
    // 检查是否有管理员
    $stmt = $pdo-&gt;query("SELECT COUNT(*) FROM admins");
    if ($stmt-&gt;fetchColumn() == 0) {
        // 插入默认管理员（密码：admin123）
        $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo-&gt;prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
        $stmt-&gt;execute(['admin', $hashed_password]);
    }
    
    // 插入示例分类
    $stmt = $pdo-&gt;query("SELECT COUNT(*) FROM categories");
    if ($stmt-&gt;fetchColumn() == 0) {
        $pdo-&gt;exec("INSERT INTO categories (name, description) VALUES 
            ('电子产品', '各类电子产品'),
            ('服装鞋帽', '时尚服饰'),
            ('家居用品', '生活家居用品')");
    }
}
?&gt;

