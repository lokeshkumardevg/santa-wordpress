<?php
/**
 * Template Name: FAQ Page
 */
get_header(); ?>

<div class="faq-page-wrap">
  <!-- PAGE HEADER -->
  <div class="page-banner" style="background: linear-gradient(rgba(10, 22, 40, 0.8), rgba(10, 22, 40, 0.8)), url('https://images.unsplash.com/photo-1512418490979-92798ccc1380?auto=format&fit=crop&q=80&w=1920'); background-size: cover; background-position: center; padding: 120px 0; text-align: center; color: #fff;">
    <div class="container">
      <h1 style="font-family: 'Cormorant Garamond', serif; font-size: 64px; font-weight: 300; margin-bottom: 10px;">Frequently Asked Questions</h1>
      <div style="width: 60px; height: 1px; background: var(--gold); margin: 0 auto;"></div>
      <p style="margin-top: 20px; font-size: 14px; text-transform: uppercase; letter-spacing: 3px; color: rgba(255,255,255,0.7);">Your guide to Santé Fragrances</p>
    </div>
  </div>

  <div class="container" style="padding: 100px 0; max-width: 900px;">
    
    <?php
    $faqs = [
      'Orders & Shipping' => [
        ['q' => 'Are your fragrances authentic?', 'a' => 'Yes, 100%. We source our fragrances directly from authorized distributors and the perfume houses themselves. Authenticity is our primary promise.'],
        ['q' => 'How long does shipping take?', 'a' => 'Domestic orders within India typically arrive within 3-5 business days. Express shipping is available for metropolitan areas.'],
        ['q' => 'Do you ship internationally?', 'a' => 'Currently, we only ship within India. We are working on expanding our reach soon.'],
      ],
      'Returns & Exchanges' => [
        ['q' => 'What is your return policy?', 'a' => 'Due to the delicate nature of perfumes, we only accept returns if the item arrived damaged or if the wrong product was sent. Returns must be requested within 7 days.'],
        ['q' => 'Can I exchange a fragrance if I don\'t like the scent?', 'a' => 'We recommend purchasing our discovery sets or samples before committing to a full bottle, as opened perfumes cannot be exchanged for hygiene reasons.'],
      ],
      'About Our Scents' => [
        ['q' => 'What are niche fragrances?', 'a' => 'Niche fragrances are created by specialized perfume houses that focus exclusively on the art of perfumery, often using rarer ingredients and more complex compositions than designer brands.'],
        ['q' => 'How should I store my perfume?', 'a' => 'Keep your bottles in a cool, dark place away from direct sunlight and humidity (avoid bathrooms) to preserve the integrity of the scent.'],
      ]
    ];
    ?>

    <?php foreach ($faqs as $category => $items): ?>
      <div class="faq-category" style="margin-bottom: 60px;">
        <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 32px; margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 10px;"><?php echo $category; ?></h2>
        
        <div class="faq-list">
          <?php foreach ($items as $faq): ?>
            <div class="faq-item" style="margin-bottom: 25px; background: #fdfdfd; border: 1px solid #eee; padding: 25px;">
              <h4 style="font-family: 'Montserrat', sans-serif; font-size: 16px; font-weight: 700; margin-bottom: 15px; color: #222;"><?php echo $faq['q']; ?></h4>
              <p style="font-size: 14px; line-height: 1.8; color: #666;"><?php echo $faq['a']; ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>

  </div>
</div>

<?php get_footer(); ?>
