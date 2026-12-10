<?php
include_once __DIR__ . '/../../includes/load.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: /quan-li-kho-nhap-xuat-hang-/index.php");
    exit();
}

//SELECT (READ)
//Bước 1: Lấy chuỗi tìm kiếm ($con đã được tạo trong load.php)
if(isset($_GET['q'])){
    $q = trim($_GET['q']);
}else{
    $q = "";
}
//Bước 2: Tạo truy vấn và thực hiện truy vấn
$sql = "SELECT * FROM categories WHERE name LIKE '%$q%' ORDER BY id ASC";
$result = mysqli_query($con,$sql);
?>

<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php include __DIR__ . '/../../layout/sidebar.php'; ?>

<style>
    .khung-card {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }
    .khung-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        border-bottom: 1px solid #dee2e6;
    }
    .khung-header h5 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
    }
    .khung-tim-kiem {
        padding: 12px 20px;
        border-bottom: 1px solid #dee2e6;
    }
    .o-nhap {
        padding: 6px 12px;
        font-size: 14px;
        border: 1px solid #ced4da;
        border-radius: 6px;
    }
    .bang-du-lieu {
        width: 100%;
        border-collapse: collapse;
    }
    .bang-du-lieu th,
    .bang-du-lieu td {
        border: 1px solid #dee2e6;
        padding: 10px 12px;
    }
    .bang-du-lieu thead th {
        background-color: #f8f9fa;
        text-align: center;
    }
    .can-giua {
        text-align: center;
    }
    .nut {
        display: inline-block;
        padding: 5px 10px;
        font-size: 13px;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        cursor: pointer;
    }
    .nut-them { background-color: #0d6efd; color: #ffffff; }
    .nut-tim  { background-color: #6c757d; color: #ffffff; }
    .nut-sua  { background-color: #ffc107; color: #000000; }
    .nut-xoa  { background-color: #dc3545; color: #ffffff; }
</style>

<div class="main-content">
    <?php include __DIR__ . '/../../layout/topbar.php'; ?>

    <div class="dashboard-heading">
        <h2>Quản Lý Danh Mục</h2>
        <div class="breadcrumb">
            <span>Trang chủ</span>
            <span>/</span>
            <span>Danh mục sản phẩm</span>
        </div>
    </div>

    <div class="khung-card">
        <div class="khung-header">
            <h5>DANH SÁCH DANH MỤC</h5>
            <a href="/quan-li-kho-nhap-xuat-hang-/index.php?page=add_category" class="nut nut-them">+ Thêm danh mục</a>
        </div>

        <div class="khung-tim-kiem">
            <form action = '/quan-li-kho-nhap-xuat-hang-/index.php' method = 'GET'>
                <input type = 'hidden' name = 'page' value = 'categories'>
                Tìm kiếm: <input type = text name = 'q' class = 'o-nhap' value = '<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>'>
                <input type = submit value = 'Tìm' class = 'nut nut-tim'>
            </form>
        </div>

        <?php
        //Bước 3: Xử lý kết quả trả về
        echo "<table class = 'bang-du-lieu'>
              <thead>
              <tr><th style = 'width: 60px;'>#</th><th>Tên danh mục</th><th style = 'width: 160px;'>Tùy chỉnh</th></tr>
              </thead>
              <tbody>";
        $i = 1;
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_array($result)){
                echo "<tr>
                      <td class = 'can-giua'>$i</td>
                      <td>{$row['name']}</td>
                      <td class = 'can-giua'>
                          <a href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=edit_category&id={$row['id']}' class = 'nut nut-sua'>Sửa</a>
                          <a href = '/quan-li-kho-nhap-xuat-hang-/index.php?page=delete_category&id={$row['id']}' class = 'nut nut-xoa' onclick = \"return confirm('Bạn có chắc chắn muốn xoá không?');\">Xoá</a>
                      </td>
                      </tr>";
                $i++;
            }
        }else{
            echo "<tr><td colspan = '3' class = 'can-giua'>Chưa có danh mục nào.</td></tr>";
        }
        echo "</tbody></table>";
        //Bước 4: Xoá các biến có liên quan
        unset($sql, $i);
        ?>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
