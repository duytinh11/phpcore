<?php
require_once '../backend/db.php'; // file kết nối database

$database = new Database();
$db = $database->connect();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lấy dữ liệu từ form
    $student_code = trim($_POST['student_code']);
    $full_name = trim($_POST['full_name']);
    $birth_date = $_POST['birth_date'];
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // Kiểm tra dữ liệu cơ bản
    if (!$student_code || !$full_name || !$birth_date) {
        $error = '⚠️ Vui lòng điền đầy đủ thông tin bắt buộc.';
    } else {
        $query = "INSERT INTO students 
                  (student_code, full_name, birth_date, email, phone, address) 
                  VALUES 
                  (:student_code, :full_name, :birth_date, :email, :phone, :address)";
        try {
            $stmt = $db->prepare($query);
            $stmt->execute([
                ':student_code' => $student_code,
                ':full_name'    => $full_name,
                ':birth_date'   => $birth_date,
                ':email'        => $email,
                ':phone'        => $phone,
                ':address'      => $address
            ]);

            // Chuyển hướng về danh sách sinh viên
            header('Location: index.php');
            exit;

        } catch(PDOException $e) {
            $error = "Lỗi khi thêm sinh viên: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sinh viên mới</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Thêm sinh viên mới</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="create.php">
        <div class="mb-3">
            <label class="form-label">Mã sinh viên <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="student_code" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="full_name" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ngày sinh <span class="text-danger">*</span></label>
            <input type="date" class="form-control" name="birth_date" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email">
        </div>

        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="tel" class="form-control" name="phone">
        </div>

        <div class="mb-3">
            <label class="form-label">Địa chỉ</label>
            <textarea class="form-control" name="address" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Thêm sinh viên</button>
        <a href="index.php" class="btn btn-secondary">Hủy</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
