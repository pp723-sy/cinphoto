<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$movie_id = intval($_POST['movie_id']);
$content = trim($_POST['content']);

if (empty($content)) {
    $_SESSION['error'] = "评论内容不能为空";
    header("Location: movie.php?id=$movie_id");
    exit();
}

$conn = getDBConnection();
$stmt = $conn->prepare("INSERT INTO comments (movie_id, user_id, content) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $movie_id, $_SESSION['user_id'], $content);

if ($stmt->execute()) {
    $_SESSION['success'] = "评论发表成功";
} else {
    $_SESSION['error'] = "评论发表失败，请稍后再试";
}

$stmt->close();
$conn->close();

header("Location: movie.php?id=$movie_id");
exit();
?>