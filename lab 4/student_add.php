<?php
// Code cũ Lab 04 (MySQLi) - Comment lại
// require_once __DIR__ . "/dao/StudentDAO.php";
// $studentDAO = new StudentDAO();

// Code mới Lab 05 (PDO)
require_once __DIR__ . "/dao/StudentDAOPDO.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentCode = trim($_POST["studentCode"] ?? "");
    $fullName = trim($_POST["fullName"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = $_POST["gender"] ?? "Nam";

    if (empty($studentCode) || empty($fullName)) {
        $message = "Vui lòng nhập đầy đủ Mã sinh viên và Họ tên!";
    } else {
        try {
            $studentDAO = new StudentDAOPDO();
            $student = new Student($studentCode, $fullName, $phone, $gender);
            if ($studentDAO->insert($student)) {
                header("Location: student_index.php");
                exit;
            }
        } catch (PDOException $e) {
            $message = "Lỗi: Mã sinh viên đã tồn tại hoặc lỗi kết nối!";
        }
    }
}
require_once __DIR__ . "/includes/header.php";
?>
<main class="container" style="margin-bottom: 40px;">
    <section class="card">
        <h3 class="mb-3">Thêm sinh viên</h3>
        <?php if (!empty($message)) { ?>
            <div class="alert alert-danger"><?= $message ?></div>
        <?php } ?>
        <form method="post">
            <div class="mb-3">
                <label>Mã sinh viên</label>
                <input type="text" name="studentCode" class="form-control" value="<?= htmlspecialchars($_POST["studentCode"] ?? "") ?>" required>
            </div>
            <div class="mb-3">
                <label>Họ và tên</label>
                <input type="text" name="fullName" class="form-control" value="<?= htmlspecialchars($_POST["fullName"] ?? "") ?>" required>
            </div>
            <div class="mb-3">
                <label>Số điện thoại</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($_POST["phone"] ?? "") ?>">
            </div>
            <div class="mb-3">
                <label>Giới tính</label><br>
                <label style="margin-right: 15px;">
                    <input type="radio" name="gender" value="Nam" <?= (($_POST["gender"] ?? "Nam") == "Nam") ? "checked" : "" ?>> Nam
                </label>
                <label>
                    <input type="radio" name="gender" value="Nữ" <?= (($_POST["gender"] ?? "") == "Nữ") ? "checked" : "" ?>> Nữ
                </label>
            </div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </section>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
