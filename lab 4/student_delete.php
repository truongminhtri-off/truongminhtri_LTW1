<?php
// Code cũ Lab 04 (MySQLi) - Comment lại
// require_once __DIR__ . "/dao/StudentDAO.php";

// Code mới Lab 05 (PDO)
require_once __DIR__ . "/dao/StudentDAOPDO.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
    $id = (int)$_POST["id"];
    try {
        $studentDAO = new StudentDAOPDO();
        $student = $studentDAO->getById($id);
        if ($student != null && $studentDAO->delete($id)) {
            header("Location: student_index.php");
            exit;
        }
    } catch (PDOException $e) {
        die("Lỗi xóa sinh viên: " . $e->getMessage());
    }
}

header("Location: student_index.php");
exit;
?>
