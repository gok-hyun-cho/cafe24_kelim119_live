<?php

declare(strict_types=1);

require_once __DIR__ . '/_common.php';

if (admin_is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if (admin_login($username, $password)) {
        header('Location: index.php');
        exit;
    }

    $error = '아이디 또는 비밀번호가 올바르지 않습니다.';
}
?>
<!doctype html>
<html lang="ko">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow,noarchive">
  <title>관리자 로그인</title>
  <style>
    body { font-family: "Segoe UI", "Malgun Gothic", sans-serif; background: #0b1324; color: #e9f2ff; margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 16px; }
    .shell { width: min(520px, 96vw); }
    .orbit-preview {
      height: 130px;
      border-radius: 16px;
      border: 1px solid rgba(125, 181, 255, .25);
      background: radial-gradient(circle at 20% 30%, rgba(109, 169, 255, .24), transparent 30%), linear-gradient(180deg, #0f2345, #0b1a33);
      margin-bottom: 12px;
      position: relative;
      overflow: hidden;
    }
    .orbit-preview::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image:
        radial-gradient(1px 1px at 8% 16%, rgba(255,255,255,.72), transparent),
        radial-gradient(1px 1px at 36% 72%, rgba(206,232,255,.7), transparent),
        radial-gradient(1px 1px at 66% 28%, rgba(255,255,255,.6), transparent),
        radial-gradient(1px 1px at 88% 64%, rgba(171,214,255,.68), transparent);
    }
    .planet { position: absolute; left: 34px; top: 36px; width: 54px; height: 54px; border-radius: 50%; background: radial-gradient(circle at 35% 28%, #8fd6ff 0%, #3c78d6 42%, #223f78 100%); }
    .orbit { position: absolute; left: 18px; top: 18px; width: 92px; height: 92px; border-radius: 50%; border: 1px solid rgba(152, 208, 255, .34); transform: rotateX(60deg); animation: orbitRotate 10s linear infinite; }
    .satellite { position: absolute; top: -8px; left: 40px; width: 14px; height: 14px; border-radius: 4px; background: linear-gradient(180deg, #e8f4ff, #79abf7); }
    .satellite::before, .satellite::after { content: ""; position: absolute; top: 3px; width: 10px; height: 7px; background: linear-gradient(180deg, #5ba0ff, #214c8e); border-radius: 2px; }
    .satellite::before { left: -11px; }
    .satellite::after { right: -11px; }
    .preview-text { position: absolute; right: 14px; top: 14px; color: #d9ecff; font-size: 12px; letter-spacing: .05em; }
    .card { width: 100%; background: rgba(16, 29, 54, .92); border: 1px solid rgba(125, 181, 255, .25); border-radius: 16px; padding: 24px; box-shadow: 0 20px 45px rgba(0,0,0,.35); box-sizing: border-box; }
    h1 { margin: 0 0 14px; font-size: 24px; }
    p { margin: 0 0 18px; color: #b7c9e7; font-size: 14px; line-height: 1.6; }
    label { display: block; font-size: 13px; margin-bottom: 6px; color: #cfe2ff; }
    input { width: 100%; min-height: 42px; border-radius: 10px; border: 1px solid rgba(127, 183, 255, .32); background: rgba(255,255,255,.06); color: #fff; padding: 0 12px; margin-bottom: 14px; }
    button { width: 100%; min-height: 44px; border: 0; border-radius: 10px; background: linear-gradient(135deg,#65b2ff,#2f84ff); color: #fff; font-weight: 700; cursor: pointer; }
    .error { margin-bottom: 12px; color: #ffb8b8; font-size: 13px; }
    .hint { margin-top: 12px; font-size: 12px; color: #9bb3d6; }
    @keyframes orbitRotate { from { transform: rotateX(60deg) rotateZ(0deg); } to { transform: rotateX(60deg) rotateZ(360deg); } }
  </style>
</head>
<body>
  <div class="shell">
    <section class="orbit-preview" aria-hidden="true">
      <div class="planet"></div>
      <div class="orbit"><span class="satellite"></span></div>
      <div class="preview-text">SPACE TRAVEL PREVIEW</div>
    </section>
    <form class="card" method="post" action="login.php">
      <h1>관리자 로그인</h1>
      <p>관리자만 사이트 문구와 사진을 수정할 수 있습니다.</p>
      <?php if ($error !== ''): ?>
        <div class="error"><?= e($error) ?></div>
      <?php endif; ?>
      <label for="username">아이디</label>
      <input id="username" name="username" type="text" autocomplete="username" required>
      <label for="password">비밀번호</label>
      <input id="password" name="password" type="password" autocomplete="current-password" required>
      <button type="submit">로그인</button>
      <div class="hint">보안을 위해 관리자 자격 증명은 외부에 공유하지 마세요.</div>
    </form>
  </div>
</body>
</html>
