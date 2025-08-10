<?php
require_once 'config.php';

// 获取所有电影数据（带封面图片）
$conn = getDBConnection();
$movies = [];

// 查询电影数据（带封面图片）
$query = "SELECT m.id, m.title, m.description, m.view_count, 
                 u.username, u.avatar,
                 i.image_path AS cover_image
          FROM movies m
          JOIN users u ON m.user_id = u.id
          JOIN images i ON m.id = i.movie_id AND i.is_cover = 1
          ORDER BY m.created_at DESC";

$result = $conn->query($query);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        // 获取评论数量
        $comment_query = $conn->prepare("SELECT COUNT(*) AS comment_count FROM comments WHERE movie_id = ?");
        $comment_query->bind_param("i", $row['id']);
        $comment_query->execute();
        $comment_result = $comment_query->get_result();
        $comment_count = $comment_result->fetch_assoc()['comment_count'];
        
        $row['comment_count'] = $comment_count;
        $movies[] = $row;
    }
}

// 获取热门电影（按浏览量排序）
$popular_movies = [];
$popular_query = "SELECT m.id, m.title, i.image_path AS cover_image, m.view_count
                 FROM movies m
                 JOIN images i ON m.id = i.movie_id AND i.is_cover = 1
                 ORDER BY m.view_count DESC
                 LIMIT 4";

$popular_result = $conn->query($popular_query);
if ($popular_result) {
    while ($row = $popular_result->fetch_assoc()) {
        $popular_movies[] = $row;
    }
}

$conn->close();

include 'header.php';
?>

<div class="container main-content">
    <h2 class="section-title">社区最新</h2>
    
    <div class="movies-grid">
        <?php foreach ($movies as $movie): ?>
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
                <div class="movie-meta">
                    <div class="movie-user">
                        <img src="<?php echo htmlspecialchars($movie['avatar']); ?>" 
                             alt="<?php echo htmlspecialchars($movie['username']); ?>" 
                             class="user-avatar">
                        <span><?php echo htmlspecialchars($movie['username']); ?></span>
                    </div>
                    <div class="movie-stats">
                        <div class="stats-item">
                            <i class="far fa-eye"></i>
                            <span><?php echo number_format($movie['view_count']); ?></span>
                        </div>
                        <div class="stats-item">
                            <i class="far fa-comment"></i>
                            <span><?php echo $movie['comment_count']; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <h2 class="section-title">热门电影</h2>
    
    <div class="movies-grid">
        <?php foreach ($popular_movies as $movie): ?>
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
</div>

<?php include 'footer.php'; ?>