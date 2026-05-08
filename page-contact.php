<?php
/**
 * Template Name: Contact Page
 */
get_header(); ?>

<div class="contact-page-wrap">
  <!-- PAGE HEADER -->
  <div class="page-banner" style="background: linear-gradient(rgba(10, 22, 40, 0.8), rgba(10, 22, 40, 0.8)), url('https://images.unsplash.com/photo-1490122417551-6ee9691429d0?auto=format&fit=crop&q=80&w=1920'); background-size: cover; background-position: center; padding: 120px 0; text-align: center; color: #fff;">
    <div class="container">
      <h1 style="font-family: 'Cormorant Garamond', serif; font-size: 64px; font-weight: 300; margin-bottom: 10px;">Contact Us</h1>
      <div style="width: 60px; height: 1px; background: var(--gold); margin: 0 auto;"></div>
      <p style="margin-top: 20px; font-size: 14px; text-transform: uppercase; letter-spacing: 3px; color: rgba(255,255,255,0.7);">We are here to assist you</p>
    </div>
  </div>

  <div class="container" style="padding: 100px 0;">
    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 80px;">
      
      <!-- Contact Form -->
      <div class="contact-form-side">
        <h2 style="font-family: 'Cormorant Garamond', serif; font-size: 42px; margin-bottom: 30px;">Send a Message</h2>
        <p style="margin-bottom: 40px; color: #888;">Whether you have a question about our collections or need assistance with an order, our team is ready to help.</p>
        
        <form class="luxury-form">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <input type="text" placeholder="Your Name" style="width:100%; padding:15px; border:1px solid #eee; background:#fafafa; font-family:'Montserrat';">
            <input type="email" placeholder="Email Address" style="width:100%; padding:15px; border:1px solid #eee; background:#fafafa; font-family:'Montserrat';">
          </div>
          <input type="text" placeholder="Subject" style="width:100%; padding:15px; border:1px solid #eee; background:#fafafa; font-family:'Montserrat'; margin-bottom: 20px;">
          <textarea placeholder="How can we help you?" rows="6" style="width:100%; padding:15px; border:1px solid #eee; background:#fafafa; font-family:'Montserrat'; margin-bottom: 30px;"></textarea>
          <button type="submit" class="btn-primary" style="padding:18px 50px; background:var(--navy); color:#fff; border:none; text-transform:uppercase; letter-spacing:2px; font-weight:700; cursor:pointer;">Send Message</button>
        </form>
      </div>

      <!-- Contact Info -->
      <div class="contact-info-side">
        <div style="background: #fdfdfd; padding: 50px; border: 1px solid #eee;">
          <h3 style="font-family: 'Montserrat', sans-serif; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 3px; color: var(--gold); margin-bottom: 30px;">Contact Information</h3>
          
          <div style="margin-bottom: 40px;">
            <h4 style="font-size: 14px; text-transform: uppercase; margin-bottom: 10px;">Our Flagship Store</h4>
            <p style="font-size: 14px; line-height: 1.8; color: #666;">
              Santé Fragrances Luxury Boutique<br>
              Niche Avenue, Mumbai 400001<br>
              India
            </p>
          </div>

          <div style="margin-bottom: 40px;">
            <h4 style="font-size: 14px; text-transform: uppercase; margin-bottom: 10px;">General Inquiries</h4>
            <p style="font-size: 14px; line-height: 1.8; color: #666;">
              Phone: +91 98765 43210<br>
              Email: concierge@santeperfumes.com
            </p>
          </div>

          <div>
            <h4 style="font-size: 14px; text-transform: uppercase; margin-bottom: 10px;">Business Hours</h4>
            <p style="font-size: 14px; line-height: 1.8; color: #666;">
              Monday – Saturday: 10:00 AM – 7:00 PM<br>
              Sunday: By Appointment Only
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<?php get_footer(); ?>
