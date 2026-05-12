
# 产品展示网站

一个基于 PHP + MySQL 的产品展示网站，包含完整的后台管理功能。

## 功能特性

### 前台功能
- 产品列表展示（网格布局）
- 按分类筛选产品
- 产品详情页面
- 响应式设计

### 后台功能
- 管理员登录
- 仪表盘（数据统计）
- 产品管理（添加、编辑、删除）
- 分类管理（添加、编辑、删除）
- 图片上传功能

## 技术栈

- 后端: PHP 7.4+
- 数据库: MySQL 5.7+
- 前端: HTML5, CSS3, JavaScript, Bootstrap 5
- 架构: 简化版 MVC 模式

## 安装说明

### 1. 环境要求

- PHP 7.4 或更高版本
- MySQL 5.7 或更高版本
- Apache/Nginx 服务器
- 确保启用了 PDO 扩展

### 2. 文件权限设置

确保 `public/uploads` 目录可写：

```bash
chmod 755 public/uploads
```

### 3. 数据库配置

编辑 `config/database.php` 文件，修改数据库连接信息：

```php
$host = 'localhost';        // 数据库主机
$dbname = 'product_showcase'; // 数据库名称
$username = 'root';         // 数据库用户名
$password = '';             // 数据库密码
```

### 4. 数据库初始化

系统会自动创建数据库和表，并添加默认数据：

- 默认管理员账号: `admin`
- 默认管理员密码: `admin123`

## 使用说明

### 前台访问

访问网站根目录的 `public` 文件夹：

```
http://your-domain.com/public/
```

### 后台访问

访问后台登录页面：

```
http://your-domain.com/public/admin/login.php
```

使用默认账号登录。

### 后台功能

1. **仪表盘**: 查看产品和分类统计
2. **产品管理**: 添加、编辑、删除产品，支持上传产品图片
3. **分类管理**: 管理产品分类

## 目录结构

```
/workspace/
├── config/                 # 配置文件
│   └── database.php       # 数据库配置
├── includes/              # 公共文件
│   ├── functions.php      # 公共函数
│   ├── session.php        # 会话处理
│   ├── header.php         # 前台头部
│   ├── footer.php         # 前台底部
│   ├── admin_header.php   # 后台头部
│   └── admin_footer.php   # 后台底部
├── public/                # Web 根目录
│   ├── index.php          # 前台首页
│   ├── product.php        # 产品详情
│   ├── admin/             # 后台管理
│   │   ├── index.php      # 仪表盘
│   │   ├── login.php      # 登录页
│   │   ├── products.php   # 产品管理
│   │   └── categories.php # 分类管理
│   ├── css/               # 样式文件
│   │   └── style.css
│   ├── js/                # JavaScript 文件
│   │   └── script.js
│   └── uploads/           # 上传文件目录
└── README.md              # 说明文档
```

## 安全建议

1. 修改默认管理员密码
2. 为 `public/uploads` 目录设置适当的权限（不要设置为 777）
3. 在生产环境中隐藏 PHP 错误信息
4. 使用 HTTPS 保护数据传输
5. 定期备份数据库

## 开发说明

本项目采用简洁的架构设计，易于维护和扩展。所有数据库操作使用 PDO 预处理语句，防止 SQL 注入。

## 许可证

MIT License

