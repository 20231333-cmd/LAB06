<h2>Phiếu mượn sách</h2>

<form method="post" action="borrow_process.php">
SĐT thành viên: <input name="phone" required><br><br>
Mã sách: <input name="book_id" required><br><br>
Ngày mượn: <input type="date" name="borrow_date" required><br><br>
Số ngày mượn (1–30): <input type="number" name="days" min="1" max="30" required><br><br>

<button>Mượn sách</button>
</form>
