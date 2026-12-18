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
    <?php
    include 'connect.php';
    $id = $_GET['id'];
    $sql = "SELECT * FROM giong_vat_nuoi WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    $giong = mysqli_fetch_assoc($result);
    ?>

    <h1>Cập nhật danh mục</h1>
    <form class="khoi" action="index.php?page_layout=capnhatgiongvatnuoi&id=<?php echo $id ?>" method="POST">
        <div class="i-text">
            <input type="text" name="tenGiong" value="<?php echo $giong['ten_giong'] ?>" id="" placeholder="Tên giống">
        </div>
        <button>Cập nhật</button>
    </form>

    <?php
    if (isset($_POST['tenGiong'])) {
        $tenGiong = $_POST['tenGiong'];
        if (!empty($tenGiong)) {
            $sql = "UPDATE `giong_vat_nuoi` SET `ten_giong`='$tenGiong' WHERE id = '$id'";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                header('Location: index.php?page_layout=giongvatnuoi');
            } else {
                echo 'Cập nhật danh mục thất bại';
            }
        } else {
            echo "<p style='color: red'>Vui lòng nhập đầy đủ thông tin</p>";
        }
    }
    ?>
</body>

</html>
