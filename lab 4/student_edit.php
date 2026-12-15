<?php
require_once __DIR__ . "/dao/StudentDAO.php";
$studentDAO = new StudentDAO();
$message = "";

if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_GET["id"];
$student = $studentDAO->getById($id);

if ($student == null) {
    header("Location: student_index.php");
    exit;
}

// Dữ liệu hiển thị lên form
$studentCode = $student->studentCode;
$fullName = $student->fullName;
$phone = $student->phone;
$gender = $student->gender;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentCode = trim($_POST["studentCode"] ?? "");
    $fullName = trim($_POST["fullName"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = $_POST["gender"] ?? "Nam";

    if (empty($studentCode) || empty($fullName)) {
        $message = "Mã sinh viên và Họ tên không được để trống!";
    } else {
        $updatedStudent = new Student($studentCode, $fullName, $phone, $gender);
        $updatedStudent->id = $id;
        try {
            if ($studentDAO->update($updatedStudent)) {
                header("Location: student_index.php");
                exit;
            } else {
                $message = "Cập nhật thông tin thất bại!";
            }
        } catch (Exception $e) {
            $message = "Lỗi: Mã sinh viên bị trùng với sinh viên khác!";
        }
    }
}
require_once __DIR__ . "/includes/header.php";
?>
<div class="container my-5">
    <h2>Cập nhật sinh viên</h2>
    <?php if (!empty($message)) { ?>
        <div class="alert alert-danger">
            <?= $message ?>
        </div>
    <?php } ?>
    <form method="post" class="bg-white p-4 border rounded">
        <div class="mb-3">
            <label class="form-label">Mã sinh viên</label>
            <input type="text" name="studentCode" class="form-control" value="<?= htmlspecialchars($studentCode) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Họ và tên</label>
            <input type="text" name="fullName" class="form-control" value="<?= htmlspecialchars($fullName) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($phone ?? "") ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Giới tính</label>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" value="Nam" <?= ($gender == "Nam") ? "checked" : "" ?>>
                <label class="form-check-label">Nam</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" value="Nữ" <?= ($gender == "Nữ") ? "checked" : "" ?>>
                <label class="form-check-label">Nữ</label>
            </div>
        </div>
        <button class="btn btn-warning">Cập nhật</button>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
<?php
require_once __DIR__ . "/includes/footer.php";
?>
