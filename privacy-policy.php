<?php
require_once __DIR__ . '/includes/bootstrap.php';

$meta = page_meta('privacy');
$nav = '';
$crumbs = [['Home', '/'], ['Privacy policy', null]];
$schema = [breadcrumb_schema($crumbs)];
$updated = '10 December 2026';

include INC . '/header.php';
partial('page-hero', ['crumbs' => $crumbs, 'eyebrow' => 'Legal', 'title' => 'Privacy policy', 'intro' => 'Last updated: ' . $updated, 'actions' => false]);
?>
<section class="bg-white py-16 lg:py-20">
  <div class="wrap">
    <article class="prose-doc">
      <p>This policy explains what information <?= e($B['name']) ?> (“we”, “us”) collects when you use this website or contact us, and how we use it. We collect only what we need to respond to you and to carry out your TV repair.</p>

      <h2>Information we collect</h2>
      <ul>
        <li><strong>Enquiry form:</strong> your name, phone number, TV brand, the problem you select and any message you write. The form does not send anything by itself: it opens WhatsApp with these details filled in, and they reach us only when you press send.</li>
        <li><strong>Phone calls and WhatsApp:</strong> your phone number and the details you share with us, which may include photos or videos of your TV and your address for the visit.</li>
      </ul>
      <p>We do not ask for payment card details on this website, and we do not use advertising or analytics tracking cookies.</p>

      <h2>Cookies</h2>
      <p>This website does not set cookies.</p>

      <h2>How we use your information</h2>
      <ul>
        <li>To reply to your enquiry and arrange a repair, installation or wall-mounting visit.</li>
        <li>To contact you about the repair, its cost and its progress.</li>
        <li>To keep basic records of the work we have done for you.</li>
        <li>To protect the website and our business from spam and fraud.</li>
      </ul>
      <p>We do not sell, rent or trade your personal information.</p>

      <h2>Third-party services</h2>
      <ul>
        <li><strong>WhatsApp:</strong> if you message us on WhatsApp, including through the enquiry form, your messages are handled under WhatsApp's own privacy policy.</li>
        <li><strong>Google Maps:</strong> our contact and service-area pages show an embedded Google map. When it loads, Google may collect data under its own privacy policy.</li>
      </ul>

      <h2>Your TV and your data</h2>
      <p>Smart TVs can store app accounts and other personal data. Our technicians do not access your accounts or personal content except where needed for the repair you asked for, such as signing in to apps with you during setup. Where possible, sign out of accounts before a repair.</p>

      <h2>How long we keep information</h2>
      <p>We keep enquiry and repair records only as long as needed to provide the service, deal with any follow-up questions and meet legal or accounting requirements.</p>

      <h2>Your choices</h2>
      <p>You can ask us what information we hold about you, ask us to correct it, or ask us to delete it where we are not required to keep it. Contact us using the details below.</p>

      <h2>Contact</h2>
      <p><?= e($B['name']) ?><br><?= e(full_address()) ?><br>Phone: <a href="<?= e(tel_link()) ?>"><?= e($B['phone_display']) ?></a><br>Email: <a href="mailto:<?= e($B['email']) ?>"><?= e($B['email']) ?></a></p>

      <h2>Changes to this policy</h2>
      <p>We may update this policy from time to time. The date at the top of this page shows when it was last changed.</p>
    </article>
  </div>
</section>
<?php include INC . '/footer.php'; ?>
