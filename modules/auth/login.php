<?php
if(session_status()===PHP_SESSION_NONE){
    session_start();
}
if (isset($_SESSION['user_id'])) {
    header("Location: index.php?page=dashboard");
    exit();
}
$thong_bao = "";
if(isset($_POST['btn-login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    if($username=="" || $password==""){
        $thong_bao = "Vui lòng nhập đầy đủ tài khoản và mật khẩu!";
    }else{
        $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password' AND status = 1";
        $ket_qua = mysqli_query($con, $sql);
        if(mysqli_num_rows($ket_qua)==1){
           $user = mysqli_fetch_assoc($ket_qua);
           $_SESSION['user_id'] = $user['id'];
           $_SESSION['username'] = $user['username'];
           $_SESSION['name'] = $user['name'];
           $_SESSION['user_level'] = $user['user_level'];
           echo "<script>
                    alert('Đăng nhập thành công! Xin chào " . $user['name'] . "');
                    window.location.href = 'index.php?page=dashboard';
                </script>";
            exit();
        }else{
            $thong_bao="Sai tên đăng nhập hoặc mật khẩu!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập - Quản Lý Kho</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background-color: #f8f9fa;
        }
        .login-wrap {
            max-width: 400px;
            margin: 100px auto 0;
            padding: 0 15px;
        }
        .login-card {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
            overflow: hidden;
        }
        .login-header {
            background-color: #0d6efd;
            color: #ffffff;
            text-align: center;
            padding: 16px;
        }
        .login-header h4 {
            margin: 0;
            font-size: 20px;
        }
        .login-body {
            padding: 24px;
        }
        .loi-thong-bao {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .nhom-input {
            margin-bottom: 16px;
        }
        .nhom-input label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            color: #212529;
        }
        .nhom-input input {
            width: 100%;
            padding: 8px 12px;
            font-size: 15px;
            border: 1px solid #ced4da;
            border-radius: 6px;
        }
        .nhom-input input:focus {
            outline: none;
            border-color: #86b7fe;
        }
        .nut-dang-nhap {
            width: 100%;
            padding: 10px;
            background-color: #0d6efd;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        .nut-dang-nhap:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="login-card">
            <div class="login-header">
                <h4>ĐĂNG NHẬP KHO HÀNG</h4>
            </div>
            <div class="login-body">
                <?php if ($thong_bao != "") { ?>
                    <div class="loi-thong-bao">
                        <?php echo $thong_bao; ?>
                    </div>
                <?php } ?>
                <form action="" method="post">
                    <div class="nhom-input">
                        <label>Tên đăng nhập:</label>
                        <input type="text" name="username" placeholder="Nhập Username..." required>
                    </div>
                    <div class="nhom-input">
                        <label>Mật Khẩu:</label>
                        <input type="password" name="password" placeholder="Nhập mật khẩu..." required>
                    </div>
                    <button class="nut-dang-nhap" type="submit" name="btn-login">Đăng Nhập</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>