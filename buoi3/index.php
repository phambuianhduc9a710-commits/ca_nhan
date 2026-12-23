<?php
session_start();
function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
// Tao CSRF token neu chua co
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Cac phong thuc hanh duoc phep chon
$rooms = ["A101", "A102", "B201"];

// Cac trang thai thiet bi
$statuses = ["Đang hoạt động", "Đang bảo trì", "Bị hỏng"];

// Khoi tao du lieu
$maThietBi = "";
$tenThietBi = "";
$phong = "";
$soLuong = "";
$tinhTrang = "";

$errors = [];
$success = "";

// Kiem tra khi nguoi dung nhan nut Them
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Kiem tra CSRF token
    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        http_response_code(403);
        exit("Lỗi 403: CSRF token không hợp lệ!");
    }

    // Nhan du lieu va loai bo khoang trang thua
    $maThietBi = strtoupper(trim($_POST["maThietBi"] ?? ""));
    $tenThietBi = trim($_POST["tenThietBi"] ?? "");
    $phong = trim($_POST["phong"] ?? "");
    $soLuong = trim($_POST["soLuong"] ?? "");
    $tinhTrang = trim($_POST["tinhTrang"] ?? "");

    // Kiem tra ma thiet bi
    if ($maThietBi == "") {
        $errors["maThietBi"] = "Vui lòng nhập mã thiết bị.";
    } elseif (!preg_match("/^[a-zA-Z0-9_-]{3,20}$/", $maThietBi)) {
        $errors["maThietBi"] = "Mã thiết bị phải từ 3 đến 20 ký tự, chỉ gồm chữ, số, _ hoặc -.";
    }
    // Kiem tra ten thiet bi
    if ($tenThietBi == "") {
        $errors["tenThietBi"] = "Vui lòng nhập tên thiết bị.";
    } elseif (mb_strlen($tenThietBi, "UTF-8") < 2 ||
          mb_strlen($tenThietBi, "UTF-8") > 100) {
    $errors["tenThietBi"] = "Tên thiết bị phải từ 2 đến 100 ký tự.";
}

    // Kiem tra phong
    if (!in_array($phong, $rooms, true)) {
        $errors["phong"] = "Vui lòng chọn phòng hợp lệ.";
    }

    // Kiem tra so luong
    if ($soLuong == "") {
        $errors["soLuong"] = "Vui lòng nhập số lượng.";
    } elseif (filter_var($soLuong, FILTER_VALIDATE_INT) === false ||
              (int)$soLuong < 1 ||
              (int)$soLuong > 1000) {
        $errors["soLuong"] = "Số lượng phải là số nguyên từ 1 đến 1000.";
    }

    // Kiem tra tinh trang
    if (!in_array($tinhTrang, $statuses, true)) {
        $errors["tinhTrang"] = "Vui lòng chọn tình trạng hợp lệ.";
    }

    // Neu khong co loi
    if (empty($errors)) {
        $success = "Thêm thiết bị thành công!";
    }
}

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quan ly phong thuc hanh va thiet bi</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            padding: 30px;
        }

        .container {
            max-width: 550px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            color: #16834a;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #16a05a;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }

        .success {
            color: green;
            background: #e4f7e9;
            padding: 12px;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>THÊM THIẾT BỊ</h2>

    <?php if ($success != ""): ?>
        <div class="success">
            <?php echo escape($success); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="csrf_token"
               value="<?php echo escape($_SESSION["csrf_token"]); ?>">
        <label>Mã thiết bị</label>
        <input type="text" name="maThietBi"
               value="<?php echo escape($maThietBi); ?>">

        <?php if (isset($errors["maThietBi"])): ?>
            <div class="error">
                <?php echo escape($errors["maThietBi"]); ?>
            </div>
        <?php endif; ?>


        <label>Tên thiết bị</label>
        <input type="text" name="tenThietBi"
               value="<?php echo escape($tenThietBi); ?>">

        <?php if (isset($errors["tenThietBi"])): ?>
            <div class="error">
                <?php echo escape($errors["tenThietBi"]); ?>
            </div>
        <?php endif; ?>


        <label>Phòng thực hành</label>
        <select name="phong">
            <option value="">-- Chọn phòng --</option>

            <?php foreach ($rooms as $room): ?>
                <option value="<?php echo escape($room); ?>"
                    <?php echo ($phong === $room) ? "selected" : ""; ?>>
                    <?php echo escape($room); ?>
                </option>
            <?php endforeach; ?>

        </select>

        <?php if (isset($errors["phong"])): ?>
            <div class="error">
                <?php echo escape($errors["phong"]); ?>
            </div>
        <?php endif; ?>


        <label>Số lượng</label>
        <input type="number" name="soLuong"
               value="<?php echo escape($soLuong); ?>">

        <?php if (isset($errors["soLuong"])): ?>
            <div class="error">
                <?php echo escape($errors["soLuong"]); ?>
            </div>
        <?php endif; ?>


        <label>Tình trạng</label>
        <select name="tinhTrang">
            <option value="">-- Chọn tình trạng --</option>

            <?php foreach ($statuses as $status): ?>
                <option value="<?php echo escape($status); ?>"
                    <?php echo ($tinhTrang === $status) ? "selected" : ""; ?>>
                    <?php echo escape($status); ?>
                </option>
            <?php endforeach; ?>

        </select>

        <?php if (isset($errors["tinhTrang"])): ?>
            <div class="error">
                <?php echo escape($errors["tinhTrang"]); ?>
            </div>
        <?php endif; ?>


        <button type="submit">Thêm thiết bị</button>

    </form>

</div>

</body>
</html>
