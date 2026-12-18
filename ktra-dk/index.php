<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
        * {
            padding: 0;
            margin: 0;
        }

        ul {
            display: flex;
            align-items: center;
            gap: 30px;
            background-color: #191A1B;
            list-style: none;
            font-size: larger;
            padding: 20px;
        }

        a {
            color: white;
            text-decoration: none;
            margin: 10px;
        }
    </style>
</head>

<body>
    <?php
    session_start();
    if (!isset($_SESSION['dangnhap'])) {
        header("Location: trangchu.php");
    }
    ?>
    <header>
        <nav>
            <ul>
                <li><a href="index.php?page_layout=taikhoan">Tài khoản</a></li>
                <li><a href="index.php?page_layout=giongvatnuoi">Giống vật nuôi</a></li>
                <li><a href="index.php?page_layout=vatnuoi">Vật nuôi</a></li>
            </ul>
        </nav>
    </header>
    <?php
    if (isset($_GET['page_layout'])) {
        $page  = $_GET['page_layout'];
        switch ($page) {
            case 'taikhoan':
                include 'taikhoan.php';
                break;
            case 'giongvatnuoi':
                include 'giongvatnuoi.php';
                break;
            case 'vatnuoi':
                include 'vatnuoi.php';
                break;
            case 'themvatnuoi':
                include 'themvatnuoi.php';
                break;
            case 'capnhatvatnuoi':
                include 'capnhatvatnuoi.php';
                break;
            case 'themtaikhoan':
                include 'themtaikhoan.php';
                break;
            case 'capnhattaikhoan':
                include 'capnhattaikhoan.php';
                break;
            case 'themgiongvatnuoi':
                include 'themgiongvatnuoi.php';
                break;
            case 'capnhatgiongvatnuoi':
                include 'capnhatgiongvatnuoi.php';
                break;
            case 'daodien':
                include 'daodien.php';
                break;
            case 'themdaodien':
                include 'themdaodien.php';
                break;
            case 'capnhatdaodien':
                include 'capnhatdaodien.php';
                break;
        }
    }
    ?>
</body>

</html>