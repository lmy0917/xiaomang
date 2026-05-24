<?php
// 1. 开启错误提示（排查问题用，上线后可注释）
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. 安全接收表单数据（防止未定义报错）
$name    = isset($_POST['name']) ? trim($_POST['name']) : '';
$phone   = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$email   = isset($_POST['email']) ? trim($_POST['email']) : '';
$content = isset($_POST['content']) ? trim($_POST['content']) : '';

// 3. 严格校验必填项
if (empty($name) || empty($phone) || empty($email) || empty($content)) {
    echo "<h3 style='color:red; text-align:center; margin-top:50px;'>❌ 请填写完整所有信息！</h3>";
    echo "<p style='text-align:center;'><a href=' ' style='color:#f9a600;'>返回留言板</a ></p >";
    exit;
}

// 4. 组装留言内容（带时间戳）
$time = date("Y-m-d H:i:s");
$msg = "===== 芒小果留言 =====\n";
$msg .= "时间：{$time}\n";
$msg .= "姓名：{$name}\n";
$msg .= "电话：{$phone}\n";
$msg .= "邮箱：{$email}\n";
$msg .= "内容：{$content}\n\n";

// 5. 安全写入文件（加锁防止并发冲突）
$file = __DIR__ . '/messages.txt'; // 绝对路径，确保文件位置正确
file_put_contents($file, $msg, FILE_APPEND | LOCK_EX);

// 6. 友好的成功提示
echo "<h3 style='color:green; text-align:center; margin-top:50px;'>✅ 留言提交成功！</h3>";
echo "<p style='text-align:center;'>我们会在1-2个工作日内与您联系~</p >";
echo "<p style='text-align:center;'><a href='message.html' style='color:#f9a600;'>返回留言板</a ></p >";
?>