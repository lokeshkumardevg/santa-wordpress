<?php
// Placeholder - trust bar partial loaded in footer
$trust_items = [
    ['icon' => 'fas fa-truck',      'title' => 'Free Shipping',  'text' => 'On orders above ₹999'],
    ['icon' => 'fas fa-shield-alt', 'title' => '100% Authentic', 'text' => 'Genuine fragrances only'],
    ['icon' => 'fas fa-undo',       'title' => 'Easy Returns',   'text' => '7-day return policy'],
    ['icon' => 'fas fa-headset',    'title' => '24/7 Support',   'text' => 'Dedicated perfume experts'],
];
?>
<div class="trust-bar">
  <div class="trust-bar-inner">
    <?php foreach ($trust_items as $item): ?>
    <div class="trust-item">
      <span class="icon"><i class="<?php echo $item['icon']; ?>"></i></span>
      <div class="text">
        <strong><?php echo $item['title']; ?></strong>
        <span><?php echo $item['text']; ?></span>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
