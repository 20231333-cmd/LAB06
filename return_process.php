<?php
$id = trim($_POST['borrow_id']);

$borrows = json_decode(file_get_contents("../data/borrows.json"), true);
$books = json_decode(file_get_contents("../data/books.json"), true);

$found = -1;
foreach ($borrows as $i => $b) {
    if ($b['id'] == $id && $b['status'] == "Đang mượn") {
        $found = $i;
        break;
    }
}
if ($found == -1) die("❌ Phiếu không tồn tại hoặc đã trả");

/* Update status */
$borrows[$found]['status'] = "Đã trả";

/* Increase book qty */
$bookId = $borrows[$found]['book'];
foreach ($books as $i => $b) {
    if ($b['id'] == $bookId) {
        $books[$i]['qty']++;
    }
}

/* Save */
file_put_contents("../data/borrows.json", json_encode($borrows, JSON_PRETTY_PRINT));
file_put_contents("../data/books.json", json_encode($books, JSON_PRETTY_PRINT));

echo "<h3>✅ Trả sách thành công</h3>";
echo "Mã phiếu: " . $borrows[$found]['id'] . "<br>";
echo "SĐT: " . $borrows[$found]['phone'] . "<br>";
echo "Mã sách: " . $borrows[$found]['book'];
?>
