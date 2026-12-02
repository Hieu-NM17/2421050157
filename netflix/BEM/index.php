<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Netflix</title>
    <link rel="stylesheet" href="style.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap');
    </style>
</head>

<body>

    <!-- Header -->
    <header class="header">
        <a href="#" class="header__logo-link">
            <img src="/img/netflix.svg" alt="Netflix" class="header__logo" />
        </a>

        <nav class="header__nav">
            <ul class="header__nav-list">
                <li class="header__nav-item header__nav-item--active">
                    <a href="#" class="header__nav-link">Trang chủ</a>
                </li>

                <li class="header__nav-item">
                    <a href="#" class="header__nav-link">Nhân vật</a>
                </li>

                <li class="header__nav-item">
                    <a href="#" class="header__nav-link">Series</a>
                </li>

                <li class="header__nav-item">
                    <a href="#" class="header__nav-link">Phim</a>
                </li>

                <li class="header__nav-item">
                    <a href="#" class="header__nav-link">Mới &amp; Phổ biến</a>
                </li>

                <li class="header__nav-item">
                    <a href="#" class="header__nav-link">Netflix của tôi</a>
                </li>

                <li class="header__nav-item">
                    <a href="#" class="header__nav-link">Duyệt tìm theo ngôn ngữ</a>
                </li>
            </ul>
        </nav>

        <img src="/img/pfp_netflix.png" alt="Avatar" class="header__avatar" />
    </header>

    <!-- Main -->
    <main class="main">

        <!-- labrador video -->
        <div style="display: none;" class="labrador labrador__video">
            <iframe class="labrador__iframe" width="560" height="315"
                src="https://www.youtube.com/embed/nm1hA18q_Ws?si=wM5G_rqxkvsBFoe-" title="YouTube video player"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>

        <!-- labrador image -->
        <div class="labrador labrador__banner" onclick="showTrailer(0)">
            <div>
                <img src="/img/banner-anh.jpg" alt="Banner" class="labrador__image" />
            </div>
        </div>

        <div>
            <p class="labrador__title">Cảnh sát trưởng Labrador</p>
        </div>

        <!-- Genre list -->
        <?php
        include 'connect.php';
        $sqlTheLoai = "SELECT * from the_loai";
        $danhSachTheLoai = mysqli_query($conn, $sqlTheLoai);
        while ($theLoai = mysqli_fetch_array($danhSachTheLoai)) {
            $idTheLoai = $theLoai['id'];
            $sqlPhim = "SELECT *, p.id as phim_id from phim p
            join dao_dien dd
            on p.dao_dien_id = dd.id
            join phim_the_loai ptl
            on p.id = ptl.phim_id
            join the_loai tl
            on tl.id = ptl.the_loai_id where tl.id = '$idTheLoai' limit 5";
            $danhSachPhim = mysqli_query($conn, $sqlPhim);
            while ($phim = mysqli_fetch_array($danhSachPhim)) {
        ?>
                <div class="genre-list">

                    <!-- Có thể bạn chưa xem -->
                    <div class="genre">
                        <div class="genre__film-list">
                            <p class="genre__title"><?php echo $phim['ten_the_loai'] ?></p>
                            <?php
                            if (!empty($phim['poster_url'])) {
                                $url = "../../bai13-php/" . $phim['poster_url'];
                            } else {
                                $url = "../pic/pnf.jpg";
                            }
                            ?>
                            <img class="genre__film-poster" src="<?php echo $url ?>" alt="">
                            <p class="genre__title"><?php echo $phim['ten_phim'] ?></p>
                        <?php } ?>

                        </div>
                    </div>

                </div>

            <?php } ?>

            <!-- Character list -->
            <div class="character-list">
                <h2 class="character-list__title">Nhân vật</h2>

                <div class="character-list__row">
                    <img class="character-list__avatar" src="/img/banner-anh.jpg" alt="Nhân vật" />
                    <img class="character-list__avatar" src="/img/banner-anh.jpg" alt="Nhân vật" />
                    <img class="character-list__avatar" src="/img/banner-anh.jpg" alt="Nhân vật" />
                    <img class="character-list__avatar" src="/img/banner-anh.jpg" alt="Nhân vật" />
                    <img class="character-list__avatar" src="/img/banner-anh.jpg" alt="Nhân vật" />
                </div>
            </div>

    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer__column">
            <a href="#" class="footer__link">Mô tả âm thanh</a>
            <a href="#" class="footer__link">Thẻ quà tặng</a>
            <a href="#" class="footer__link">Quyền riêng tư</a>
            <a href="#" class="footer__link">Liên hệ với chúng tôi</a>
            <a href="#" class="footer__link">Quan hệ với nhà đầu tư</a>
            <a href="#" class="footer__link">Thông báo pháp lý</a>
        </div>

        <div class="footer__column">
            <a href="#" class="footer__link">Việc làm</a>
            <a href="#" class="footer__link">Điều khoản sử dụng</a>
            <a href="#" class="footer__link">Thông tin doanh nghiệp</a>
            <a href="#" class="footer__link">Trung tâm đa phương tiện</a>
        </div>

        <div class="footer__column">
            <a href="#" class="footer__link">Tuỳ chọn cookies</a>
            <p class="footer__text">1997-2026 Netflix, Inc.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>

</html>