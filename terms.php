<?php
require_once __DIR__ . '/includes/bootstrap.php';

$meta = page_meta('terms');
$nav = '';
$crumbs = [['Home', '/'], ['Terms and conditions', null]];
$schema = [breadcrumb_schema($crumbs)];
$updated = '10 December 2026';
$warranty = claim('warranty');

include INC . '/header.php';
partial('page-hero', ['crumbs' => $crumbs, 'eyebrow' => 'Legal', 'title' => 'Terms and conditions', 'intro' => 'Last updated: ' . $updated, 'actions' => false]);
?>
<section class="bg-white py-16 lg:py-20">
  <div class="wrap">
    <article class="prose-doc">
      <p>These terms apply to the TV repair, installation and wall-mounting services provided by <?= e($B['name']) ?> (“we”, “us”) and to the use of this website. By booking a service with us you agree to them.</p>

      <h2>1. Bookings and visits</h2>
      <p>You can book by phone, WhatsApp or the enquiry form. Visit times are agreed with you and depend on technician availability. Please make sure an adult is present during the visit and that the TV is accessible.</p>

      <h2>2. Diagnosis and estimates</h2>
      <p>Our technician will inspect the TV, explain the fault and give you an estimate before starting any repair. No repair work is carried out without your approval. If there is a visiting or inspection charge, we will tell you about it when you book.</p>
      <p>Some faults only become visible once a repair is under way. If the cost needs to change, we will stop and ask you before continuing.</p>

      <h2>3. Parts</h2>
      <p>We will tell you which part is needed and its cost. Availability of parts varies by brand and model, and some older models may have no parts available. Replaced parts can be returned to you on request, unless they must be exchanged with the supplier.</p>

      <h2>4. Workshop repairs</h2>
      <p>Most repairs are done at your home. If a repair needs workshop equipment, we will explain why and agree the arrangements with you before moving the TV.</p>

      <h2>5. Payment</h2>
      <p>Payment is due when the agreed work is completed and the TV has been tested in front of you, unless another arrangement has been agreed in advance.</p>

      <?php if ($warranty): ?>
      <h2>6. Warranty</h2>
      <p>Repairs are covered by a <?= e($warranty['value'] . ' ' . $warranty['text']) ?>, for the fault that was repaired. The warranty does not cover physical damage, liquid damage, power surges, tampering or repairs by anyone else after our visit.</p>
      <?php endif; ?>

      <h2><?= $warranty ? '7' : '6' ?>. Limitations</h2>
      <ul>
        <li>We are an independent repair service and are not an authorised service centre of any TV brand. Opening a TV that is still under the manufacturer's warranty may affect that warranty; please check before booking.</li>
        <li>We are not responsible for pre-existing damage, faults unrelated to the work we carried out, or data and settings stored on smart TVs.</li>
        <li>For wall mounting, you are responsible for telling us about hidden pipes or wiring in the wall that you know of.</li>
      </ul>

      <h2><?= $warranty ? '8' : '7' ?>. Uncollected items</h2>
      <p>If a TV is taken to our workshop, please collect it within a reasonable time after we tell you it is ready. We will contact you before taking any further steps about uncollected items.</p>

      <h2><?= $warranty ? '9' : '8' ?>. Website use</h2>
      <p>The information on this website is general guidance about common TV faults. It is not a diagnosis of your TV. Brand names and logos belong to their respective owners and are shown only to indicate the brands we repair.</p>

      <h2><?= $warranty ? '10' : '9' ?>. Governing law</h2>
      <p>These terms are governed by the laws of India.</p>

      <h2>Contact</h2>
      <p><?= e($B['name']) ?>, <?= e(full_address()) ?>. Phone <a href="<?= e(tel_link()) ?>"><?= e($B['phone_display']) ?></a>, email <a href="mailto:<?= e($B['email']) ?>"><?= e($B['email']) ?></a>.</p>
    </article>
  </div>
</section>
<?php include INC . '/footer.php'; ?>
