<?php
require_once __DIR__ . "/dao/StudentDAO.php";
$studentDAO = new StudentDAO();

if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_GET["id"];
$student = $studentDAO->getById($id);
require_once __DIR__ . "/includes/header.php";
?>
<main class="container my-4">
    <section class="card shadow-sm p-4 bg-white rounded">
        <?php if ($student == null) { ?>
            <div class="alert alert-warning">Không tìm thấy thông tin sinh viên!</div>
        <?php } else { 
            $avatarUrl = ($student->gender == 'Nữ') 
                ? 'https://flaticon.com' 
                : 'https://flaticon.com';
        ?>
            <h3 class="mb-4">Chi tiết sinh viên</h3>
            <div class="row align-items-center mb-3">
                <div class="col-md-3 text-center mb-3">
                    <img src="<?= $avatarUrl ?>" alt="Ảnh sinh viên" class="detail-avatar-frame">
                    <p class="mt-2 text-muted fw-bold"><?= htmlspecialchars($student->studentCode) ?></p>
                </div>
                <div class="col-md-9">
                    <table class="table table-bordered">
                        <tr>
                            <th width="200">Mã sinh viên</th>
                            <td><?= htmlspecialchars($student->studentCode) ?></td>
                        </tr>
                        <tr>
                            <th>Họ và tên</th>
                            <td><?= htmlspecialchars($student->fullName) ?></td>
                        </tr>
                        <tr>
                            <th>Số điện thoại</th>
                            <td><?= htmlspecialchars($student->phone ?? "") ?></td>
                        </tr>
                        <tr>
                            <th>Giới tính</th>
                            <td><?= htmlspecialchars($student->gender) ?></td>
                        </tr>
                        <tr>
                            <th>Ngày tạo</th>
                            <td><?= htmlspecialchars($student->createdAt ?? "") ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        <?php } ?>
        <div>
            <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
        </div>
    </section>
</main>
<?php require_once __DIR__ . "/includes/footer.php"; ?>
