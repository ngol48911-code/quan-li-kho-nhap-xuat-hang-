<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}

//SELECT (READ)
//Bước 1: Lấy id người dùng đang đăng nhập ($con đã được tạo trong load.php)
$id = $_SESSION['user_id'];

//Bước 2: Tạo truy vấn và thực hiện truy vấn lấy thông tin người dùng
$sql = "SELECT * FROM users WHERE id = '$id'";
$result = mysqli_query($con,$sql);

//Bước 3: Xử lý kết quả trả về
$user = mysqli_fetch_array($result);
if (!$user) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/modules/auth/logout.php");
    exit();
}

//Lấy tên nhóm quyền của người dùng (truy vấn riêng, không dùng JOIN)
$sql2 = "SELECT group_name FROM user_groups WHERE group_level = '{$user['user_level']}'";
$result2 = mysqli_query($con,$sql2);
$group = mysqli_fetch_array($result2);
//Bước 4: Xoá các biến có liên quan
unset($sql, $sql2);
?>

<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php include __DIR__ . '/../../layout/sidebar.php'; ?>

<style>
    .khung-profile {
        max-width: 650px;
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        overflow: hidden;
    }
    .khung-profile-header {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 24px 20px;
        border-bottom: 1px solid #dee2e6;
    }
    .anh-dai-dien {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background-color: #2196f3;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 700;
    }
    .ten-nguoi-dung {
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: #2c4057;
    }
    .ten-dang-nhap {
        margin: 4px 0 0 0;
        color: #6c757d;
        font-size: 14px;
    }
    .khung-profile-body {
        padding: 10px 20px 20px;
    }
    .dong-thong-tin {
        display: flex;
        padding: 14px 0;
        border-bottom: 1px solid #edf0f4;
    }
    .dong-thong-tin:last-child {
        border-bottom: none;
    }
    .nhan-thong-tin {
        width: 180px;
        font-weight: 600;
        color: #526477;
    }
    .gia-tri-thong-tin {
        flex: 1;
        color: #2c4057;
    }
    .nhan {
        display: inline-block;
        padding: 4px 8px;
        font-size: 12px;
        font-weight: 600;
        border-radius: 5px;
    }
    .nhan-quyen {
        background-color: #0dcaf0;
        color: #000000;
    }
    .nhan-xanh {
        background-color: #198754;
        color: #ffffff;
    }
    .nhan-do {
        background-color: #dc3545;
        color: #ffffff;
    }
    .hang-nut {
        display: flex;
        gap: 8px;
        padding: 0 20px 20px;
    }
    .nut {
        display: inline-block;
        padding: 8px 16px;
        font-size: 14px;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        cursor: pointer;
    }
    .nut-cap-nhat {
        background-color: #0d6efd;
        color: #ffffff;
    }
    .nut-cap-nhat:hover {
        background-color: #0b5ed7;
    }
</style>

<div class="main-content">
    <?php include __DIR__ . '/../../layout/topbar.php'; ?>

    <div class="dashboard-heading">
        <h2>Trang Cá Nhân</h2>
        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Trang cá nhân</span>
        </div>
    </div>

    <?php
    $chu_cai = htmlspecialchars(mb_strtoupper(mb_substr($user['name'], 0, 1)));
    if ($group) {
        $nhom_quyen = htmlspecialchars($group['group_name']);
    } else {
        $nhom_quyen = 'Cấp ' . $user['user_level'];
    }
    if ($user['status'] == 1) {
        $trang_thai = "<span class = 'nhan nhan-xanh'>Hoạt động</span>";
    } else {
        $trang_thai = "<span class = 'nhan nhan-do'>Bị khóa</span>";
    }

    echo "
    <div class = 'khung-profile'>
        <div class = 'khung-profile-header'>
            <div class = 'anh-dai-dien'>$chu_cai</div>
            <div>
                <p class = 'ten-nguoi-dung'>" . htmlspecialchars($user['name']) . "</p>
                <p class = 'ten-dang-nhap'>@" . htmlspecialchars($user['username']) . "</p>
            </div>
        </div>

        <div class = 'khung-profile-body'>
            <div class = 'dong-thong-tin'>
                <div class = 'nhan-thong-tin'>Mã người dùng</div>
                <div class = 'gia-tri-thong-tin'>{$user['id']}</div>
            </div>
            <div class = 'dong-thong-tin'>
                <div class = 'nhan-thong-tin'>Họ và tên</div>
                <div class = 'gia-tri-thong-tin'>" . htmlspecialchars($user['name']) . "</div>
            </div>
            <div class = 'dong-thong-tin'>
                <div class = 'nhan-thong-tin'>Tên đăng nhập</div>
                <div class = 'gia-tri-thong-tin'>" . htmlspecialchars($user['username']) . "</div>
            </div>
            <div class = 'dong-thong-tin'>
                <div class = 'nhan-thong-tin'>Nhóm quyền</div>
                <div class = 'gia-tri-thong-tin'><span class = 'nhan nhan-quyen'>$nhom_quyen</span></div>
            </div>
            <div class = 'dong-thong-tin'>
                <div class = 'nhan-thong-tin'>Trạng thái</div>
                <div class = 'gia-tri-thong-tin'>$trang_thai</div>
            </div>
        </div>
    </div>";
    ?>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
