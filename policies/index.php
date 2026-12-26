<?php
$zq_active = 'policies';
require dirname(__DIR__) . '/includes/zq-boot.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Policies | Zuber Qureshi</title>
  <meta name="description" content="App policies hosted by Zuber Qureshi, including Iman Plus privacy policy and account deletion instructions.">
  <link rel="canonical" href="https://zuberqureshi.com/policies/">
  <link href="<?= htmlspecialchars(zq_asset('img/favicon.png'), ENT_QUOTES, 'UTF-8') ?>" rel="icon">
  <meta property="og:title" content="Policies | Zuber Qureshi">
  <meta property="og:description" content="Privacy and account deletion policies for published apps.">
  <meta property="og:url" content="https://zuberqureshi.com/policies/">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="<?= htmlspecialchars(zq_asset('vendor/bootstrap-icons/bootstrap-icons.css'), ENT_QUOTES, 'UTF-8') ?>" rel="stylesheet">
  <link href="<?= htmlspecialchars(zq_asset('css/zq-site.css'), ENT_QUOTES, 'UTF-8') ?>" rel="stylesheet">
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-DNRNXRES2Q"></script>
  <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','G-DNRNXRES2Q');</script>
</head>
<body>
<?php require ZQ_INCLUDES . '/nav.php'; ?>

<main>
  <section class="page-hero-simple">
    <div class="container">
      <p class="eyebrow">Legal</p>
      <h1>App policies</h1>
      <p class="lead">Privacy policies and account deletion instructions for apps published under this portfolio.</p>
    </div>
  </section>

  <section class="section" style="padding-top:0">
    <div class="container">
      <article class="policy-app-card reveal">
        <div>
          <p class="eyebrow">Mobile app</p>
          <h2>Iman Plus</h2>
          <p>Islamic app for daily spiritual growth. Review how Iman Plus collects and uses data, and how to request account deletion.</p>
        </div>
        <div class="btn-row">
          <a class="btn btn-primary" href="<?= htmlspecialchars(zq_url('policies/iman-plus/'), ENT_QUOTES, 'UTF-8') ?>">Privacy Policy</a>
          <a class="btn btn-secondary" href="<?= htmlspecialchars(zq_url('policies/iman-plus/delete-account/'), ENT_QUOTES, 'UTF-8') ?>">Delete Account</a>
        </div>
      </article>
    </div>
  </section>
</main>
<?php require ZQ_INCLUDES . '/footer.php'; ?>
</body>
</html>
