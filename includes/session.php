
&lt;?php
// 会话处理文件
session_start();

/**
 * 检查用户是否登录
 */
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

/**
 * 要求登录
 */
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

/**
 * 登录用户
 */
function loginUser($admin_id, $username) {
    $_SESSION['admin_id'] = $admin_id;
    $_SESSION['username'] = $username;
}

/**
 * 登出用户
 */
function logoutUser() {
    session_destroy();
    redirect('login.php');
}

/**
 * 获取当前用户信息
 */
function getCurrentUser() {
    if (isLoggedIn()) {
        return [
            'id' =&gt; $_SESSION['admin_id'],
            'username' =&gt; $_SESSION['username']
        ];
    }
    return null;
}
?&gt;

