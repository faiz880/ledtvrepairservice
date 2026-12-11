<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once INC . '/enquiry.php';

// Static page: the form is validated in the browser and opens WhatsApp with the enquiry filled in
// (no server, email account or database needed). Prefill from ?brand=&problem=&area= is done in main.js.
$old = ['name' => '', 'phone' => '', 'brand' => '', 'problem' => '', 'message' => ''];

$meta = page_meta('contact');
$nav = 'contact';
$crumbs = [['Home', '/'], ['Contact', null]];
$schema = [
    business_schema(),
    breadcrumb_schema($crumbs),
    ['@type' => 'ContactPage', 'url' => site_url('/contact'), 'name' => $meta['title'], 'about' => ['@id' => site_url('/#business')]],
];

$fieldErr = fn(string $f): string => '<p class="field-error" id="err-' . e($f) . '" data-error-for="' . e($f) . '" hidden></p>';
$inv = fn(string $f): string => '';

include INC . '/header.php';
partial('page-hero', [
    'crumbs' => $crumbs,
    'eyebrow' => 'Contact us',
    'title' => 'Book a <span class="hl">TV repair</span>',
    'intro' => 'Call or WhatsApp for the quickest response, or send the form below with your TV brand and problem and we will get back to you.',
    'actions' => false,
]);
?>

<section class="bg-paper py-16 lg:py-24">
  <div class="wrap grid gap-10 lg:grid-cols-[380px_1fr] lg:gap-14">
    <!-- contact details -->
    <div class="space-y-4">
      <a href="<?= e(tel_link()) ?>" class="group flex items-center gap-4 rounded-xl bg-ink-900 p-6 text-white shadow-lift transition hover:bg-ink-800">
        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-signal"><?= icon('phone', 'h-6 w-6') ?></span>
        <span><span class="block label text-ink-400">Call us</span><span class="block font-display text-xl font-bold"><?= e($B['phone_display']) ?></span></span>
      </a>
      <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" class="group flex items-center gap-4 rounded-xl bg-white p-6 shadow-card ring-1 ring-ink-100 transition hover:ring-[#1FAF5A]">
        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-[#1FAF5A] text-white"><?= icon('whatsapp', 'h-6 w-6') ?></span>
        <span><span class="block label text-ink-500">WhatsApp</span><span class="block font-semibold text-ink-950">Send photos or a video of the fault</span></span>
      </a>
      <div class="rounded-xl bg-white p-6 shadow-card ring-1 ring-ink-100">
        <dl class="space-y-5 text-[0.9375rem]">
          <div class="flex gap-3"><?= icon('pin', 'mt-0.5 h-5 w-5 shrink-0 text-signal') ?><div><dt class="font-semibold text-ink-950">Shop address</dt><dd class="mt-0.5 text-ink-600"><?= e(full_address()) ?></dd><dd class="mt-2"><a href="<?= e($B['map_link']) ?>" target="_blank" rel="noopener" class="text-sm font-semibold text-signal-700 underline underline-offset-2">Get directions</a></dd></div></div>
          <div class="flex gap-3"><?= icon('clock', 'mt-0.5 h-5 w-5 shrink-0 text-signal') ?><div><dt class="font-semibold text-ink-950">Opening hours</dt><dd class="mt-0.5 text-ink-600"><?= e($B['hours_display']) ?></dd></div></div>
          <div class="flex gap-3"><?= icon('mail', 'mt-0.5 h-5 w-5 shrink-0 text-signal') ?><div><dt class="font-semibold text-ink-950">Email</dt><dd class="mt-0.5"><a href="mailto:<?= e($B['email']) ?>" class="break-all text-ink-600 hover:text-ink-950"><?= e($B['email']) ?></a></dd></div></div>
        </dl>
      </div>
    </div>

    <!-- form -->
    <div id="enquiry" class="scroll-mt-32 rounded-xl bg-white p-6 shadow-card ring-1 ring-ink-100 sm:p-10">
      <div class="flex-col items-start py-6" role="status" data-form-sent hidden>
        <span class="grid h-14 w-14 place-items-center rounded-full bg-[#1FAF5A]/15 text-[#1FAF5A]"><?= icon('whatsapp', 'h-7 w-7') ?></span>
        <h2 class="h-md mt-6">Your enquiry is ready in WhatsApp.</h2>
        <p class="mt-3 max-w-lg text-ink-600">Press <strong>send</strong> in WhatsApp and we will reply as soon as we can. If WhatsApp did not open, call us on <a href="<?= e(tel_link()) ?>" class="font-semibold text-ink-950 underline underline-offset-2"><?= e($B['phone_display']) ?></a>.</p>
        <a href="/contact" class="link-arrow mt-6">Send another enquiry <?= icon('arrow', 'h-4 w-4') ?></a>
      </div>
      <div data-form-box>
      <span class="chip">Repair enquiry</span>
      <h2 class="h-md mt-4">Send a repair enquiry</h2>
      <p class="mt-2 text-ink-600">Fields marked <span class="text-signal-700">*</span> are required.</p>

      <form action="https://wa.me/<?= e($B['whatsapp']) ?>" method="get" target="_blank" class="mt-8 grid gap-5 sm:grid-cols-2" novalidate data-validate data-wa-form data-wa="<?= e($B['whatsapp']) ?>">
        <div class="absolute -left-[9999px] h-px w-px overflow-hidden" aria-hidden="true">
          <label for="website">Leave this field empty</label>
          <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div>
          <label for="name" class="field-label">Your name <span class="text-signal-700">*</span></label>
          <input type="text" id="name" name="name" class="field" required maxlength="80" autocomplete="name" value="<?= e($old['name']) ?>" aria-describedby="err-name" <?= $inv('name') ?> data-msg-required="Please enter your name.">
          <?= $fieldErr('name') ?>
        </div>
        <div>
          <label for="phone" class="field-label">Phone number <span class="text-signal-700">*</span></label>
          <input type="tel" id="phone" name="phone" class="field" required maxlength="16" inputmode="tel" autocomplete="tel" placeholder="10-digit mobile number" value="<?= e($old['phone']) ?>" aria-describedby="err-phone" <?= $inv('phone') ?> data-msg-required="Please enter your phone number.">
          <?= $fieldErr('phone') ?>
        </div>
        <div>
          <label for="brand" class="field-label">TV brand <span class="text-signal-700">*</span></label>
          <select id="brand" name="brand" class="field" required aria-describedby="err-brand" <?= $inv('brand') ?> data-msg-required="Please choose your TV brand.">
            <option value="">Select brand</option>
            <?php foreach (enquiry_brands() as $br): ?><option <?= $old['brand'] === $br ? 'selected' : '' ?>><?= e($br) ?></option><?php endforeach; ?>
          </select>
          <?= $fieldErr('brand') ?>
        </div>
        <div>
          <label for="problem" class="field-label">TV problem <span class="text-signal-700">*</span></label>
          <select id="problem" name="problem" class="field" required aria-describedby="err-problem" <?= $inv('problem') ?> data-msg-required="Please choose the problem.">
            <option value="">Select problem</option>
            <?php foreach (ENQUIRY_PROBLEMS as $p): ?><option <?= $old['problem'] === $p ? 'selected' : '' ?>><?= e($p) ?></option><?php endforeach; ?>
          </select>
          <?= $fieldErr('problem') ?>
        </div>
        <div class="sm:col-span-2">
          <label for="message" class="field-label">Message <span class="font-normal text-ink-500">(optional)</span></label>
          <textarea id="message" name="message" rows="5" maxlength="1000" class="field" placeholder="Your area, TV size or model, and anything else that helps" aria-describedby="err-message" <?= $inv('message') ?>><?= e($old['message']) ?></textarea>
          <?= $fieldErr('message') ?>
        </div>
        <div class="flex flex-col gap-4 sm:col-span-2 sm:flex-row sm:items-center sm:justify-between">
          <p class="text-[13px] leading-relaxed text-ink-500">This opens WhatsApp with your details filled in, ready to send to us. See our <a href="/privacy-policy" class="underline underline-offset-2">privacy policy</a>.</p>
          <button type="submit" class="btn btn-wa shrink-0 !px-7"><?= icon('whatsapp') ?><span data-label>Send on WhatsApp</span></button>
        </div>
      </form>
      </div>
    </div>
  </div>
</section>

<?php if ($B['map_embed']): ?>
<section class="bg-white py-16 lg:py-20" aria-labelledby="map-title">
  <div class="wrap">
    <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
      <div><span class="chip">Visit us</span><h2 id="map-title" class="h-md mt-4">Find our shop</h2></div>
      <p class="text-ink-600"><?= e(full_address()) ?></p>
    </div>
    <div class="overflow-hidden rounded-xl bg-ink-100 shadow-card">
      <iframe src="<?= e($B['map_embed']) ?>" title="Map showing <?= e($B['name']) ?> in Gaur City Plaza" class="block h-[420px] w-full" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include INC . '/footer.php'; ?>
