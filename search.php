<?php
$books = json_decode(file_get_contents("../data/books.json"), true);

$kw = trim($_GET['kw'] ?? '');
$cat = $_GET['category'] ?? 'all';

$result = [];
foreach ($books as $b) {
    if ($kw && stripos($b['title'], $kw) === false) continue;
    if ($cat != 'all' && $b['category'] != $cat) continue;
    $result[] = $b;
}
?>

<form method="get">
Từ khóa:
<input name="kw" value="<?= htmlspecialchars($kw) ?>">

Thể loại:
<select name="category">
    <option value="all">All</option>
    <option value="IT">IT</option>
    <option value="Business">Business</option>
</select>

<button>Search</button>
</form>

<table border="1">
<tr><th>Tên</th><th>Thể loại</th><th>Năm</th><th>Số lượng</th></tr>
<?php if(count($result)==0) echo "<tr><td colspan=4>Không có kết quả</td></tr>"; ?>
<?php foreach ($result as $b): ?>
<tr>
<td><?= htmlspecialchars($b['title']) ?></td>
<td><?= $b['category'] ?></td>
<td><?= $b['year'] ?></td>
<td><?= $b['qty'] ?></td>
</tr>
<?php endforeach ?>
</table>
