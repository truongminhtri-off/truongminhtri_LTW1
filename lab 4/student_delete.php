<?php
require_once __DIR__ . "/dao/StudentDAO.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
    $id = (int)$_POST["id"];
    $studentDAO = new StudentDAO();
    $student = $studentDAO->getById($id);

    if ($student != null) {
        if ($studentDAO->delete($id)) {
            header("Location: student_index.php");
            exit;
        } else {
            die("Xóa sinh viên thất bại!");
        }
    }
}

header("Location: student_index.php");
exit;
?>
