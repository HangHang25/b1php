<?php
require_once __DIR__ . '/functions.php';

$a = isset($_POST['a']) ? floatval($_POST['a']) : 0;
$b = isset($_POST['b']) ? floatval($_POST['b']) : 0;
$op = $_POST['op'] ?? 'cong';

$opText = ['cong' => 'Cộng', 'tru' => 'Trừ', 'nhan' => 'Nhân', 'chia' => 'Chia'][$op] ?? 'Cộng';

switch ($op) {
    case 'tru': $kq = hieu($a, $b); break;
    case 'nhan': $kq = tich($a, $b); break;
    case 'chia': $kq = thuong($a, $b); break;
    default: $kq = tong($a, $b);
}

$n_raw = $_POST['n'] ?? '';
$n = ($n_raw === '' ? intval($a) : intval($n_raw));
$doPrime = isset($_POST['check_prime']);
$doEven = isset($_POST['check_even']);

$isPrime = $doPrime ? laSoNguyenTo($n) : null;
$isEven = $doEven ? laSoChan($n) : null;
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Kết quả BT3</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<header class="header">
  <div class="container">
    <h1>Kết quả phép tính (BT3)</h1>
    <nav class="nav">
      <a href="index.php">← Quay lại trang trước</a>
      <a href="../index.php">Trang tổng</a>
    </nav>
  </div>
</header>
<main class="container">
  <div class="card">
    <h2>Phép tính trên hai số</h2>
    <p>Số 1: <strong><?php echo $a; ?></strong></p>
    <p>Số 2: <strong><?php echo $b; ?></strong></p>
    <p>Chọn phép tính: <strong><?php echo $opText; ?></strong></p>
    <p>Kết quả: <strong><?php echo $kq; ?></strong></p>
  </div>

  <div class="card" style="margin-top:12px;">
    <h2>Kiểm tra số</h2>
    <p>Số kiểm tra: <strong><?php echo $n; ?></strong></p>
    <?php if ($doPrime): ?>
      <p>Nguyên tố: <strong><?php echo $isPrime ? 'Đúng' : 'Không'; ?></strong></p>
    <?php endif; ?>
    <?php if ($doEven): ?>
      <p>Chẵn: <strong><?php echo $isEven ? 'Đúng' : 'Không'; ?></strong></p>
    <?php endif; ?>
  </div>
</main>
</body>
</html>
