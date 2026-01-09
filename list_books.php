<?php
$file = "../data/books.json";

if (!file_exists($file)) {
    file_put_contents($file, "[]");
}

$books = json_decode(file_get_contents($file), true);
if (!is_array($books)) $books = [];

function e($v){
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Danh sách sách</title></head>
<body>

<h2>Danh sách sách</h2>

<table border="1" cellpadding="5">
<tr>
<th>Mã</th><th>Tên</th><th>Tác giả</th><th>Năm</th><th>Thể loại</th><th>Số lượng</th>
</tr>

<?php foreach ($books as $b): ?>
<tr>
<td><?=e($b['code'])?></td>
<td><?=e($b['title'])?></td>
<td><?=e($b['author'])?></td>
<td><?=e($b['year'])?></td>
<td><?=e($b['category'])?></td>
<td><?=e($b['qty'])?></td>
</tr>
<?php endforeach; ?>

</table>

<br>
<a href="add_book.php">➕ Thêm sách</a>

</body>
</html>

