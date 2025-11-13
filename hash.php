<?php
// password_hasher.php
// Simple single-page password hash generator + verifier using PASSWORD_DEFAULT

// Helper to escape output safely
function e($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

$inputPassword = $_POST['password'] ?? '';
$hashResult    = '';
$verifyHash    = $_POST['verify_hash'] ?? '';
$verifyResult  = null; // null = not checked, true/false = result

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['action']) && $_POST['action'] === 'generate') {
        if ($inputPassword === '') {
            $hashResult = 'Error: password empty.';
        } else {
            // Use PASSWORD_DEFAULT (current best-practice); PHP chooses a secure algorithm
            $hashResult = password_hash($inputPassword, PASSWORD_DEFAULT);
            if ($hashResult === false) {
                $hashResult = 'Error generating hash.';
            }
        }
    } elseif (!empty($_POST['action']) && $_POST['action'] === 'verify') {
        // Verify provided password against provided hash
        if ($inputPassword === '' || $verifyHash === '') {
            $verifyResult = false;
        } else {
            $verifyResult = password_verify($inputPassword, $verifyHash);
        }
    } elseif (!empty($_POST['action']) && $_POST['action'] === 'gen_random') {
        // Generate a random password and prefill the password field (handled client-side too)
        $inputPassword = bin2hex(random_bytes(8)); // 16 hex chars (~8 bytes)
        $hashResult = password_hash($inputPassword, PASSWORD_DEFAULT);
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>PHP Password Hash Generator</title>
<meta name="viewport" content="width=device-width,initial-scale=1" />
<style>
body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial;margin:24px;background:#f7f9fc}
.container{max-width:720px;margin:0 auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,.06)}
label{display:block;margin-top:12px;font-weight:600}
input[type=text], input[type=password], textarea{width:100%;padding:8px;border:1px solid #ddd;border-radius:6px;font-size:14px}
button{margin-top:12px;padding:10px 14px;border:0;border-radius:6px;background:#2563eb;color:#fff;cursor:pointer}
.small{font-size:13px;color:#555}
.result{background:#f3f4f6;padding:12px;border-radius:6px;margin-top:12px;word-break:break-all}
.success{color:green}
.fail{color:#b91c1c}
.row{display:flex;gap:8px}
.row > *{flex:1}
</style>
</head>
<body>
<div class="container">
  <h2>PHP Password Hash Generator (PASSWORD_DEFAULT)</h2>
  <p class="small">Type a password, click <strong>Generate Hash</strong>. Use <strong>Verify</strong> to test a password against an existing hash.</p>

  <form method="post" novalidate>
    <label for="password">Password</label>
    <input id="password" name="password" type="text" value="<?= e($inputPassword) ?>" autocomplete="new-password" />

    <div class="row">
      <button type="submit" name="action" value="generate">Generate Hash</button>
      <button type="submit" name="action" value="verify">Verify Against Hash</button>
      <button type="submit" name="action" value="gen_random">Generate Random Password</button>
    </div>

    <label for="verify_hash">Hash to verify (paste here)</label>
    <textarea id="verify_hash" name="verify_hash" rows="3"><?= e($verifyHash) ?></textarea>
  </form>

  <?php if ($hashResult): ?>
    <div class="result">
      <strong>Generated Hash (store this in DB):</strong>
      <div style="margin-top:8px"><?= e($hashResult) ?></div>
      <div class="small" style="margin-top:8px">Algorithm: <?= e(password_get_info($hashResult)['algoName'] ?? 'unknown') ?> — cost/info: <?= e(json_encode(password_get_info($hashResult)['options'] ?? [])) ?></div>
    </div>
  <?php endif; ?>

  <?php if ($verifyResult !== null): ?>
    <div class="result">
      <strong>Verify result:</strong>
      <div class="<?= $verifyResult ? 'success' : 'fail' ?>" style="margin-top:8px">
        <?= $verifyResult ? 'Password matches the hash ✅' : 'Password does NOT match the hash ❌' ?>
      </div>
    </div>
  <?php endif; ?>

  <hr />
  <p class="small">Notes:
    <ul>
      <li><strong>password_hash()</strong> automatically handles salts — <em>do not</em> supply your own salt.</li>
      <li><strong>PASSWORD_DEFAULT</strong> picks the PHP-recommended algorithm; it may change over time to stronger algorithms but stays backward_
