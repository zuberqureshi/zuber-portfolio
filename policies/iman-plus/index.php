<?php
$zq_active = 'policies';
require dirname(__DIR__, 2) . '/includes/zq-boot.php';
$zq_policy_email = 'zuber@husnex.com';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Privacy Policy | Iman Plus</title>
  <meta name="description" content="Privacy Policy for the Iman Plus mobile app. Learn what data we collect, how it is used, and how to request account deletion.">
  <link rel="canonical" href="https://zuberqureshi.com/policies/iman-plus/">
  <link href="<?= htmlspecialchars(zq_asset('img/favicon.png'), ENT_QUOTES, 'UTF-8') ?>" rel="icon">
  <meta property="og:title" content="Privacy Policy | Iman Plus">
  <meta property="og:url" content="https://zuberqureshi.com/policies/iman-plus/">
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
      <p class="eyebrow">Iman Plus · Policies</p>
      <h1>Privacy Policy</h1>
      <p class="lead">Last updated: 26 December 2026</p>
      <div class="btn-row" style="margin-top:1.1rem">
        <a class="btn btn-secondary" href="<?= htmlspecialchars(zq_url('policies/'), ENT_QUOTES, 'UTF-8') ?>">All policies</a>
        <a class="btn btn-primary" href="<?= htmlspecialchars(zq_url('policies/iman-plus/delete-account/'), ENT_QUOTES, 'UTF-8') ?>">Delete account</a>
      </div>
    </div>
  </section>

  <section class="section" style="padding-top:0">
    <div class="container">
      <article class="policy-doc">
        <p>Welcome to <strong>Iman Plus</strong> (“we,” “our,” or “us”). This Privacy Policy explains how we collect, use, disclose, and safeguard information when you use the Iman Plus mobile application.</p>
        <p>Please read this policy carefully. If you do not agree with it, please do not use the app.</p>

        <h2>1. Information we collect</h2>
        <h3>1.1 Information you provide</h3>
        <ul>
          <li><strong>Account registration:</strong> name, email address, and password.</li>
          <li><strong>Profile information:</strong> optional details such as profile picture, bio, and preferences.</li>
          <li><strong>Communications:</strong> messages you send us for support or feedback.</li>
          <li><strong>Payments:</strong> if you make a purchase, payment details are processed by third-party payment processors. We do not store full card numbers.</li>
        </ul>
        <h3>1.2 Information collected automatically</h3>
        <ul>
          <li><strong>Device information:</strong> device type, operating system, unique device identifiers, and mobile network information.</li>
          <li><strong>Usage information:</strong> features used, content viewed, search queries, and timestamps.</li>
          <li><strong>Location:</strong> approximate location, with your permission, to provide localized Islamic calendar and prayer time information.</li>
          <li><strong>Cookies and similar technologies:</strong> used where applicable to keep the service working and understand usage.</li>
        </ul>
        <h3>1.3 Information from third parties</h3>
        <ul>
          <li>Information from social platforms if you choose to connect an account.</li>
          <li>Analytics data from service providers that help us operate the app.</li>
        </ul>

        <h2>2. How we use information</h2>
        <ul>
          <li>To provide, maintain, and improve Iman Plus.</li>
          <li>To personalize Islamic content and app experience.</li>
          <li>To send service updates and respond to support requests.</li>
          <li>To analyze usage and improve reliability.</li>
          <li>To detect, prevent, and address technical issues, abuse, or fraud.</li>
          <li>To comply with applicable laws.</li>
          <li>With your consent, to send promotional messages. You can opt out at any time.</li>
        </ul>

        <h2>3. Data security</h2>
        <p>We use reasonable safeguards including encryption in transit, secure authentication, limited staff access, and regular updates. No method of transmission or storage is 100% secure, so we cannot guarantee absolute security.</p>

        <h2>4. Information sharing</h2>
        <p>We do not sell your personal information. We may share data only:</p>
        <ul>
          <li>With service providers who help operate the app, such as hosting, analytics, and payments.</li>
          <li>When required by law or to protect legal rights.</li>
          <li>With your explicit consent.</li>
          <li>As part of a merger, acquisition, or sale of assets.</li>
        </ul>

        <h2>5. Your rights and choices</h2>
        <ul>
          <li>You can access and update account information in the app settings.</li>
          <li>You can request a copy of your data.</li>
          <li>You can opt out of marketing messages.</li>
          <li>You can disable location and other permissions in device settings.</li>
          <li>You can request deletion of your account and associated personal data.</li>
        </ul>
        <p>To request deletion, email <a href="mailto:<?= htmlspecialchars($zq_policy_email, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($zq_policy_email, ENT_QUOTES, 'UTF-8') ?></a> or follow the <a href="<?= htmlspecialchars(zq_url('policies/iman-plus/delete-account/'), ENT_QUOTES, 'UTF-8') ?>">account deletion instructions</a>. We process deletion requests within 30 days, subject to legal obligations.</p>

        <h2>6. Children’s privacy</h2>
        <p>Iman Plus is not intended for children under 13. We do not knowingly collect personal information from children under 13. If we learn that we have done so, we will delete that information. Parents or guardians may contact us at <a href="mailto:<?= htmlspecialchars($zq_policy_email, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($zq_policy_email, ENT_QUOTES, 'UTF-8') ?></a>.</p>

        <h2>7. Data retention</h2>
        <p>We keep personal information only as long as needed to provide the service and meet legal, security, or operational requirements. After a deletion request, some records may be retained where the law requires it.</p>

        <h2>8. International transfers</h2>
        <p>Your information may be stored or processed in countries other than your own. By using Iman Plus, you consent to that transfer where permitted by law.</p>

        <h2>9. Third-party links</h2>
        <p>The app may link to third-party websites or services. We are not responsible for their privacy practices.</p>

        <h2>10. Changes to this policy</h2>
        <p>We may update this Privacy Policy from time to time. The “Last updated” date at the top of this page will change when we do. Continued use of Iman Plus after an update means you accept the revised policy.</p>

        <h2>11. Regional privacy rights</h2>
        <h3>EU / UK users</h3>
        <p>You may have rights to access, rectify, erase, restrict, or port your data, and to object to certain processing.</p>
        <h3>California users</h3>
        <p>You may have rights to know, delete, and opt out of sale of personal information. We do not sell personal information.</p>

        <h2>12. Contact us</h2>
        <ul>
          <li><strong>App:</strong> Iman Plus</li>
          <li><strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($zq_policy_email, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($zq_policy_email, ENT_QUOTES, 'UTF-8') ?></a></li>
          <li><strong>Account deletion:</strong> <a href="<?= htmlspecialchars(zq_url('policies/iman-plus/delete-account/'), ENT_QUOTES, 'UTF-8') ?>">https://zuberqureshi.com/policies/iman-plus/delete-account/</a></li>
        </ul>
      </article>
    </div>
  </section>
</main>
<?php require ZQ_INCLUDES . '/footer.php'; ?>
</body>
</html>
