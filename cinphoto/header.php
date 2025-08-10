<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CinPhoto - 电影图片相册分享平台</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
      :root {
        --primary: #3498db;
        --secondary: #2c3e50;
        --accent: #e74c3c;
        --light: #ecf0f1;
        --dark: #2c3e50;
        --gray: #95a5a6;
        --success: #2ecc71;
      }

      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      }

      body {
        background-color: #f5f7fa;
        color: #333;
        line-height: 1.6;
      }

      .container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
      }

      /* 头部样式 */
      header {
        background-color: var(--secondary);
        color: white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 0;
        z-index: 1000;
      }

      .header-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 0;
      }

      .logo {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.8rem;
        font-weight: bold;
        color: white;
        text-decoration: none;
      }

      .logo i {
        color: var(--accent);
      }

      nav ul {
        display: flex;
        list-style: none;
        gap: 20px;
      }

      nav a {
        color: white;
        text-decoration: none;
        font-weight: 500;
        padding: 8px 15px;
        border-radius: 4px;
        transition: all 0.3s ease;
      }

      nav a:hover,
      nav a.active {
        background-color: rgba(255, 255, 255, 0.1);
      }

      .user-actions {
        display: flex;
        align-items: center;
        gap: 15px;
      }

      .btn {
        padding: 8px 20px;
        border-radius: 4px;
        text-decoration: none;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
      }

      .btn-primary {
        background-color: var(--primary);
        color: white;
      }

      .btn-outline {
        background-color: transparent;
        border: 1px solid white;
        color: white;
      }

      .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      }

      /* 搜索框样式 */
      .search-container {
        background-color: var(--dark);
        padding: 30px 0;
        text-align: center;
      }

      .search-box {
        max-width: 600px;
        margin: 0 auto;
        position: relative;
      }

      .search-box input {
        width: 100%;
        padding: 15px 20px;
        border-radius: 50px;
        border: none;
        font-size: 1.1rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      }

      .search-box button {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: var(--primary);
        border: none;
        color: white;
        padding: 10px 20px;
        border-radius: 50px;
        cursor: pointer;
      }

      /* 主要内容区样式 */
      .main-content {
        padding: 40px 0;
      }

      .section-title {
        font-size: 1.8rem;
        margin-bottom: 25px;
        color: var(--dark);
        position: relative;
        padding-bottom: 10px;
      }

      .section-title::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        width: 70px;
        height: 3px;
        background-color: var(--primary);
      }

      .movies-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
      }

      .movie-card {
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
      }

      .movie-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
      }

      .movie-image {
        height: 200px;
        width: 100%;
        object-fit: cover;
      }

      .movie-info {
        padding: 15px;
      }

      .movie-title {
        font-size: 1.2rem;
        margin-bottom: 8px;
        color: var(--dark);
      }

      .movie-meta {
        display: flex;
        justify-content: space-between;
        color: var(--gray);
        font-size: 0.9rem;
      }

      .movie-user {
        display: flex;
        align-items: center;
        gap: 5px;
      }

      .user-avatar {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        object-fit: cover;
      }

      .movie-stats {
        display: flex;
        gap: 10px;
      }

      .stats-item {
        display: flex;
        align-items: center;
        gap: 3px;
      }

      /* 上传表单样式 */
      .upload-form {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        max-width: 800px;
        margin: 0 auto;
      }

      .form-group {
        margin-bottom: 20px;
      }

      .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
      }

      .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 1rem;
      }

      textarea.form-control {
        min-height: 120px;
        resize: vertical;
      }

      .image-preview {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-top: 15px;
      }

      .preview-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        height: 100px;
      }

      .preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
      }

      .preview-item .remove {
        position: absolute;
        top: 5px;
        right: 5px;
        background: rgba(0, 0, 0, 0.5);
        color: white;
        border: none;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        cursor: pointer;
      }

      /* 登录/注册表单 */
      .auth-container {
        max-width: 500px;
        margin: 0 auto;
      }

      .auth-card {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
      }

      .auth-title {
        text-align: center;
        margin-bottom: 25px;
        color: var(--dark);
      }

      .form-footer {
        text-align: center;
        margin-top: 20px;
      }

      /* 用户中心样式 */
      .profile-header {
        display: flex;
        gap: 30px;
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
      }

      .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--primary);
      }

      .profile-info h2 {
        margin-bottom: 10px;
      }

      .profile-stats {
        display: flex;
        gap: 20px;
        margin: 15px 0;
      }

      .stat-item {
        text-align: center;
      }

      .stat-value {
        font-size: 1.5rem;
        font-weight: bold;
        color: var(--primary);
      }

      .stat-label {
        font-size: 0.9rem;
        color: var(--gray);
      }

      /* 页脚样式 */
      footer {
        background-color: var(--dark);
        color: white;
        padding: 50px 0 20px;
        margin-top: 50px;
      }

      .footer-content {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        margin-bottom: 40px;
      }

      .footer-column h3 {
        margin-bottom: 20px;
        font-size: 1.2rem;
      }

      .footer-column ul {
        list-style: none;
      }

      .footer-column ul li {
        margin-bottom: 10px;
      }

      .footer-column a {
        color: #ccc;
        text-decoration: none;
        transition: color 0.3s;
      }

      .footer-column a:hover {
        color: white;
      }

      .copyright {
        text-align: center;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        color: #aaa;
        font-size: 0.9rem;
      }

      /* 响应式设计 */
      @media (max-width: 992px) {
        .footer-content {
          grid-template-columns: repeat(2, 1fr);
        }
      }

      @media (max-width: 768px) {
        .header-container {
          flex-direction: column;
          gap: 15px;
        }

        nav ul {
          flex-wrap: wrap;
          justify-content: center;
        }

        .movies-grid {
          grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        }

        .profile-header {
          flex-direction: column;
          align-items: center;
          text-align: center;
        }

        .profile-stats {
          justify-content: center;
        }
      }

      @media (max-width: 576px) {
        .footer-content {
          grid-template-columns: 1fr;
        }

        .movies-grid {
          grid-template-columns: 1fr;
        }
      }
    </style>
</head>
<body>
    <!-- 头部导航 -->
    <header>
        <div class="container header-container">
            <a href="index.html" class="logo">
                <i class="fas fa-film"></i>
                CinPhoto
            </a>
            
            <nav>
                <ul>
                    <li><a href="index.html" <?= $current_page === 'index.php' ? 'class="active"' : '' ?>>首页</a></li>
                    <li><a href="community.php" <?= $current_page === 'community.php' ? 'class="active"' : '' ?>>社区</a></li>
                    <li><a href="upload.php" <?= $current_page === 'upload.php' ? 'class="active"' : '' ?>>上传</a></li>
                    <li><a href="profile.php" <?= $current_page === 'profile.php' ? 'class="active"' : '' ?>>用户中心</a></li>
                </ul>
            </nav>
            
            <div class="user-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span style="color: white;">欢迎, <?= htmlspecialchars($_SESSION['username']) ?></span>
                    <a href="logout.php" class="btn btn-outline">退出</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline">登录</a>
                    <a href="register.php" class="btn btn-primary">注册</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- 搜索区域 (仅首页显示) -->
    <?php if ($current_page === 'index.html'): ?>
    <div class="search-container">
        <div class="container">
            <div class="search-box">
                <form action="search.php" method="GET">
                    <input type="text" name="q" placeholder="搜索电影、用户或关键词...">
                    <button type="submit"><i class="fas fa-search"></i> 搜索</button>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- 主要内容 -->
    <div class="container main-content">