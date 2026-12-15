<?php
$serverName = "localhost";
$database = "truongminhtri_mydb1";
$username = "sa";
$password = "123456";

$conn = null;
try {
    $dsn = "sqlsrv:Server=$serverName;Database=$database";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<h3>Kết nối SQL Server thành công!</h3>";
} catch (PDOException $e) {
    echo "<h3>Kết nối SQL Server thất bại:</h3> " . $e->getMessage();
} finally {
    $conn = null;
}
?>
