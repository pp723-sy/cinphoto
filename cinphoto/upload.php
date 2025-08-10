<?php
require_once 'config.php';

// 检查用户是否登录
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $images = $_FILES['images'] ?? [];
    
    // 验证输入
    if (empty($title)) {
        $errors[] = "电影名称不能为空";
    }
    
    if (empty($images['name'][0])) {
        $errors[] = "请至少上传一张图片";
    } elseif (count($images['name']) > 20) {
        $errors[] = "最多只能上传20张图片";
    }
    
    // 如果没有错误，处理上传
    if (empty($errors)) {
        $conn = getDBConnection();
        
        // 插入电影信息
        $stmt = $conn->prepare("INSERT INTO movies (title, description, user_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $title, $description, $_SESSION['user_id']);
        
        if ($stmt->execute()) {
            $movie_id = $stmt->insert_id;
            $upload_dir = 'uploads/' . $_SESSION['user_id'] . '/';
            
            // 创建用户上传目录
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // 处理上传的图片
            for ($i = 0; $i < count($images['name']); $i++) {
                if ($images['error'][$i] === UPLOAD_ERR_OK) {
                    $file_name = basename($images['name'][$i]);
                    $file_ext = pathinfo($file_name, PATHINFO_EXTENSION);
                    $new_file_name = uniqid() . '.' . $file_ext;
                    $file_path = $upload_dir . $new_file_name;
                    
                    if (move_uploaded_file($images['tmp_name'][$i], $file_path)) {
                        // 第一张图片设为封面
                        $is_cover = ($i === 0) ? 1 : 0;
                        
                        $stmt = $conn->prepare("INSERT INTO images (movie_id, image_path, is_cover) VALUES (?, ?, ?)");
                        $stmt->bind_param("isi", $movie_id, $file_path, $is_cover);
                        $stmt->execute();
                    }
                }
            }
            
            $success = true;
        } else {
            $errors[] = "添加电影失败，请稍后再试";
        }
    }
}

include 'header.php';
?>

<div class="container main-content">
    <h2 class="section-title">上传电影图片</h2>
    
    <?php if ($success): ?>
        <div class="alert alert-success">
            电影图片上传成功！<a href="movie.php?id=<?php echo $movie_id; ?>">查看电影</a>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
                <p><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <div class="upload-form">
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">电影名称</label>
                <input type="text" id="title" name="title" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="description">影片介绍</label>
                <textarea id="description" name="description" class="form-control" rows="5"></textarea>
            </div>
            
            <div class="form-group">
                <label for="images">上传图片（最多20张）</label>
                <input type="file" id="images" name="images[]" class="form-control" multiple accept="image/*" required>
                
                <div class="image-preview mt-3"></div>
            </div>
            
            <button type="submit" class="btn btn-primary">上传电影</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>