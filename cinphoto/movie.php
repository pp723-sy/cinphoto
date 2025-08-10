<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header("Location: community.php");
    exit();
}

$movie_id = intval($_GET['id']);
$conn = getDBConnection();

// 获取电影基本信息
$movie_query = $conn->prepare("SELECT m.*, u.username, u.avatar 
                               FROM movies m 
                               JOIN users u ON m.user_id = u.id 
                               WHERE m.id = ?");
$movie_query->bind_param("i", $movie_id);
$movie_query->execute();
$movie_result = $movie_query->get_result();

if ($movie_result->num_rows === 0) {
    // 电影不存在
    header("Location: community.php");
    exit();
}

$movie = $movie_result->fetch_assoc();

// 增加浏览量
$update_view = $conn->prepare("UPDATE movies SET view_count = view_count + 1 WHERE id = ?");
$update_view->bind_param("i", $movie_id);
$update_view->execute();

// 获取电影图片
$images = [];
$images_query = $conn->prepare("SELECT * FROM images WHERE movie_id = ?");
$images_query->bind_param("i", $movie_id);
$images_query->execute();
$images_result = $images_query->get_result();

if ($images_result) {
    while ($row = $images_result->fetch_assoc()) {
        $images[] = $row;
    }
}

// 获取评论
$comments = [];
$comments_query = $conn->prepare("SELECT c.*, u.username, u.avatar 
                                  FROM comments c
                                  JOIN users u ON c.user_id = u.id
                                  WHERE c.movie_id = ?
                                  ORDER BY c.created_at DESC");
$comments_query->bind_param("i", $movie_id);
$comments_query->execute();
$comments_result = $comments_query->get_result();

if ($comments_result) {
    while ($row = $comments_result->fetch_assoc()) {
        $comments[] = $row;
    }
}

$conn->close();

include 'header.php';
?>

<div class="container main-content">
    <div class="movie-detail">
        <h1 class="section-title"><?php echo htmlspecialchars($movie['title']); ?></h1>
        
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
                    <span><?php echo count($comments); ?></span>
                </div>
            </div>
        </div>
        
        <div class="movie-description">
            <?php echo nl2br(htmlspecialchars($movie['description'])); ?>
        </div>
        
        <h3 class="sub-title">电影图片</h3>
        <div class="movie-images-grid">
            <?php foreach ($images as $image): ?>
            <div class="movie-image-item">
                <img src="<?php echo htmlspecialchars($image['image_path']); ?>" 
                     alt="<?php echo htmlspecialchars($movie['title']); ?>">
            </div>
            <?php endforeach; ?>
        </div>
        
        <h3 class="sub-title">评论 (<?php echo count($comments); ?>)</h3>
        
        <?php if (isset($_SESSION['user_id'])): ?>
        <div class="comment-form">
            <form method="post" action="add_comment.php">
                <input type="hidden" name="movie_id" value="<?php echo $movie_id; ?>">
                <div class="form-group">
                    <textarea name="content" class="form-control" rows="4" placeholder="写下你的评论..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">发表评论</button>
            </form>
        </div>
        <?php else: ?>
        <div class="alert alert-info">
            请<a href="login.php">登录</a>后发表评论
        </div>
        <?php endif; ?>
        
        <div class="comments-list">
            <?php if (empty($comments)): ?>
                <p>暂无评论</p>
            <?php else: ?>
                <?php foreach ($comments as $comment): ?>
                <div class="comment-item">
                    <div class="comment-header">
                        <img src="<?php echo htmlspecialchars($comment['avatar']); ?>" 
                             alt="<?php echo htmlspecialchars($comment['username']); ?>" 
                             class="comment-avatar">
                        <div class="comment-author"><?php echo htmlspecialchars($comment['username']); ?></div>
                        <div class="comment-date"><?php echo date('Y-m-d H:i', strtotime($comment['created_at'])); ?></div>
                    </div>
                    <div class="comment-content">
                        <?php echo nl2br(htmlspecialchars($comment['content'])); ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<style>
    .movie-detail {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }
    
    .movie-meta {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .movie-description {
        margin-bottom: 30px;
        line-height: 1.8;
    }
    
    .movie-images-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }
    
    .movie-image-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .sub-title {
        font-size: 1.5rem;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid var(--primary);
    }
    
    .comment-form {
        margin-bottom: 30px;
    }
    
    .comment-item {
        padding: 20px;
        border-bottom: 1px solid #eee;
    }
    
    .comment-header {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
    }
    
    .comment-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 15px;
    }
    
    .comment-author {
        font-weight: bold;
        margin-right: 15px;
    }
    
    .comment-date {
        color: var(--gray);
        font-size: 0.9rem;
    }
    
    .comment-content {
        line-height: 1.6;
    }
</style>