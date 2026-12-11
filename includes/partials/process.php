<?php
/** Interactive 5-step repair process (tabs on desktop, stacked on mobile). Vars: $heading_tag (h2|h3) */
$steps = [
    ['Contact us', 'phone', 'Call or send a WhatsApp message with your area and the best time to visit. You can also use the enquiry form on our contact page.', 'Have your TV brand and model handy. The model number is on a sticker on the back of the TV.'],
    ['Explain the TV problem', 'chat', 'Tell us what the TV is doing: no picture, lines, no power, no sound, stuck on logo. A short video or photo on WhatsApp helps us bring the right tools and parts.', 'Try the torch test: shine a light close to a black screen. If you see a faint picture, mention it.'],
    ['Diagnosis & estimate', 'search', 'Our technician checks the TV at your home, finds the faulty section and explains it in plain language. You get the repair cost before any work starts.', 'Nothing is repaired or replaced until you say yes to the estimate.'],
    ['Repair', 'tool', 'With your approval we carry out the repair, at component level where possible, so you pay for fixing the fault rather than replacing whole boards.', 'If a repair needs workshop equipment, we tell you why before moving the TV.'],
    ['Testing & handover', 'check', 'We test picture, sound, inputs and smart features in front of you, refit the back cover and hand the TV back working.', 'Ask the technician anything you want to know about looking after the TV.'],
];
$ht = $heading_tag ?? 'h3';
?>
<div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)] lg:gap-16" data-process>
  <!-- step list -->
  <div class="relative" role="tablist" aria-label="Repair process steps" aria-orientation="vertical">
    <span class="absolute bottom-6 left-[23px] top-6 w-px bg-ink-200" aria-hidden="true"></span>
    <span class="absolute left-[23px] top-6 w-px origin-top bg-signal" style="height:calc(100% - 48px);transform:scaleY(0)" aria-hidden="true" data-process-line></span>
    <?php foreach ($steps as $i => [$title, $ic, $text, $tip]): ?>
    <button type="button" role="tab" id="step-tab-<?= $i ?>" aria-controls="step-panel-<?= $i ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>"
            class="step-btn group relative flex w-full items-center gap-5 rounded-full py-3.5 text-left">
      <span class="step-num relative z-10 grid h-12 w-12 shrink-0 place-items-center rounded-full border-2 border-ink-200 bg-white font-display text-sm font-bold text-ink-500 transition-all duration-300">0<?= $i + 1 ?></span>
      <span>
        <span class="step-title block font-display text-lg font-semibold text-ink-500 transition-colors group-hover:text-ink-950 sm:text-xl"><?= e($title) ?></span>
        <span class="mt-0.5 block text-sm text-ink-500 lg:hidden"><?= e($text) ?></span>
      </span>
    </button>
    <?php endforeach; ?>
  </div>

  <!-- detail panel -->
  <div class="hidden lg:block">
    <div class="sticky top-32 overflow-hidden rounded-xl bg-ink-950 text-white shadow-lift">
      <div class="relative aspect-[16/9] overflow-hidden">
        <?= img('testtech', ['class' => 'img-cover opacity-80', 'sizes' => '40vw']) ?>
        <div class="absolute inset-0 bg-gradient-to-t from-ink-950 to-transparent" aria-hidden="true"></div>
      </div>
      <?php foreach ($steps as $i => [$title, $ic, $text, $tip]): ?>
      <div role="tabpanel" id="step-panel-<?= $i ?>" aria-labelledby="step-tab-<?= $i ?>" class="step-panel relative -mt-16 p-7 pt-0 sm:p-9 sm:pt-0" <?= $i ? 'hidden' : '' ?>>
        <span class="grid h-14 w-14 place-items-center rounded-full bg-signal text-white"><?= icon($ic, 'h-6 w-6') ?></span>
        <p class="mt-6 label text-ink-400">Step 0<?= $i + 1 ?> / 05</p>
        <<?= $ht ?> class="mt-2 font-display text-2xl font-bold !text-white"><?= e($title) ?></<?= $ht ?>>
        <p class="mt-3 text-[1.0313rem] leading-relaxed text-ink-300"><?= e($text) ?></p>
        <p class="mt-6 flex gap-3 border-t border-white/10 pt-5 text-sm text-ink-300"><?= icon('bulb', 'mt-0.5 h-[18px] w-[18px] shrink-0 text-sun') ?><span><strong class="font-semibold text-white">Tip:</strong> <?= e($tip) ?></span></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
