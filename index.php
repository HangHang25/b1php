<?php
require_once __DIR__ . '/functions.php';

$default = '5, 2, 9, 1, 7, 3';
$input = isset($_POST['arr']) ? $_POST['arr'] : $default;
$arr = parseInputArray($input);
$search = isset($_POST['search']) ? floatval($_POST['search']) : 7;

$max = arr_max($arr);
$min = arr_min($arr);
$sum = arr_sum2($arr);
$sorted = arr_sort_asc($arr);
$hasSearch = arr_contains($arr, $search);
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>BT4 - Các hàm xử lý mảng</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<header class="header">
  <div class="container">
    <h1>BT4 - Các hàm xử lý mảng</h1>
    <nav class="nav"><a href="../index.php">← Về trang tổng</a></nav>
  </div>
</header>
<main class="container">
  <div class="card">
    <form method="post">
      <label>Mảng (nhập số, cách nhau bởi dấu phẩy hoặc khoảng trắng):</label>
      <input type="text" name="arr" value="<?php echo htmlspecialchars($input); ?>">

      <label>Giá trị cần kiểm tra thuộc mảng:</label>
      <input type="number" name="search" step="any" value="<?php echo htmlspecialchars($search); ?>">

      <button type="submit">Xử lý mảng</button>
    </form>
  </div>

  <div class="card" style="margin-top:12px;">
    <h2>Array Functions</h2>
    <p><strong>Mảng ban đầu:</strong> <?php echo join_array($arr); ?></p>
    <p>Giá trị <strong>lớn nhất</strong> trong mảng: <strong><?php echo ($max !== null ? $max : '—'); ?></strong></p>
    <p>Giá trị <strong>nhỏ nhất</strong> trong mảng: <strong><?php echo ($min !== null ? $min : '—'); ?></strong></p>
    <p><strong>Tổng</strong> các phần tử trong mảng: <strong><?php echo $sum; ?></strong></p>
    <p><strong>Mảng sau khi sắp xếp</strong> (tăng dần): <strong><?php echo join_array($sorted); ?></strong></p>
    <p><strong><?php echo $search; ?></strong> <?php echo $hasSearch ? 'có' : 'không'; ?> trong mảng</p>
    <p class="alert">CSS đang dùng ở file riêng: <code>/assets/style.css</code></p>
  </div>
</main>
</body>
</html>
