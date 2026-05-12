
&lt;?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../includes/session.php';

// 初始化数据库
initDatabase($pdo);

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = '请填写用户名和密码';
    } else {
        $stmt = $pdo-&gt;prepare("SELECT * FROM admins WHERE username = ?");
        $stmt-&gt;execute([$username]);
        $admin = $stmt-&gt;fetch(PDO::FETCH_ASSOC);
        
        if ($admin &amp;&amp; password_verify($password, $admin['password'])) {
            loginUser($admin['id'], $admin['username']);
            redirect('index.php');
        } else {
            $error = '用户名或密码错误';
        }
    }
}

if (isLoggedIn()) {
    redirect('index.php');
}
?&gt;
&lt;!DOCTYPE html&gt;
&lt;html lang="zh-CN"&gt;
&lt;head&gt;
    &lt;meta charset="UTF-8"&gt;
    &lt;meta name="viewport" content="width=device-width, initial-scale=1.0"&gt;
    &lt;title&gt;登录 - 后台管理&lt;/title&gt;
    &lt;link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"&gt;
    &lt;link rel="stylesheet" href="../css/style.css"&gt;
&lt;/head&gt;
&lt;body class="bg-light"&gt;
    &lt;div class="container"&gt;
        &lt;div class="row justify-content-center align-items-center min-vh-100"&gt;
            &lt;div class="col-md-6 col-lg-4"&gt;
                &lt;div class="card shadow-lg"&gt;
                    &lt;div class="card-body p-5"&gt;
                        &lt;h3 class="text-center mb-4"&gt;后台登录&lt;/h3&gt;
                        &lt;?php if ($error): ?&gt;
                            &lt;div class="alert alert-danger"&gt;&lt;?php echo e($error); ?&gt;&lt;/div&gt;
                        &lt;?php endif; ?&gt;
                        &lt;form method="POST"&gt;
                            &lt;div class="mb-3"&gt;
                                &lt;label class="form-label"&gt;用户名&lt;/label&gt;
                                &lt;input type="text" name="username" class="form-control" required autofocus&gt;
                            &lt;/div&gt;
                            &lt;div class="mb-4"&gt;
                                &lt;label class="form-label"&gt;密码&lt;/label&gt;
                                &lt;input type="password" name="password" class="form-control" required&gt;
                            &lt;/div&gt;
                            &lt;button type="submit" class="btn btn-primary w-100"&gt;登录&lt;/button&gt;
                        &lt;/form&gt;
                        &lt;div class="text-center mt-3"&gt;
                            &lt;a href="../index.php" class="text-decoration-none"&gt;返回前台&lt;/a&gt;
                        &lt;/div&gt;
                        &lt;div class="text-center mt-2 text-muted small"&gt;
                            默认账号: admin / 密码: admin123
                        &lt;/div&gt;
                    &lt;/div&gt;
                &lt;/div&gt;
            &lt;/div&gt;
        &lt;/div&gt;
    &lt;/div&gt;
&lt;/body&gt;
&lt;/html&gt;

