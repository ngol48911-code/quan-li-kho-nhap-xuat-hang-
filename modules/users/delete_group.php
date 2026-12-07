<?php
include '../../includes/load.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.php");
    exit();
}
if(isset($_GET['id'])){
    $id = (int)$_GET['id'];

}else{
    $id=0;
}
$sql_find = "SELECT * FROM user_groups WHERE id = $id";
$res_find = mysqli_query($con, $sql_find);
$group = mysqli_fetch_assoc($res_find);
if (!$group) {
    echo "<script>
    alert('Không tìm thấy nhóm cần xóa  ');
    window.location.href = 'groups.php';
    </script>";
     exit();
}
if ($group['group_level'] == 1) {
    echo "<script>
            alert('Không thể xóa nhóm Admin');
            window.location.href = 'groups.php';
          </script>";
    exit();
}
$level = (int)$group['group_level'];
$sql_check_user = "SELECT * FROM users WHERE user_level = $level";
$res_check_user = mysqli_query($con, $sql_check_user);
if (mysqli_num_rows($res_check_user) > 0) {
    echo "<script>
            alert('Không thể xóa vì đang có tài khoản thuộc nhóm này');
            window.location.href = 'groups.php';
          </script>";
    exit();
}
$sql_delete = "DELETE FROM user_groups WHERE id = $id";
if (mysqli_query($con, $sql_delete)){
    echo "<script>
    alert('Xóa nhóm người dùng thành công');
    window.location.href = 'groups.php';
    </script>";
}else{
    echo "<script>
    alert('Lỗi xóa: " . mysqli_error($con) . "');
    window.location.href = 'groups.php';
    </script>";
}
exit();
?>