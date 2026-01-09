<?php
$errors = [];

$book = [
    'code' => '',
    'title' => '',
    'author' => '',
    'year' => '',
    'category' => 'Giáo trình',
    'qty' => ''
];

$file = "../data/books.json";

/* Nếu file chưa tồn tại → tạo */
if (!file_exists($file)) {
    file_put_contents($file, "[]");
}

/* Đọc JSON an toàn */
$books = json_decode(file_get_contents($file), true);
if (!is_array($books)) {
    $books = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($book as $k => $v) {
        $book[$k] = trim($_POST[$k] ?? '');
    }

    /* Validate */
    if ($book['code'] === '') $errors[] = "Mã sách không được trống";
    if ($book['title'] === '') $errors[] = "Tên sách không được trống";
    if ($book['author'] === '') $errors[] = "Tác giả không được trống";

    $yearNow = date('Y');
    if (!is_numeric($book['year']) || $book['year'] < 1900 || $book['year'] > $yearNow)
        $errors[] = "Năm xuất bản phải từ 1900 đến $yearNow";

    if (!is_numeric($book['qty']) || $book['qty'] < 0)
        $errors[] = "Số lượng phải >= 0";

    /* Check trùng mã */
    foreach ($books as $b) {
        if ($b['code'] === $book['code']) {
            $errors[] = "Mã sách đã tồn tại!";
            break;
        }
    }

    /* Lưu */
    if (!$errors) {
        $books[] = $book;
        file_put_contents($file, json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        header("Location: list_books.php");
        exit;
    }
}

/* escape */
function e($v) {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Thêm sách</title>
</head>
<body>

<h2>Thêm sách</h2>

<?php
if ($errors) {
    echo "<ul style='color:red'>";
    foreach ($errors as $e) echo "<li>$e</li>";
    echo "</ul>";
}
?>

<form method="post">
Mã sách: <input name="code" value="<?=e($book['code'])?>"><br>
Tên sách: <input name="title" value="<?=e($book['title'])?>"><br>
Tác giả: <input name="author" value="<?=e($book['author'])?>"><br>
Năm XB: <input type="number" name="year" value="<?=e($book['year'])?>"><br>

Thể loại:
<select name="category">
<?php
$cats = ['Giáo trình','Kỹ năng','Văn học','Khoa học','Khác'];
foreach ($cats as $c) {
    $sel = ($book['category']==$c) ? "selected" : "";
    echo "<option $sel>$c</option>";
}
?>
</select><br>

Số lượng: <input type="number" name="qty" value="<?=e($book['qty'])?>"><br>

<button type="submit">Thêm sách</button>
</form>

<br>
<a href="list_books.php">Xem danh sách sách</a>

</body>
</html>

