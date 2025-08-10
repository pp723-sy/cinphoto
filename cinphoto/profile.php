<?php
require_once 'config.php';

// 检查用户是否登录
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = getDBConnection();

// 获取当前用户信息
$user_id = $_SESSION['user_id'];
$user_query = $conn->prepare("SELECT * FROM users WHERE id = ?");
$user_query->bind_param("i", $user_id);
$user_query->execute();
$user_result = $user_query->get_result();

if ($user_result->num_rows === 0) {
    // 用户不存在，退出登录
    session_destroy();
    header("Location: login.php");
    exit();
}

$user = $user_result->fetch_assoc();

// 获取用户统计数据
$stats = [];
$stats_query = $conn->prepare("SELECT 
    COUNT(m.id) AS movie_count, 
    SUM(m.view_count) AS total_views,
    COUNT(c.id) AS comment_count
    FROM users u
    LEFT JOIN movies m ON u.id = m.user_id
    LEFT JOIN comments c ON u.id = c.user_id
    WHERE u.id = ?");
$stats_query->bind_param("i", $user_id);
$stats_query->execute();
$stats_result = $stats_query->get_result();
$stats = $stats_result->fetch_assoc();

// 获取用户上传的电影
$user_movies = [];
$movies_query = $conn->prepare("SELECT m.id, m.title, m.view_count, i.image_path AS cover_image
                               FROM movies m
                               JOIN images i ON m.id = i.movie_id AND i.is_cover = 1
                               WHERE m.user_id = ?
                               ORDER BY m.created_at DESC");
$movies_query->bind_param("i", $user_id);
$movies_query->execute();
$movies_result = $movies_query->get_result();

if ($movies_result) {
    while ($row = $movies_result->fetch_assoc()) {
        $user_movies[] = $row;
    }
}

$conn->close();

include 'header.php';
?>

<div class="container main-content">
    <!-- 用户信息头部 -->
    <div class="profile-header">
        <img src="<?php echo htmlspecialchars($user['avatar']); ?>" 
             alt="<?php echo htmlspecialchars($user['username']); ?>" 
             class="profile-avatar">
        <div class="profile-info">
            <h2><?php echo htmlspecialchars($user['username']); ?></h2>
            <p><?php echo htmlspecialchars($user['email']); ?></p>
            <p><?php echo htmlspecialchars($user['profile']); ?></p>
            
            <div class="profile-stats">
                <div class="stat-item">
                    <div class="stat-value"><?php echo $stats['movie_count'] ?? 0; ?></div>
                    <div class="stat-label">上传电影</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value"><?php echo number_format($stats['total_views'] ?? 0); ?></div>
                    <div class="stat-label">总浏览量</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value"><?php echo $stats['comment_count'] ?? 0; ?></div>
                    <div class="stat-label">评论数</div>
                </div>
            </div>
        </div>
    </div>
    
    <h2 class="section-title">我的上传</h2>
    
    <?php if (empty($user_movies)): ?>
        <div class="alert alert-info" style="background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            您还没有上传过任何电影图片，<a href="upload.php">立即上传</a>
        </div>
    <?php else: ?>
        <div class="movies-grid">
            <?php foreach ($user_movies as $movie): ?>
            <div class="movie-card">
                <a href="movie.php?id=<?php echo $movie['id']; ?>">
                    <img src="<?php echo htmlspecialchars($movie['cover_image']); ?>" 
                         alt="<?php echo htmlspecialchars($movie['title']); ?>" 
                         class="movie-image">
                </a>
                <div class="movie-info">
                    <h3 class="movie-title">
                        <a href="movie.php?id=<?php echo $movie['id']; ?>">
                            <?php echo htmlspecialchars($movie['title']); ?>
                        </a>
                    </h3>
                    <div class="movie-stats">
                        <div class="stats-item">
                            <i class="far fa-eye"></i>
                            <span><?php echo number_format($movie['view_count']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>