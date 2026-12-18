<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .khoi {
            border: 1px solid black;
            border-radius: 10px;
            width: 250px;
            margin: 20vh auto;
            background-color: antiquewhite;
        }

        .i-text input {
            padding: 5px 0;
            margin: 10px 0;
            width: 100%;
        }

        button {
            padding: 5px 0;
            width: 100%;
        }

        form {
            padding: 10px;
        }

        h1 {
            margin: 5px 0;
        }
    </style>
</head>

<body>
    <h1>Thêm vật nuôi</h1>
    <form class="khoi" action="index.php?page_layout=themvatnuoi" method="POST">
        <div class="i-text">
            <input type="text" name="tenVatNuoi" id="" placeholder="Tên vật nuôi">
        </div>

        <div class="i-text">
            <input type="text" name="tinhTrang" id="" placeholder="Tình trạng">
        </div>

        <div class="i-text">
            <input type="text" name="giongVatNuoi" id="" placeholder="Giống vật nuôi">
        </div>
        <button>Thêm</button>
    </form>

    <?php
    include 'connect.php';
    if (isset($_POST['tenVatNuoi']) && isset($_POST['tinhTrang']) && isset($_POST['giongVatNuoi'])) {
        $tenVatNuoi = $_POST['tenVatNuoi'];
        $tinhTrang = $_POST['tinhTrang'];
        $giongVatNuoi = $_POST['giongVatNuoi'];
        if (!empty($tenVatNuoi) && !empty($tinhTrang)) {
            $sql = "INSERT INTO `vat_nuoi`(`ten`, `tinh_trang`) VALUES ('$tenVatNuoi', '$tinhTrang')";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                $vatNuoi_id = mysqli_insert_id($conn);
                $sql_giong = "INSERT INTO `giong`(`vat_nuoi_id`, `giong_vat_nuoi_id`) 
                                    VALUES ('$vatNuoi_id', '$giongVatNuoi')";
                mysqli_query($conn, $sql_giong);

                header('Location: index.php?page_layout=vatnuoi');
            } else {
                echo 'Thêm vật nuôi thất bại';
            }
        } else {
            echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
        }
    }
    ?>
</body>

</html>