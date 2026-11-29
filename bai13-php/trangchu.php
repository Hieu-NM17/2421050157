<?php
include 'connect.php';
$sql_lst = "SELECT * from phim order by id desc limit 1";
$result_lst = mysqli_query($conn, $sql_lst);
$result_lst= mysqli_fetch_assoc($result_lst);

$sql = "SELECT * from phim order by id asc";
$result = mysqli_query($conn, $sql);

?>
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

        <!-- film video -->
        <div style="display: none;" class="film film__video">
            <iframe class="film__iframe" width="560" height="315"
                src="https://www.youtube.com/embed/dQw4w9WgXcQ?si=DxeQIO8n-NwOJCZW" title="YouTube video player"
                frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>

        <!-- film image -->
        <div class="film film__banner" onclick="showTrailer(<?php echo $result_lst ? $result_lst['id'] : 0; ?>)">
            <div>
                <img src="<?php echo $result_lst ? $result_lst['poster_url'] : ''; ?>" alt="Banner" class="film__image" />
            </div>
        </div>

        <div>
            <p class="film__title"><?php echo $result_lst ? $result_lst['ten_phim'] : ''; ?></p>
        </div>

        <!-- Genre list -->
        <div class="genre-list">

            <!-- Có thể bạn chưa xem -->
            <div class="genre">
                <h2 class="genre__title">Có thể bạn chưa xem</h2>
                <div class="genre__film-list">
                    <?php
                    $danhSachPhim = [];
                    while ($row = mysqli_fetch_assoc($result)) {
                        $danhSachPhim[] = $row;
                    ?>
                        <img class="genre__film-poster"
                            src="<?php echo $row['poster_url']; ?>"
                            alt="<?php echo htmlspecialchars($row['ten_phim']); ?>"
                            onclick="showTrailer(<?php echo $row['id']; ?>)" />
                    <?php } ?>
                </div>
            </div>

            <!-- Phim hài hước -->
            <div class="genre">
                <h2 class="genre__title">Phim hài hước</h2>
                <div class="genre__film-list">
                    <img class="genre__film-poster"
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRLYFYaTpHTEoPP66wjVy5YmA6wqrI7J7EdHhf1LeYb6w&s=10"
                        alt="Phim hài hước" />
                    <img class="genre__film-poster"
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRLYFYaTpHTEoPP66wjVy5YmA6wqrI7J7EdHhf1LeYb6w&s=10"
                        alt="Phim hài hước" />
                    <img class="genre__film-poster"
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRLYFYaTpHTEoPP66wjVy5YmA6wqrI7J7EdHhf1LeYb6w&s=10"
                        alt="Phim hài hước" />
                    <img class="genre__film-poster"
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRLYFYaTpHTEoPP66wjVy5YmA6wqrI7J7EdHhf1LeYb6w&s=10"
                        alt="Phim hài hước" />
                    <img class="genre__film-poster"
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRLYFYaTpHTEoPP66wjVy5YmA6wqrI7J7EdHhf1LeYb6w&s=10"
                        alt="Phim hài hước" />
                </div>
            </div>

            <!-- Hoạt hình -->
            <div class="genre">
                <h2 class="genre__title">Hoạt hình</h2>
                <div class="genre__film-list">
                    <img class="genre__film-poster" src="/img/banner-anh.jpg" alt="Hoạt hình" />
                    <img class="genre__film-poster" src="/img/banner-anh.jpg" alt="Hoạt hình" />
                    <img class="genre__film-poster" src="/img/banner-anh.jpg" alt="Hoạt hình" />
                    <img class="genre__film-poster" src="/img/banner-anh.jpg" alt="Hoạt hình" />
                    <img class="genre__film-poster" src="/img/banner-anh.jpg" alt="Hoạt hình" />
                </div>
            </div>

            <!-- Mọi người đang xem -->
            <div class="genre">
                <h2 class="genre__title">Mọi người đang xem</h2>
                <div class="genre__film-list">
                    <img class="genre__film-poster"
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTjy71iINKIY2FNK3TqhqTDLBpE2hSnU7TjT75vNMEcPw&s=10"
                        alt="Phim phổ biến" />
                    <img class="genre__film-poster"
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTjy71iINKIY2FNK3TqhqTDLBpE2hSnU7TjT75vNMEcPw&s=10"
                        alt="Phim phổ biến" />
                    <img class="genre__film-poster"
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTjy71iINKIY2FNK3TqhqTDLBpE2hSnU7TjT75vNMEcPw&s=10"
                        alt="Phim phổ biến" />
                    <img class="genre__film-poster"
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTjy71iINKIY2FNK3TqhqTDLBpE2hSnU7TjT75vNMEcPw&s=10"
                        alt="Phim phổ biến" />
                    <img class="genre__film-poster"
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTjy71iINKIY2FNK3TqhqTDLBpE2hSnU7TjT75vNMEcPw&s=10"
                        alt="Phim phổ biến" />
                </div>
            </div>

            <!-- Top 10 phim Trẻ em tại Việt Nam hôm nay -->
            <div class="genre">
                <h2 class="genre__title">Top 10 phim Trẻ em tại Việt Nam hôm nay</h2>
                <div class="genre__film-list">
                    <img class="genre__film-poster"
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSL5vJCJeaevp2sfD1NWc_RuX1Y_5NqfhzXd7Qj3SRpmg&s=10"
                        alt="Top phim trẻ em" />
                    <img class="genre__film-poster"
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSL5vJCJeaevp2sfD1NWc_RuX1Y_5NqfhzXd7Qj3SRpmg&s=10"
                        alt="Top phim trẻ em" />
                    <img class="genre__film-poster"
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSL5vJCJeaevp2sfD1NWc_RuX1Y_5NqfhzXd7Qj3SRpmg&s=10"
                        alt="Top phim trẻ em" />
                    <img class="genre__film-poster"
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSL5vJCJeaevp2sfD1NWc_RuX1Y_5NqfhzXd7Qj3SRpmg&s=10"
                        alt="Top phim trẻ em" />
                    <img class="genre__film-poster"
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSL5vJCJeaevp2sfD1NWc_RuX1Y_5NqfhzXd7Qj3SRpmg&s=10"
                        alt="Top phim trẻ em" />
                </div>
            </div>

        </div>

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

    <script>
        var danhSachPhim = <?php echo json_encode($danhSachPhim); ?>;

        


        function showTrailer(filmId) {

            var selectedFilm = null;
            for (var i = 0; i < danhSachPhim.length; i++) {
                if (danhSachPhim[i].id == filmId) {
                    selectedFilm = danhSachPhim[i];
                    break;
                }
            }

            if (!selectedFilm) {
                return alert('Không tìm thấy phim')
            }

            if (!selectedFilm.trailer) {
                return alert('Phim chưa có trailer')
            }

            var videoIframe = document.querySelector('.film__iframe')

            if (videoIframe) {
                videoIframe.src = selectedFilm.trailer
            } else {
                return console.log('Hiện không có iframe hiển thị video')
            }

            var imgBanner = document.querySelector('.film__banner')
            var videoBanner = document.querySelector('.film__video')

            if (imgBanner) {
                imgBanner.style.display = 'none'
            }
            if (videoBanner) {
                videoBanner.style.display = 'block'
            }

            document.querySelector('.film__title').innerHTML = selectedFilm.ten_phim



        }
    </script>
</body>

</html>