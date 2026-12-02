<?php

// CAU 1: Khai bao hai so nguyen va thuc hien cac phep toan
$a = 10;
$b = 3;

echo "<h3>CAU 1: CAC PHEP TOAN</h3>";

echo "Tong: " . ($a + $b) . "<br>";
echo "Hieu: " . ($a - $b) . "<br>";
echo "Tich: " . ($a * $b) . "<br>";
echo "Thuong: " . ($a / $b) . "<br>";
echo "Chia lay du: " . ($a % $b) . "<br>";

echo "<hr>";

// CAU 2: So sanh hai bien
$so_nguyen = 10;
$chuoi_so = "10";

echo "<h3>CAU 2: SO SANH</h3>";

echo "So sanh == : ";
var_dump($so_nguyen == $chuoi_so);
echo "<br>";

echo "So sanh === : ";
var_dump($so_nguyen === $chuoi_so);
echo "<br>";

echo "So sanh != : ";
var_dump($so_nguyen != $chuoi_so);
echo "<br>";

echo "So sanh <> : ";
var_dump($so_nguyen <> $chuoi_so);
echo "<br>";

echo "So sanh !== : ";
var_dump($so_nguyen !== $chuoi_so);
echo "<br>";

// == so sanh gia tri
// === so sanh gia tri va kieu du lieu
// != va <> deu co nghia la khac nhau
// !== so sanh khac gia tri hoac khac kieu du lieu

echo "<hr>";

// CAU 3: Phep tang truoc va tang sau
$x = 5;

echo "<h3>CAU 3: PHEP TANG</h3>";

echo "Gia tri ban dau cua x: " . $x . "<br>";

echo "Tang truoc (++x): " . (++$x) . "<br>";
echo "Gia tri x sau tang truoc: " . $x . "<br>";

echo "Tang sau (x++): " . ($x++) . "<br>";
echo "Gia tri x sau tang sau: " . $x . "<br>";

// Tang truoc: tang gia tri truoc roi moi su dung
// Tang sau: su dung gia tri hien tai roi moi tang

echo "<hr>";

// CAU 4: Noi chuoi
$chuoi1 = "Xin chao";
$chuoi2 = " cac ban";

echo "<h3>CAU 4: NOI CHUOI</h3>";

echo "Su dung dau . : " . $chuoi1 . $chuoi2 . "<br>";

$chuoi1 .= $chuoi2;

echo "Su dung .= : " . $chuoi1 . "<br>";

// Dau . dung de noi hai chuoi
// Dau .= noi chuoi va gan ket qua vao bien ben trai

echo "<hr>";

// CAU 5: Dem so luong ky tu
$chuoi_khong_dau = "Hello PHP";
$chuoi_co_dau = "Xin chao cac ban";

echo "<h3>CAU 5: DEM KY TU</h3>";

echo "Chuoi khong dau: " . $chuoi_khong_dau . "<br>";
echo "So ky tu strlen(): " . strlen($chuoi_khong_dau) . "<br>";

echo "Chuoi co dau: " . $chuoi_co_dau . "<br>";
echo "So ky tu mb_strlen(): " . mb_strlen($chuoi_co_dau, "UTF-8") . "<br>";

// strlen() dem so byte
// mb_strlen() dem so ky tu Unicode

echo "<hr>";

// CAU 6: Chuyen chu hoa va chu thuong
$chuoi = "Xin Chao PHP";

echo "<h3>CAU 6: CHUYEN CHU HOA VA CHU THUONG</h3>";

echo "Chuoi ban dau: " . $chuoi . "<br>";
echo "Chu hoa: " . strtoupper($chuoi) . "<br>";
echo "Chu thuong: " . strtolower($chuoi) . "<br>";

// strtoupper() va strtolower() xu ly chuoi ASCII
// mb_strtoupper() va mb_strtolower() ho tro Unicode, tieng Viet co dau

$chuoi_viet = "Xin Chào Việt Nam";

echo "Chu hoa tieng Viet: " . mb_strtoupper($chuoi_viet, "UTF-8") . "<br>";
echo "Chu thuong tieng Viet: " . mb_strtolower($chuoi_viet, "UTF-8") . "<br>";

echo "<hr>";

// CAU 7: Ep kieu chuoi ve kieu int
$chuoi_so1 = "123 abc";
$chuoi_so2 = "abc 123";

echo "<h3>CAU 7: EP KIEU DU LIEU</h3>";

echo "Chuoi 1 ban dau: " . $chuoi_so1 . "<br>";
echo "Chuoi 1 sau ep kieu int: " . (int)$chuoi_so1 . "<br>";
<?php

// CAU 1: Khai bao hai so nguyen va thuc hien cac phep toan
$a = 10;
$b = 3;

echo "<h3>CAU 1: CAC PHEP TOAN</h3>";

echo "Tong: " . ($a + $b) . "<br>";
echo "Hieu: " . ($a - $b) . "<br>";
echo "Tich: " . ($a * $b) . "<br>";
echo "Thuong: " . ($a / $b) . "<br>";
echo "Chia lay du: " . ($a % $b) . "<br>";

echo "<hr>";

// CAU 2: So sanh hai bien
$so_nguyen = 10;
$chuoi_so = "10";

echo "<h3>CAU 2: SO SANH</h3>";

echo "So sanh == : ";
var_dump($so_nguyen == $chuoi_so);
echo "<br>";

echo "So sanh === : ";
var_dump($so_nguyen === $chuoi_so);
echo "<br>";

echo "So sanh != : ";
var_dump($so_nguyen != $chuoi_so);
echo "<br>";

echo "So sanh <> : ";
var_dump($so_nguyen <> $chuoi_so);
echo "<br>";

echo "So sanh !== : ";
var_dump($so_nguyen !== $chuoi_so);
echo "<br>";

// == so sanh gia tri
// === so sanh gia tri va kieu du lieu
// != va <> deu co nghia la khac nhau
// !== so sanh khac gia tri hoac khac kieu du lieu

echo "<hr>";

// CAU 3: Phep tang truoc va tang sau
$x = 5;

echo "<h3>CAU 3: PHEP TANG</h3>";

echo "Gia tri ban dau cua x: " . $x . "<br>";

echo "Tang truoc (++x): " . (++$x) . "<br>";
echo "Gia tri x sau tang truoc: " . $x . "<br>";

echo "Tang sau (x++): " . ($x++) . "<br>";
echo "Gia tri x sau tang sau: " . $x . "<br>";

// Tang truoc: tang gia tri truoc roi moi su dung
// Tang sau: su dung gia tri hien tai roi moi tang

echo "<hr>";

// CAU 4: Noi chuoi
$chuoi1 = "Xin chao";
$chuoi2 = " cac ban";

echo "<h3>CAU 4: NOI CHUOI</h3>";

echo "Su dung dau . : " . $chuoi1 . $chuoi2 . "<br>";

$chuoi1 .= $chuoi2;

echo "Su dung .= : " . $chuoi1 . "<br>";

// Dau . dung de noi hai chuoi
// Dau .= noi chuoi va gan ket qua vao bien ben trai

echo "<hr>";

// CAU 5: Dem so luong ky tu
$chuoi_khong_dau = "Hello PHP";
$chuoi_co_dau = "Xin chao cac ban";

echo "<h3>CAU 5: DEM KY TU</h3>";

echo "Chuoi khong dau: " . $chuoi_khong_dau . "<br>";
echo "So ky tu strlen(): " . strlen($chuoi_khong_dau) . "<br>";

echo "Chuoi co dau: " . $chuoi_co_dau . "<br>";
echo "So ky tu mb_strlen(): " . mb_strlen($chuoi_co_dau, "UTF-8") . "<br>";

// strlen() dem so byte
// mb_strlen() dem so ky tu Unicode

echo "<hr>";

// CAU 6: Chuyen chu hoa va chu thuong
$chuoi = "Xin Chao PHP";

echo "<h3>CAU 6: CHUYEN CHU HOA VA CHU THUONG</h3>";

echo "Chuoi ban dau: " . $chuoi . "<br>";
echo "Chu hoa: " . strtoupper($chuoi) . "<br>";
echo "Chu thuong: " . strtolower($chuoi) . "<br>";

// strtoupper() va strtolower() xu ly chuoi ASCII
// mb_strtoupper() va mb_strtolower() ho tro Unicode, tieng Viet co dau

$chuoi_viet = "Xin Chào Việt Nam";

echo "Chu hoa tieng Viet: " . mb_strtoupper($chuoi_viet, "UTF-8") . "<br>";
echo "Chu thuong tieng Viet: " . mb_strtolower($chuoi_viet, "UTF-8") . "<br>";

echo "<hr>";

// CAU 7: Ep kieu chuoi ve kieu int
$chuoi_so1 = "123 abc";
$chuoi_so2 = "abc 123";

echo "<h3>CAU 7: EP KIEU DU LIEU</h3>";

echo "Chuoi 1 ban dau: " . $chuoi_so1 . "<br>";
echo "Chuoi 1 sau ep kieu int: " . (int)$chuoi_so1 . "<br>";