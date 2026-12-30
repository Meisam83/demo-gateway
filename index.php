<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/db.php';

$error = '';
$success = isset($_GET['saved']) && $_GET['saved'] === '1';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        $error = 'درخواست نامعتبر است. صفحه را تازه‌سازی کنید.';
    } else {
        $name = trim((string)($_POST['payer_name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $amount = filter_var($_POST['amount'] ?? null, FILTER_VALIDATE_INT);
        $reference = trim((string)($_POST['reference'] ?? ''));
        if ($name === '' || mb_strlen($name) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !$amount || $amount < 1000 || $amount > 100000000
            || !preg_match('/^[A-Za-z0-9-]{4,40}$/', $reference)) {
            $error = 'اطلاعات واردشده معتبر نیست. مبلغ و مشخصات آزمایشی را بررسی کنید.';
        } else {
            $stmt = db()->prepare('INSERT INTO demo_transactions (payer_name,email,amount,reference,status,created_at) VALUES (?,?,?,?,?,NOW())');
            $status = 'TEST_ONLY';
            $stmt->bind_param('ssiss', $name, $email, $amount, $reference, $status);
            $stmt->execute();
            header('Location: index.php?saved=1');
            exit;
        }
    }
}
$_SESSION['csrf'] = bin2hex(random_bytes(32));
?>
<!doctype html>
<html lang="fa" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>درگاه آزمایشی پرداخت</title><link rel="stylesheet" href="style.css"></head>
<body><main class="wrap">
<div class="top"><div class="mark">ت</div><div><b>پرداخت آزمایشی</b><small>محیط شبیه‌سازی — تراکنش واقعی انجام نمی‌شود</small></div><span class="tag">TEST</span></div>
<section class="card"><div class="bankhead"><div class="shield">✓</div><div><h1>درگاه پرداخت آزمایشی</h1><p>نمونه مستقل برای آزمایش ذخیره‌سازی اطلاعات در هاست</p></div></div>
<div class="notice">این صفحه متعلق به بانک ملت یا هیچ بانک دیگری نیست. اطلاعات کارت، رمز، CVV2 و رمز پویا وارد نکنید.</div>
<?php if ($success): ?><div class="success">اطلاعات آزمایشی با موفقیت در دیتابیس ذخیره شد.</div><?php endif; ?>
<?php if ($error): ?><div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
<label>نام آزمایشی پرداخت‌کننده</label><input name="payer_name" maxlength="100" required placeholder="مثلاً کاربر تست">
<label>ایمیل آزمایشی</label><input type="email" name="email" maxlength="190" required placeholder="test@example.com">
<label>مبلغ (تومان)</label><input type="number" name="amount" min="1000" max="100000000" required placeholder="50000">
<label>شناسه سفارش آزمایشی</label><input name="reference" pattern="[A-Za-z0-9-]{4,40}" maxlength="40" required placeholder="TEST-1001">
<button type="submit">ثبت اطلاعات آزمایشی</button>
</form><p class="foot">هیچ پرداخت یا انتقال وجهی صورت نمی‌گیرد.</p></section>
<footer>Demo Gateway · نسخه آزمایشی</footer></main></body></html>
