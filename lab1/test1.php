<?php
// 1. Su dung echo de in thong tin ca nhan
echo "<h2>THONG TIN CA NHAN</h2>";

echo "Ho ten: truong minh tri <br>";
echo "Ngay sinh: 16/08/2007 <br>";
echo "Ma so sinh vien: 2125110099 <br>";

echo "<hr>";

// 2. Khai bao cac bien luu thong tin
$hoten = "truong minh tri ";
$mssv = "2125110099";
$sodienthoai = "0123456789";
$ngaysinh = "16/08/2007";

echo "<h2>THONG TIN BIEN</h2>";

echo "Ho ten: " . $hoten . "<br>";
echo "Ma so sinh vien: " . $mssv . "<br>";
echo "So dien thoai: " . $sodienthoai . "<br>";
echo "Ngay sinh: " . $ngaysinh . "<br>";

echo "<hr>";

// 3. Khai bao cac hang so ket noi CSDL
define("HOST", "localhost");
define("DATABASE", "qlsinhvien");
define("USERNAME", "root");
define("PASSWORD", "");

echo "<h2>THONG TIN KET NOI CSDL</h2>";

echo "HOST: " . HOST . "<br>";
echo "DATABASE: " . DATABASE . "<br>";
echo "USERNAME: " . USERNAME . "<br>";
echo "PASSWORD: " . PASSWORD . "<br>";

echo "<hr>";

// 4. Phan biet dau nhay kep va dau nhay don
$ten = "truong minh tri";

echo "<h2>PHAN BIET DAU NHAY</h2>";

echo "Su dung dau nhay kep: ";
echo "Xin chao $ten <br>";

echo 'Su dung dau nhay don: ';
echo 'Xin chao $ten <br>';

// Dau nhay kep co the hien thi gia tri bien
// Dau nhay don hien thi nguyen van chuoi

echo "<hr>";

// 5. Su dung comment trong PHP

// Day la comment mot dong

/*
Day la comment nhieu dong.
Comment dung de ghi chu va giai thich ma nguon.
*/

echo "Hoan thanh bai tap PHP!";
?>