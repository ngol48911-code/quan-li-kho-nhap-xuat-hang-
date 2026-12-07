<?php
include_once __DIR__ . '/../../includes/load.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = isset($_POST['name']) ? mysqli_real_escape_string($con, trim($_POST['name'])) : '';

    if (empty($name)) {
        $errors[] = "Vui lòng nhập tên danh mục.";
    } else {
        $check_sql = "SELECT id FROM categories WHERE name = '{$name}' LIMIT 1";
        $check_data = mysqli_query($con, $check_sql);

        if (mysqli_num_rows($check_data) > 0) {
            $errors[] = "Tên danh mục này đã tồn tại.";
        }
    }

    if (empty($errors)) {
        $sql = "INSERT INTO categories (name) VALUES ('{$name}')";

        if (mysqli_query($con, $sql)) {
            header("Location: index.php");
            exit();
        } else {
            $errors[] = "Lỗi: " . mysqli_error($con);
        }
    }
}

include_once __DIR__ . '/../../layout/header.php';
?>

    <style>
        .form-container {
            max-width: 500px;
            margin: 30px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #fff;
            font-family: Arial, sans-serif;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        /* Đã đổi sang màu xanh nước biển */
        .btn-submit {
            padding: 10px 15px;
            background-color: #007bff; /* Mã màu xanh nước biển */
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #0056b3; /* Màu đậm hơn khi rê chuột vào */
        }

        .btn-back {
            display: inline-block;
            padding: 10px 15px;
            background-color: #f1f1f1;
            color: #333;
            text-decoration: none;
            border-radius: 4px;
            margin-left: 10px;
        }
        .error-list {
            color: red;
            margin-bottom: 15px;
            padding-left: 20px;
        }
    </style>

    <div class="form-container">
        <h3>Thêm Danh mục mới</h3>

        <?php if (!empty($errors)): ?>
            <ul class="error-list">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Tên danh mục <span style="color:red;">*</span></label>
                <input type="text"
                       name="name"
                       id="name"
                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                       required>
            </div>

            <div>
                <button type="submit" class="btn-submit">Lưu lại</button>
                <a href="index.php" class="btn-back">Quay lại</a>
            </div>
        </form>
    </div>

<?php include_once __DIR__ . '/../../layout/footer.php'; ?>