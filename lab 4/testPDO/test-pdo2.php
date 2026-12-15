<?php
$database = __DIR__ . "/data/student_db.sqlite";
$conn = null;
$stmt = null;

try {
    $dsn = "sqlite:$database";
    $conn = new PDO($dsn);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<h3>Kết nối SQLite thành công!</h3>";

    // Tạo bảng students
    $createSql = "CREATE TABLE IF NOT EXISTS students (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        studentcode TEXT NOT NULL UNIQUE,
        fullname TEXT NOT NULL,
        phone TEXT,
        gender TEXT NOT NULL,
        created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($createSql);

    // Thêm 5 dữ liệu mẫu nếu bảng trống
    $count = $conn->query("SELECT COUNT(*) FROM students")->fetchColumn();
    if ($count == 0) {
        $insertSql = "INSERT INTO students (studentcode, fullname, phone, gender) VALUES
            ('SV001', 'Nguyễn Văn An', '0901234561', 'Nam'),
            ('SV002', 'Trần Thị Bình', '0901234562', 'Nữ'),
            ('SV003', 'Lê Văn Minh', '0901234563', 'Nam'),
            ('SV004', 'Phạm Thị Lan', '0901234564', 'Nữ'),
            ('SV005', 'Hoàng Văn Nam', '0901234565', 'Nam')";
        $conn->exec($insertSql);
    }

    // Truy vấn dữ liệu
    $sql = "SELECT * FROM students";
    $stmt = $conn->query($sql);
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<pre>";
    print_r($students);
    echo "</pre>";
} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
