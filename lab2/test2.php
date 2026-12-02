<?php
$storeName = "TechZone Store";

$navMenus = [
    ["label" => "Trang chủ", "href" => "#banner"],
    ["label" => "Sản phẩm", "href" => "#products"],
    ["label" => "Thương hiệu", "href" => "#brands"],
    ["label" => "Báo giá", "href" => "#quote-form"],
    ["label" => "Liên hệ", "href" => "#footer"]
];

$defaultImage = "images/default-product.jpg";

// Ít nhất 8 sản phẩm (mảng nhiều chiều)
$products = [
    ["name" => "Laptop Văn Phòng Pro 14", "price" => 16500000, "desc" => "Mỏng nhẹ, pin bền, phù hợp làm việc và học tập."],
    ["name" => "Bàn Phím Cơ Không Dây TKL", "price" => 1850000, "desc" => "Gõ êm, phản hồi nhanh, hỗ trợ kết nối đa thiết bị."],
    ["name" => "Chuột Công Thái Học Silent", "price" => 790000, "desc" => "Giảm mỏi cổ tay, click êm ái cho văn phòng."],
    ["name" => "Màn Hình 27 inch 2K IPS", "price" => 5490000, "desc" => "Màu sắc chuẩn xác, góc nhìn rộng 178 độ."],
    ["name" => "Tai Nghe ChốngỒn Bluetooth", "price" => 2290000, "desc" => "Âm thanh chi tiết, đàm thoại rõ nét mọi lúc."],
    ["name" => "Ổ Cứng SSD NVMe 1TB", "price" => 2150000, "desc" => "Tốc độ đọc ghi cao, tăng tốc khởi động và truy xuất."],
    ["name" => "Webcam Full HD Tự Động Lấy Nét", "price" => 1190000, "desc" => "Hình ảnh sắc nét cho họp trực tuyến và giảng dạy."],
    ["name" => "Hub USB-C 7 Cổng Đa Năng", "price" => 950000, "desc" => "Mở rộng kết nối HDMI, USB-A, thẻ nhớ và sạc nhanh."]
];

// Ít nhất 6 thương hiệu
$brands = [
    ["name" => "ApexTech", "badge" => "AT"],
    ["name" => "NovaGear", "badge" => "NG"],
    ["name" => "KeyCraft", "badge" => "KC"],
    ["name" => "PixelView", "badge" => "PV"],
    ["name" => "SoundPulse", "badge" => "SP"],
    ["name" => "DataCore", "badge" => "DC"]
];

// Dữ liệu Select và Radio cho Form báo giá
$categories = [
    "Laptop & Máy tính",
    "Phụ kiện văn phòng",
    "Màn hình & Hiển thị",
    "Lưu trữ & Thiết bị mạng"
];

$quoteMethods = [
    "email" => "Gửi qua Email",
    "phone" => "Gọi điện tư vấn",
    "zalo"  => "Nhắn tin Zalo"
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($storeName) ?> - Giới thiệu sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #062856;
            --accent-blue: #0d6efd;
        }

        body {
            background-color: #f8f9fa;
        }

        /* Navbar */
        .navbar-custom {
            background-color: var(--primary-dark);
        }

        .brand-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background-color: var(--accent-blue);
            color: #fff;
            font-weight: 700;
            margin-right: 8px;
        }

        /* Banner */
        .hero-banner {
            background: linear-gradient(120deg, #062856 0%, #0d6efd 100%);
            color: #ffffff;
            padding: 56px 0;
        }

        .hero-banner img {
            max-height: 280px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.25);
        }

        /* Product Card */
        .product-card {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 22px rgba(0, 0, 0, 0.12);
        }

        .product-card img {
            height: 190px;
            object-fit: cover;
        }

        .price-tag {
            color: #d63384;
            font-weight: 700;
            font-size: 1.05rem;
        }

        /* Brands */
        .brand-box {
            background: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 18px 12px;
            text-align: center;
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .brand-box:hover {
            transform: translateY(-4px);
            border-color: var(--accent-blue);
            box-shadow: 0 8px 16px rgba(13, 110, 253, 0.12);
        }

        .brand-avatar {
            width: 48px;
            height: 48px;
            line-height: 48px;
            border-radius: 50%;
            margin: 0 auto 10px;
            background-color: #e7f1ff;
            color: var(--accent-blue);
            font-weight: 700;
        }

        /* Footer */
        footer.site-footer {
            background-color: var(--primary-dark);
            color: #e9ecef;
            padding: 36px 0;
        }
    </style>
</head>
<body>

    <!-- 1. Thanh Menu (Navbar) -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="#">
                <span class="brand-logo">TZ</span>
                <span><?= htmlspecialchars($storeName) ?></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto">
                    <?php foreach ($navMenus as $item): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= htmlspecialchars($item["href"]) ?>">
                                <?= htmlspecialchars($item["label"]) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- 2. Banner -->
    <section id="banner" class="hero-banner">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h1 class="display-5 fw-bold mb-3">Thiết bị công nghệ chính hãng cho công việc & học tập</h1>
                    <p class="lead mb-4">
                        Cập nhật nhanh các dòng sản phẩm chất lượng cao, giá minh bạch và hỗ trợ tư vấn báo giá tận tâm cho cá nhân lẫn doanh nghiệp.
                    </p>
                    <a href="#products" class="btn btn-light btn-lg fw-semibold">Khám phá sản phẩm</a>
                </div>
                <div class="col-lg-5 text-center">
                    <img src="<?= htmlspecialchars($defaultImage) ?>" alt="Banner cửa hàng" class="img-fluid w-100">
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Danh sách sản phẩm -->
    <section id="products" class="py-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0">Danh sách sản phẩm</h2>
                <span class="badge bg-primary fs-6">Tổng số sản phẩm: <?= count($products) ?></span>
            </div>

            <!-- 1 cột (mobile), 2 cột (tablet/md), 4 cột (desktop/lg) -->
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                <?php foreach ($products as $product): ?>
                    <div class="col">
                        <div class="card h-100 product-card">
                            <img src="<?= htmlspecialchars($defaultImage) ?>" class="card-img-top" alt="<?= htmlspecialchars($product["name"]) ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold"><?= htmlspecialchars($product["name"]) ?></h5>
                                <p class="card-text text-muted small flex-grow-1"><?= htmlspecialchars($product["desc"]) ?></p>
                                <p class="price-tag mb-3"><?= number_format($product["price"], 0, ",", ".") ?>đ</p>
                                <div class="d-flex gap-2">
                                    <a href="#quote-form" class="btn btn-outline-primary btn-sm w-50">Xem chi tiết</a>
                                    <a href="#quote-form" class="btn btn-primary btn-sm w-50">Mua ngay</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 4. Thương hiệu nổi bật -->
    <section id="brands" class="py-5 bg-white border-top border-bottom">
        <div class="container">
            <h2 class="fw-bold text-center mb-4">Thương hiệu nổi bật</h2>
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3">
                <?php foreach ($brands as $brand): ?>
                    <div class="col">
                        <div class="brand-box h-100">
                            <div class="brand-avatar"><?= htmlspecialchars($brand["badge"]) ?></div>
                            <div class="fw-semibold"><?= htmlspecialchars($brand["name"]) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 5. Form đăng ký nhận báo giá -->
    <section id="quote-form" class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4 p-md-5">
                            <h2 class="fw-bold text-center mb-4">Đăng ký nhận báo giá</h2>
                            <form action="#" method="post">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="q_name">Họ và tên</label>
                                    <input type="text" class="form-control" id="q_name" name="fullname" placeholder="Nhập họ và tên">
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold" for="q_email">Email</label>
                                        <input type="email" class="form-control" id="q_email" name="email" placeholder="name@example.com">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold" for="q_phone">Số điện thoại</label>
                                        <input type="tel" class="form-control" id="q_phone" name="phone" placeholder="09xx xxx xxx">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold" for="q_category">Danh mục sản phẩm quan tâm</label>
                                    <select class="form-select" id="q_category" name="category">
                                        <?php foreach ($categories as $category): ?>
                                            <option value="<?= htmlspecialchars($category) ?>"><?= htmlspecialchars($category) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold d-block">Hình thức nhận báo giá</label>
                                    <?php foreach ($quoteMethods as $key => $label): ?>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="quote_method" id="qm_<?= htmlspecialchars($key) ?>" value="<?= htmlspecialchars($key) ?>">
                                            <label class="form-check-label" for="qm_<?= htmlspecialchars($key) ?>">
                                                <?= htmlspecialchars($label) ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold" for="q_message">Nội dung yêu cầu</label>
                                    <textarea class="form-control" id="q_message" name="message" rows="4" placeholder="Nhập số lượng, cấu hình hoặc ghi chú thêm..."></textarea>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary px-4">Gửi yêu cầu</button>
                                    <button type="reset" class="btn btn-outline-secondary px-4">Làm mới</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Footer -->
    <footer id="footer" class="site-footer">
        <div class="container">
            <div class="row gy-3">
                <div class="col-md-6">
                    <h5 class="fw-bold"><?= htmlspecialchars($storeName) ?></h5>
                    <p class="mb-0 small">Chuyên cung cấp thiết bị công nghệ và giải pháp tối ưu cho cá nhân, doanh nghiệp.</p>
                </div>
                <div class="col-md-6 text-md-end small">
                    <p class="mb-1">Địa chỉ: 123 Nguyễn Văn Cừ, TP. Hồ Chí Minh</p>
                    <p class="mb-1">Email: support@techzone.vn | Hotline: 1900 6868</p>
                    <p class="mb-0">© 2026 <?= htmlspecialchars($storeName) ?>. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>