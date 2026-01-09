<?php
if ($_SERVER['REQUEST_METHOD'] !== 'GET' || !isset($_GET['name'])) {
    echo "Không truy cập trực tiếp. <a href='register_member.php'>Quay lại</a>";
    exit;
}

function e($v){ return htmlspecialchars($v,ENT_QUOTES,'UTF-8'); }

$line = implode(",", [
    $_GET['name'], $_GET['email'], $_GET['phone'],
    $_GET['dob'], $_GET['gender'], $_GET['address']
]) . "\n";

file_put_contents("../data/members.csv", $line, FILE_APPEND);
?>
<h2>Đăng ký thành công</h2>
<ul>
<li>Họ tên: <?=e($_GET['name'])?></li>
<li>Email: <?=e($_GET['email'])?></li>
<li>SĐT: <?=e($_GET['phone'])?></li>
<li>Ngày sinh: <?=e($_GET['dob'])?></li>
<li>Giới tính: <?=e($_GET['gender'])?></li>
<li>Địa chỉ: <?=e($_GET['address'])?></li>
</ul>
<a href="register_member.php">Đăng ký tiếp</a>
