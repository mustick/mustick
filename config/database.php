
&lt;?php
// 数据库配置文件
$host = 'localhost';
$dbname = 'product_showcase';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo-&gt;setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 创建数据库
    $pdo-&gt;exec("CREATE DATABASE IF NOT EXISTS `$dbname` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo-&gt;exec("USE `$dbname`");
    
} catch(PDOException $e) {
    die("数据库连接失败: " . $e-&gt;getMessage());
}
?&gt;

