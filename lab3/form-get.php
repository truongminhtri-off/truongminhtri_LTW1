<?php require_once __DIR__ . "/includes/header.php"; ?>

<main class="container my-5">
    <section class="mb-5 shadow p-4 mx-auto rounded" style="max-width: 550px;">
        <h2 class="mb-4 text-center">Thông tin sinh viên (GET)</h2>
        <form action="form-get.php" method="get">
            <div class="mb-3">
                <label for="fullname" class="form-label">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname" required>
            </div>
            <div class="mb-3">
                <label for="age" class="form-label">Tuổi</label>
                <input type="number" class="form-control" id="age" name="age" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Giới tính</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="male" value="1" checked>
                    <label class="form-check-label" for="male">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="female" value="2">
                    <label class="form-check-label" for="female">Nữ</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="other" value="3">
                    <label class="form-check-label" for="other">Khác</label>
                </div>
            </div>
            <div class="mb-3">
                <label for="mclass" class="form-label">Lớp</label>
                <select class="form-select" id="mclass" name="mclass" required>
                    <option value="">-- Chọn lớp --</option>
                    <option value="WD18301">WD18301</option>
                    <option value="WD18302">WD18302</option>
                    <option value="WD18303">WD18303</option>
                </select>
            </div>
            <div class="d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-primary px-4">Gửi</button>
                <button type="reset" class="btn btn-secondary px-4">Làm lại</button>
            </div>
        </form>

        <?php
        if (isset($_GET['fullname'])) {
            $fullname = $_GET['fullname'] ?? '';
            $age = $_GET['age'] ?? '';
            $email = $_GET['email'] ?? '';
            $gender = $_GET['gender'] ?? '';
            $mclass = $_GET['mclass'] ?? '';

            $genderText = ($gender == "1") ? "Nam" : (($gender == "2") ? "Nữ" : "Khác");
        ?>
            <div class="card mt-4">
                <div class="card-header bg-primary text-white">Thông tin đã nhập</div>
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
        <?php } ?>
    </section>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
