<?php
require_once __DIR__ . "/includes/header.php";

$errors = [];
$fullname = $age = $email = $gender = $mclass = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $mclass = $_POST['mclass'] ?? '';

    // 1. Kiểm tra họ và tên
    if (empty($fullname)) {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($fullname) < 5) {
        $errors[] = "Họ và tên phải có ít nhất 5 ký tự.";
    }

    // 2. Kiểm tra tuổi (Số nguyên từ 18 đến 60)
    if ($age === '') {
        $errors[] = "Tuổi không được để trống.";
    } elseif (!filter_var($age, FILTER_VALIDATE_INT) || (int)$age < 18 || (int)$age > 60) {
        $errors[] = "Tuổi phải là số nguyên từ 18 đến 60.";
    }

    // 3. Kiểm tra Email
    if (empty($email)) {
        $errors[] = "Email không được để trống.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không đúng định dạng.";
    }

    // 4. Kiểm tra giới tính hợp lệ
    $validGenders = ["1", "2", "3"];
    if (!in_array($gender, $validGenders, true)) {
        $errors[] = "Vui lòng chọn giới tính hợp lệ.";
    }

    // 5. Kiểm tra lớp hợp lệ
    $validClasses = ["WD18301", "WD18302", "WD18303"];
    if (!in_array($mclass, $validClasses, true)) {
        $errors[] = "Vui lòng chọn lớp hợp lệ.";
    }
}
?>

<main class="container my-5">
    <section class="mb-5 shadow p-4 mx-auto rounded" style="max-width: 550px;">
        <h2 class="mb-4 text-center">Thông tin sinh viên (POST & Validation)</h2>
        <form action="form-post.php" method="post">
            <div class="mb-3">
                <label for="fullname" class="form-label">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname" value="<?= htmlspecialchars($fullname) ?>" required>
            </div>
            <div class="mb-3">
                <label for="age" class="form-label">Tuổi</label>
                <input type="number" class="form-control" id="age" name="age" value="<?= htmlspecialchars($age) ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Giới tính</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="male" value="1" <?= ($gender == '1') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="male">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="female" value="2" <?= ($gender == '2') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="female">Nữ</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="other" value="3" <?= ($gender == '3') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="other">Khác</label>
                </div>
            </div>
            <div class="mb-3">
                <label for="mclass" class="form-label">Lớp</label>
                <select class="form-select" id="mclass" name="mclass" required>
                    <option value="">-- Chọn lớp --</option>
                    <option value="WD18301" <?= ($mclass == 'WD18301') ? 'selected' : '' ?>>WD18301</option>
                    <option value="WD18302" <?= ($mclass == 'WD18302') ? 'selected' : '' ?>>WD18302</option>
                    <option value="WD18303" <?= ($mclass == 'WD18303') ? 'selected' : '' ?>>WD18303</option>
                </select>
            </div>
            <div class="d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-primary px-4">Gửi</button>
                <button type="reset" class="btn btn-secondary px-4">Làm lại</button>
            </div>
        </form>

        <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
            <div class="mt-4">
                <?php if (count($errors) > 0): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php else: ?>
                    <?php $genderText = ($gender == "1") ? "Nam" : (($gender == "2") ? "Nữ" : "Khác"); ?>
                    <div class="card">
                        <div class="card-header bg-success text-white">Thông tin hợp lệ đã nhập</div>
                        <div class="card-body">
                            <table class="table table-bordered mb-0">
                                <tr><th>Họ và tên</th><td><?= htmlspecialchars($fullname) ?></td></tr>
                                <tr><th>Tuổi</th><td><?= htmlspecialchars($age) ?></td></tr>
                                <tr><th>Email</th><td><?= htmlspecialchars($email) ?></td></tr>
                                <tr><th>Giới tính</th><td><?= htmlspecialchars($genderText) ?></td></tr>
                                <tr><th>Lớp</th><td><?= htmlspecialchars($mclass) ?></td></tr>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
