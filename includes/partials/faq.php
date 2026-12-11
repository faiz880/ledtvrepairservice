<?php
/** Accordion list. Vars: $faqs [['q','a']], $open_first (bool) */
$open_first = $open_first ?? true;
?>
<div class="border-t border-ink-200" data-accordion>
  <?php foreach ($faqs as $i => $f): ?>
  <details class="acc" <?= ($open_first && $i === 0) ? 'open' : '' ?>>
    <summary><span><?= e($f['q']) ?></span><span class="acc-icon"><?= icon('plus', 'h-4 w-4') ?></span></summary>
    <div class="acc-body"><div><?= e(fill($f['a'])) ?></div></div>
  </details>
  <?php endforeach; ?>
</div>
