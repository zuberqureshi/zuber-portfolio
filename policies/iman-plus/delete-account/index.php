<?php
$zq_active = 'policies';
require dirname(__DIR__, 3) . '/includes/zq-boot.php';
$zq_policy_email = 'zuber@husnex.com';
$zq_delete_subject = 'Iman Plus Account Deletion Request';
$zq_mailto = 'mailto:' . $zq_policy_email . '?subject=' . rawurlencode($zq_delete_subject);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Account | Iman Plus</title>
  <meta name="description" content="How to request deletion of your Iman Plus account and personal data by emailing zuber@husnex.com.">
  <link rel="canonical" href="https://zuberqureshi.com/policies/iman-plus/delete-account/">
  <link href="<?= htmlspecialchars(zq_asset('img/favicon.png'), ENT_QUOTES, 'UTF-8') ?>" rel="icon">
  <meta property="og:title" content="Delete Account | Iman Plus">
  <meta property="og:url" content="https://zuberqureshi.com/policies/iman-plus/delete-account/">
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
      <p class="eyebrow">Iman Plus · User rights</p>
      <h1>Delete your account</h1>
      <p class="lead">You can request deletion of your Iman Plus account and associated personal data by email. Last updated: 26 December 2026.</p>
      <div class="btn-row" style="margin-top:1.1rem">
        <a class="btn btn-primary" href="<?= htmlspecialchars($zq_mailto, ENT_QUOTES, 'UTF-8') ?>">Email deletion request</a>
        <a class="btn btn-secondary" href="<?= htmlspecialchars(zq_url('policies/iman-plus/'), ENT_QUOTES, 'UTF-8') ?>">Privacy Policy</a>
      </div>
    </div>
  </section>

  <section class="section" style="padding-top:0">
    <div class="container">
      <article class="policy-doc">
        <p>This page explains how Iman Plus users can request deletion of their account and personal data. You do not need to reinstall the app to make this request.</p>

        <h2>1. How to request deletion</h2>
        <p>Send an email to <a href="<?= htmlspecialchars($zq_mailto, ENT_QUOTES, 'UTF-8') ?>"><strong><?= htmlspecialchars($zq_policy_email, ENT_QUOTES, 'UTF-8') ?></strong></a> with the subject line:</p>
        <p><strong>Iman Plus Account Deletion Request</strong></p>
        <p>Please include:</p>
        <ul>
          <li>Your full name</li>
          <li>The email address registered on your Iman Plus account</li>
          <li>Your phone number, if you added one in the app</li>
          <li>A short statement that you want your Iman Plus account and personal data deleted</li>
        </ul>

        <h2>2. Verification</h2>
        <p>To protect your account, we may ask you to confirm the request from the registered email address before we delete data.</p>

        <h2>3. What we delete</h2>
        <ul>
          <li>Account profile details such as name, email, and profile information</li>
          <li>App preferences and saved personal content linked to the account</li>
          <li>Support messages associated with the account, where deletion is feasible</li>
        </ul>

        <h2>4. What we may keep</h2>
        <p>We may retain limited records if required for legal compliance, fraud prevention, billing disputes, or security. Payment processors may keep transaction records under their own policies.</p>

        <h2>5. Timeline</h2>
        <ul>
          <li>We aim to acknowledge deletion requests within 7 business days.</li>
          <li>Account and personal data deletion is completed within 30 days after verification, unless the law requires a longer period.</li>
        </ul>

        <h2>6. After deletion</h2>
        <p>Once deletion is complete, you will lose access to the deleted account. This action cannot be undone. You may create a new account later if you wish to use Iman Plus again.</p>

        <h2>7. Contact</h2>
        <p>For deletion status or privacy questions, email <a href="mailto:<?= htmlspecialchars($zq_policy_email, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($zq_policy_email, ENT_QUOTES, 'UTF-8') ?></a>.</p>
        <p>Privacy Policy: <a href="<?= htmlspecialchars(zq_url('policies/iman-plus/'), ENT_QUOTES, 'UTF-8') ?>">https://zuberqureshi.com/policies/iman-plus/</a></p>
      </article>
    </div>
  </section>
</main>
<?php require ZQ_INCLUDES . '/footer.php'; ?>
</body>
</html>
