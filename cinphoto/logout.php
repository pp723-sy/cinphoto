<?php
require_once 'config.php';

// 清除所有会话变量
$_SESSION = array();

// 销毁会话
session_destroy();

// 重定向到首页
header("Location: index.html");
exit();
?>