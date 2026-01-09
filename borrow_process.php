<?php
$phone = trim($_POST['phone']);
$bookId = trim($_POST['book_id']);
$date = $_POST['borrow_date'];
$days = (int)$_POST['days'];

/* Load members */
$members = array_map('str_getcsv', file("../data/members.csv"));
$phones = array_column($members, 2); // cột SĐT

if (!in_array($phone, $phones)) {
    die("❌ Số điện thoại không tồn tại trong hệ thống");
}

/* Load books */
$books = json_decode(file_get_contents("../data/books.json"), true);

$bookIndex = -1;
foreach ($books as $i => $b) {
    if ($b['id'] == $bookId) {
        $bookIndex = $i;
        break;
    }
}
if ($bookIndex == -1) die("❌ Mã sách không tồn tại");
if ($books[$bookIndex]['qty'] <= 0) die("❌ Sách đã hết");

/* Load borrows */
$borrows = json_decode(file_get_contents("../data/borrows.json"), true);
$id = "BR" . time();

$due = date("Y-m-d", strtotime("$date +$days days"));

$borrows[] = [
    "id" => $id,
    "phone" => $phone,
    "book" => $bookId,
    "borrow_date" => $date,
    "due_date" => $due,
    "status" => "Đang mượn"
];

/* Update book qty */
$books[$bookIndex]['qty']--;

/* Save */
file_put_contents("../data/borrows.json", json_encode($borrows, JSON_PRETTY_PRINT));
file_put_contents("../data/books.json", json_encode($books, JSON_PRETTY_PRINT));

echo "<h3>✅ Mượn sách thành công</h3>";
echo "Mã phiếu: $id<br>";
echo "Hạn trả: $due";
?>

