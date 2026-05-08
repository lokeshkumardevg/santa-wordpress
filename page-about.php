<?php
/**
 * Template Name: About Page
 */
get_header();
?>

<div class="about-page">
    
    <!-- LUXURY HERO SECTION -->
    <div class="about-hero" style="background: linear-gradient(rgba(10, 22, 40, 0.8), rgba(10, 22, 40, 0.8)), url('https://images.unsplash.com/photo-1541643600914-78b084683601?auto=format&fit=crop&q=80&w=1920'); background-size: cover; background-position: center; padding: 150px 0; text-align: center; color: #fff;">
        <div class="container">
            <span style="color:var(--gold); letter-spacing:6px; text-transform:uppercase; font-size:12px; font-weight:700; display:block; margin-bottom:25px;">Est. 2015</span>
            <div class="about-hero-content" style="max-width: 800px; margin: 0 auto;">
            <h1 style="font-family: 'Cormorant Garamond', serif; font-size: 64px; font-weight: 300; margin-bottom: 20px; letter-spacing: 2px;">Our Legacy</h1>
            <p style="max-width: 700px; margin: 0 auto; opacity: 0.7; font-size: 16px; line-height: 1.8; letter-spacing: 0.5px;">Santé Fragrances is India's leading destination for authentic niche and luxury fragrances, curated for the true connoisseur.</p>
        </div>
    </div>

    <div class="container" style="padding: 100px 0;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;">
            <div class="about-img">
                <img src="https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&q=80&w=800" alt="Luxury Perfume" style="width: 100%; box-shadow: 30px 30px 0 var(--navy);">
            </div>
            <div class="about-text">
                <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 42px; margin-bottom: 30px; color: #111;">Crafting Olfactory Journeys</h2>
                <p style="font-size: 16px; line-height: 1.9; color: #555; margin-bottom: 25px;">At Santé Fragrances, we believe that a perfume is more than just a scent—it's an identity, a memory, and a statement. We travel the globe to bring you the most exclusive olfactory creations from the world's most prestigious perfume houses.</p>
                <p style="font-size: 16px; line-height: 1.9; color: #555;">Every bottle in our collection is guaranteed 100% authentic, sourced directly to ensure you experience the fragrance exactly as the master perfumer intended.</p>
            </div>
        </div>
    </div>

    <!-- FEATURES STRIP -->
    <div style="background: #fdfdfd; border-top: 1px solid #eee; border-bottom: 1px solid #eee; padding: 100px 0;">
        <div class="container">
            <div style="display:grid; grid-template-columns: repeat(3, 1fr); gap:60px; text-align:center;">
                <div class="feature-item">
                    <div style="width: 80px; height: 80px; background: #fff; border: 1px solid #eee; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; border-radius: 50%; color: var(--gold); font-size: 30px;">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h4 style="margin-bottom:12px; font-size:16px; text-transform: uppercase; letter-spacing: 1.5px;">Authenticity Guaranteed</h4>
                    <p style="font-size:14px; opacity:0.6; line-height: 1.7;">Directly sourced from authorized channels to guarantee 100% purity.</p>
                </div>
                <div class="feature-item">
                    <div style="width: 80px; height: 80px; background: #fff; border: 1px solid #eee; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; border-radius: 50%; color: var(--gold); font-size: 30px;">
                        <i class="fas fa-truck-loading"></i>
                    </div>
                    <h4 style="margin-bottom:12px; font-size:16px; text-transform: uppercase; letter-spacing: 1.5px;">White-Glove Shipping</h4>
                    <p style="font-size:14px; opacity:0.6; line-height: 1.7;">Fast, secure, and insured shipping across India with temperature-controlled handling.</p>
                </div>
                <div class="feature-item">
                    <div style="width: 80px; height: 80px; background: #fff; border: 1px solid #eee; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; border-radius: 50%; color: var(--gold); font-size: 30px;">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h4 style="margin-bottom:12px; font-size:16px; text-transform: uppercase; letter-spacing: 1.5px;">Exclusive Curation</h4>
                    <p style="font-size:14px; opacity:0.6; line-height: 1.7;">Access to rare and limited edition releases that you won't find anywhere else.</p>
                </div>
            </div>
        </div>
    </div>

</div>

<?php get_footer(); ?>
