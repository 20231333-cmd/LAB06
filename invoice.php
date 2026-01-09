<?php
session_start();

$errors = [];
$data = $_SESSION['old'] ?? [];
unset($_SESSION['old']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $customer = trim($_POST['customer']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $payment  = $_POST['payment'] ?? '';

    if ($customer == '') $errors[] = "Họ tên không được rỗng";
    if ($phone == '') $errors[] = "Số điện thoại không được rỗng";

    $items = [];
    $subtotal = 0;

    for ($i = 0; $i < 3; $i++) {
        $name  = trim($_POST['item'][$i]);
        $qty   = (int)$_POST['qty'][$i];
        $price = (float)$_POST['price'][$i];

        if ($name != '' || $qty > 0 || $price > 0) {
            if ($name == '' || $qty <= 0 || $price <= 0) {
                $errors[] = "Dòng hàng " . ($i + 1) . " không hợp lệ";
            } else {
                $total = $qty * $price;
                $items[] = [
                    "name" => $name,
                    "qty" => $qty,
                    "price" => $price,
                    "total" => $total
                ];
                $subtotal += $total;
            }
        }
    }

    if (count($items) == 0) {
        $errors[] = "Phải có ít nhất 1 dòng hàng hợp lệ";
    }

    $discountPercent = (int)$_POST['discount'];
    $vatPercent = (int)$_POST['vat'];

    if ($discountPercent < 0 || $discountPercent > 30) $errors[] = "Giảm giá phải từ 0–30%";
    if ($vatPercent < 0 || $vatPercent > 15) $errors[] = "VAT phải từ 0–15%";

    if ($payment == '') $errors[] = "Chọn phương thức thanh toán";

    if ($errors) {
        $_SESSION['old'] = $_POST;
        $_SESSION['errors'] = $errors;
        header("Location: invoice.php");
        exit;
    }

    $discount = $subtotal * $discountPercent / 100;
    $vat = ($subtotal - $discount) * $vatPercent / 100;
    $totalPay = $subtotal - $discount + $vat;

    $invoice = [
        "customer" => $customer,
        "email" => $email,
        "phone" => $phone,
        "payment" => $payment,
        "items" => $items,
        "subtotal" => $subtotal,
        "discount" => $discount,
        "vat" => $vat,
        "total" => $totalPay,
        "created_at" => date("Y-m-d H:i:s")
    ];

$invoiceDir = __DIR__ . "/../data/invoices";

if (!is_dir($invoiceDir)) {
    mkdir($invoiceDir, 0777, true);
}

$file = $invoiceDir . "/invoice_" . time() . ".json";

file_put_contents(
    $file,
    json_encode($invoice, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Hóa đơn bán hàng</title>
<style>
body { font-family: Arial; }
table { border-collapse: collapse; width: 100%; margin-top:10px;}
td,th { border:1px solid #ccc; padding:8px; }
.error { color:red; }
</style>
</head>
<body>

<h2>Hóa đơn bán hàng</h2>

<?php
if (!empty($_SESSION['errors'])) {
    echo "<div class='error'><ul>";
    foreach ($_SESSION['errors'] as $e) echo "<li>$e</li>";
    echo "</ul></div>";
    unset($_SESSION['errors']);
}
?>

<form method="post">
Họ tên: <input name="customer" value="<?= htmlspecialchars($data['customer'] ?? '') ?>"><br><br>
Email: <input name="email" value="<?= htmlspecialchars($data['email'] ?? '') ?>"><br><br>
SĐT: <input name="phone" value="<?= htmlspecialchars($data['phone'] ?? '') ?>"><br><br>

<table>
<tr><th>Tên hàng</th><th>Số lượng</th><th>Đơn giá</th></tr>
<?php for($i=0;$i<3;$i++): ?>
<tr>
<td><input name="item[]" value="<?= htmlspecialchars($data['item'][$i] ?? '') ?>"></td>
<td><input type="number" name="qty[]" value="<?= htmlspecialchars($data['qty'][$i] ?? '') ?>"></td>
<td><input type="number" name="price[]" value="<?= htmlspecialchars($data['price'][$i] ?? '') ?>"></td>
</tr>
<?php endfor; ?>
</table>

<br>
Giảm giá (%): <input type="number" name="discount" value="<?= $data['discount'] ?? 0 ?>"><br><br>
VAT (%): <input type="number" name="vat" value="<?= $data['vat'] ?? 0 ?>"><br><br>

Phương thức:
<input type="radio" name="payment" value="Tien mat" <?= (($data['payment'] ?? '')=='Tien mat')?'checked':'' ?>> Tiền mặt
<input type="radio" name="payment" value="Chuyen khoan" <?= (($data['payment'] ?? '')=='Chuyen khoan')?'checked':'' ?>> Chuyển khoản

<br><br>
<button>Tạo hóa đơn</button>
</form>

<?php if (isset($totalPay)): ?>
<h3>HÓA ĐƠN</h3>
<table>
<tr><th>Mặt hàng</th><th>SL</th><th>Đơn giá</th><th>Thành tiền</th></tr>
<?php foreach ($items as $it): ?>
<tr>
<td><?= htmlspecialchars($it['name']) ?></td>
<td><?= $it['qty'] ?></td>
<td><?= number_format($it['price']) ?></td>
<td><?= number_format($it['total']) ?></td>
</tr>
<?php endforeach ?>
</table>

<p>Tạm tính: <?= number_format($subtotal) ?> VND</p>
<p>Giảm giá: <?= number_format($discount) ?> VND</p>
<p>VAT: <?= number_format($vat) ?> VND</p>
<h3>Tổng thanh toán: <?= number_format($totalPay) ?> VND</h3>
<?php endif; ?>

</body>
</html>