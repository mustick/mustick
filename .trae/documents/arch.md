
# 产品展示网站技术架构文档

## 1. 架构设计
```mermaid
graph TD
    A[用户浏览器] --> B[Web 服务器]
    B --> C[PHP 应用]
    C --> D[MySQL 数据库]
    C --> E[文件系统 图片存储]
    
    subgraph 前台
        F[首页 产品列表]
        G[产品详情页]
    end
    
    subgraph 后台
        H[登录页]
        I[仪表盘]
        J[产品管理]
        K[分类管理]
    end
    
    C --> F
    C --> G
    C --> H
    C --> I
    C --> J
    C --> K
```

## 2. 技术描述
- **前端技术**：HTML5, CSS3, JavaScript, Bootstrap 5
- **后端技术**：PHP 7.4+
- **数据库**：MySQL 5.7+
- **Web 服务器**：Apache / Nginx
- **架构模式**：MVC 简化模式（视图分离，业务逻辑在 PHP 中实现）

## 3. 目录结构
```
/workspace/
├── public/                 # 公开访问目录
│   ├── index.php          # 前台首页
│   ├── product.php        # 产品详情页
│   ├── admin/             # 后台目录
│   │   ├── index.php      # 后台首页
│   │   ├── login.php      # 登录页
│   │   ├── products.php   # 产品管理
│   │   ├── categories.php # 分类管理
│   ├── css/               # 样式文件
│   ├── js/                # JavaScript 文件
│   └── uploads/           # 上传文件目录
├── config/                # 配置文件
│   └── database.php       # 数据库配置
├── includes/              # 公共文件
│   ├── header.php         # 头部文件
│   ├── footer.php         # 底部文件
│   ├── functions.php      # 公共函数
│   └── session.php        # 会话处理
├── sql/                   # 数据库脚本
│   └── schema.sql         # 数据库结构
└── README.md              # 项目说明
```

## 4. 路由定义
| 路由 | 用途 |
|------|------|
| /public/index.php | 前台首页 |
| /public/product.php?id=X | 产品详情页 |
| /public/admin/login.php | 后台登录页 |
| /public/admin/index.php | 后台首页 |
| /public/admin/products.php | 产品管理 |
| /public/admin/categories.php | 分类管理 |

## 5. 数据模型

### 5.1 数据模型定义
```mermaid
erDiagram
    CATEGORY ||--o{ PRODUCT : has
    CATEGORY {
        int id PK
        string name
        string description
        datetime created_at
    }
    PRODUCT {
        int id PK
        string name
        string description
        decimal price
        string image
        int category_id FK
        datetime created_at
    }
    ADMIN {
        int id PK
        string username
        string password
        datetime created_at
    }
```

### 5.2 数据定义语言 (DDL)
```sql
-- 创建数据库
CREATE DATABASE IF NOT EXISTS product_showcase DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE product_showcase;

-- 分类表
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 产品表
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) DEFAULT 0.00,
    image VARCHAR(255),
    category_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 管理员表
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 插入默认管理员（密码：admin123）
INSERT INTO admins (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
```

## 6. 核心功能实现
- **会话管理**：使用 PHP Session 实现用户登录状态保持
- **文件上传**：处理产品图片上传，存储在 uploads 目录
- **数据库操作**：使用 PDO 进行数据库交互，防止 SQL 注入
- **权限控制**：后台页面检查登录状态，未登录跳转到登录页

