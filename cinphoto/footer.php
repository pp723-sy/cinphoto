    </div> <!-- 关闭main-content -->

    <!-- 页脚 -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>关于 CinPhoto</h3>
                    <p>CinPhoto 是一个专注于电影图片分享的社区平台，让影迷们可以分享、发现和收藏高质量的电影图片。</p>
                </div>
                
                <div class="footer-column">
                    <h3>快速链接</h3>
                    <ul>
                        <li><a href="index.php">首页</a></li>
                        <li><a href="community.php">社区</a></li>
                        <li><a href="upload.php">上传图片</a></li>
                        <li><a href="profile.php">个人中心</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>帮助中心</h3>
                    <ul>
                        <li><a href="#">使用指南</a></li>
                        <li><a href="#">常见问题</a></li>
                        <li><a href="#">版权政策</a></li>
                        <li><a href="#">服务条款</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>联系我们</h3>
                    <ul>
                        <li><i class="fas fa-envelope"></i> contact@cinphoto.com</li>
                        <li><i class="fas fa-phone"></i> +86 123 4567 8910</li>
                        <li><i class="fas fa-map-marker-alt"></i> 北京市</li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2025 CinPhoto 电影图片相册分享平台. 保留所有权利.</p>
                
            </div>
        </div>
    </footer>

    <script>
        // 简单的图片上传预览功能
        document.addEventListener('DOMContentLoaded', function() {
            // 上传表单中的图片预览
            const imageUpload = document.querySelector('#imageUpload');
            const previewContainer = document.querySelector('.image-preview');
            
            if (imageUpload) {
                imageUpload.addEventListener('change', function(e) {
                    if (previewContainer) {
                        previewContainer.innerHTML = '';
                        
                        for (let i = 0; i < e.target.files.length; i++) {
                            if (i >= 20) break; // 最多20张
                            
                            const file = e.target.files[i];
                            const reader = new FileReader();
                            
                            reader.onload = function(event) {
                                const previewItem = document.createElement('div');
                                previewItem.className = 'preview-item';
                                
                                const img = document.createElement('img');
                                img.src = event.target.result;
                                
                                const removeBtn = document.createElement('button');
                                removeBtn.className = 'remove';
                                removeBtn.innerHTML = '&times;';
                                removeBtn.onclick = function() {
                                    previewItem.remove();
                                };
                                
                                previewItem.appendChild(img);
                                previewItem.appendChild(removeBtn);
                                previewContainer.appendChild(previewItem);
                            };
                            
                            reader.readAsDataURL(file);
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>