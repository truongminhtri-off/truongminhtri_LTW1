<?php
// Code cũ Lab 04 (MySQLi) - Comment lại
// require_once __DIR__ . "/dao/StudentDAO.php";
// $studentDAO = new StudentDAO();

// Code mới Lab 05 (PDO)
require_once __DIR__ . "/dao/StudentDAOPDO.php";
$message = "";

if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_GET["id"];
try {
    $studentDAO = new StudentDAOPDO();
    $student = $studentDAO->getById($id);
} catch (PDOException $e) {
    die("Lỗi: " . $e->getMessage());
}

if ($student == null) {
    header("Location: student_index.php");
    exit;
}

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
        try {
            $updatedStudent = new Student($studentCode, $fullName, $phone, $gender);
            $updatedStudent->id = $id;
            if ($studentDAO->update($updatedStudent)) {
                header("Location: student_index.php");
                exit;
            }
        } catch (PDOException $e) {
            $message = "Lỗi: Mã sinh viên bị trùng hoặc lỗi cập nhật!";
        }
    }
}
require_once __DIR__ . "/includes/header.php";
?>
<main class="container" style="margin-bottom: 40px;">
    <section class="card">
        <h3 class="mb-3">Cập nhật sinh viên</h3>
        <?php if (!empty($message)) { ?>
            <div class="alert alert-danger"><?= $message ?></div>
        <?php } ?>
        <form method="post">
            <div class="mb-3">
                <label>Mã sinh viên</label>
                <input type="text" name="studentCode" class="form-control" value="<?= htmlspecialchars($studentCode) ?>" required>
            </div>
            <div class="mb-3">
                <label>Họ và tên</label>
                <input type="text" name="fullName" class="form-control" value="<?= htmlspecialchars($fullName) ?>" required>
            </div>
            <div class="mb-3">
                <label>Số điện thoại</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($phone ?? "") ?>">
            </div>
            <div class="mb-3">
                <label>Giới tính</label><br>
                <label style="margin-right: 15px;">
                    <input type="radio" name="gender" value="Nam" <?= ($gender == "Nam") ? "checked" : "" ?>> Nam
                </label>
                <label>
                    <input type="radio" name="gender" value="Nữ" <?= ($gender == "Nữ") ? "checked" : "" ?>> Nữ
                </label>
            </div>
            <button type="submit" class="btn btn-warning">Cập nhật</button>
            <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    </section>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
