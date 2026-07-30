<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phiếu hỏi đáp</title>
</head>

<body>
    <?php
    //Nếu có yêu cầu phương thức là POST thì mới xử lý dữ liệu
    if ($_SERVER['REQUEST_METHOD'] == "POST") {

        $hoten = $_POST['hoten'];
        $email = $_POST['email'];
        $cauhoi = $_POST['cauhoi'];

        if (empty($hoten)) {
            $errors['hoten'] = "Bạn cần nhập họ tên";
        }

        if ($email == "") {
            $errors['email'] = "Bạn cần nhập email";
        }

        if (empty($cauhoi)) {
            $errors['cauhoi'] = "Bạn cần nhập câu hỏi";
        }
    }
    ?>
    <form action="" method="post">
        <h2>Hỏi đáp</h2>
        <div>
            <label for="">Họ tên</label>
            <input type="text" name="hoten" value="<?= $hoten ?? '' ?>">
            <?php if (isset($errors['hoten'])) : ?>
                <span style="color:red">
                    <?= $errors['hoten'] ?>
                </span>
            <?php endif ?>
        </div>
        <div>
            <label for="">Email</label>
            <input type="email" name="email" value="<?= $email ?? '' ?>">
            <?php if (isset($errors['email'])) : ?>
                <span style="color:red">
                    <?= $errors['email'] ?>
                </span>
            <?php endif ?>
        </div>
        <div>
            <label for="">Câu hỏi</label>
            <textarea name="cauhoi" cols="25" rows="5" id=""><?= $cauhoi ?? '' ?></textarea>
            <?php if (isset($errors['cauhoi'])) : ?>
                <span style="color:red">
                    <?= $errors['cauhoi'] ?>
                </span>
            <?php endif ?>
        </div>
        <div>
            <button type="submit">Gửi</button>
        </div>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == "POST") {

        if (!isset($errors)) {
            echo "Họ tên: $hoten <br>";
            echo "Email: $email <br>";
            echo "Câu hỏi của bạn: $cauhoi <br>";
        }
    }

    ?>
</body>

</html>