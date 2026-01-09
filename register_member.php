<?php
$errors = [];
$data = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'dob' => '',
    'gender' => 'Nam',
    'address' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($data as $k => $v) {
        $data[$k] = trim($_POST[$k] ?? '');
    }

    if ($data['name'] === '') $errors[] = "Họ tên không được để trống";
    if ($data['email'] === '') $errors[] = "Email không được để trống";
    if ($data['phone'] === '') $errors[] = "SĐT không được để trống";
    if ($data['dob'] === '') $errors[] = "Ngày sinh không được để trống";

    if ($data['email'] && !filter_var($data['email'], FILTER_VALIDATE_EMAIL))
        $errors[] = "Email không hợp lệ";

    if ($data['phone'] && (!ctype_digit($data['phone']) || strlen($data['phone']) < 9 || strlen($data['phone']) > 11))
        $errors[] = "Số điện thoại phải 9–11 chữ số";

    if (!$errors) {
        header("Location: member_result.php?" . http_build_query($data));
        exit;
    }
}

function e($v) {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Đăng ký thẻ</title></head>
<body>
<h2>Đăng ký thẻ thư viện</h2>

<?php if ($errors): ?>
<ul style="color:red;">
<?php foreach ($errors as $e) echo "<li>$e</li>"; ?>
</ul>
<?php endif; ?>

<form method="post">
Họ tên: <input name="name" value="<?=e($data['name'])?>"><br>
Email: <input name="email" value="<?=e($data['email'])?>"><br>
SĐT: <input name="phone" value="<?=e($data['phone'])?>"><br>
Ngày sinh: <input type="date" name="dob" value="<?=e($data['dob'])?>"><br>

Giới tính:
<?php foreach(['Nam','Nữ','Khác'] as $g): ?>
<input type="radio" name="gender" value="<?=$g?>" <?=$data['gender']==$g?'checked':''?>><?=$g?>
<?php endforeach; ?><br>

Địa chỉ:<br>
<textarea name="address"><?=e($data['address'])?></textarea><br>

<button type="submit">Submit</button>
<button type="reset">Reset</button>
</form>
</body>
</html>
