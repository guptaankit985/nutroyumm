<?php include('include/header.php'); ?>

<style>
/* MAIN SLIDER WRAPPER */
.uni-slider {
  position: relative;
  width: 100%;
  height: auto;
  overflow: hidden;
}

/* EACH SLIDE */
.uni-slide {
  display: none;
  width: 100%;
  animation: fadeAnim 1s ease;
}

.uni-slide.active {
  display: block;
}

/* IMAGES */
.uni-slide img {
  width: 100%;
  height: auto;
  object-fit: cover;
  display: none;
}

/* Desktop image by default */
.uni-img-desktop {
  display: block!important;
}

/* Mobile swap */
@media (max-width: 767px) {
  .uni-img-desktop { display: none!important; }
  .uni-img-mobile { display: block!important; }
}

/* FADE ANIMATION */
@keyframes fadeAnim {
  from { opacity: 0; }
  to { opacity: 1; }
}

/* ARROW CONTROLS */
.uni-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    font-size: 20px;
    color: #fff;
    background: rgba(0, 0, 0, 0.2);
    padding: 6px 16px;
    border-radius: 0;
    cursor: pointer;
    user-select: none;
    z-index: 10;
}

.uni-prev { left: 20px; }
.uni-next { right: 20px; }

.uni-arrow:hover {
  /*background: rgba(0,0,0,0.7);*/
}
</style>

<section class="homebanner">
  <h3>All Snacks Are Unhealthy</h3>
  <h1>Munch Guilt free</h1>
  <h4>Super Healthy Super Tasty!</h4>
</section>

<section class="uni-slider">

  <div class="uni-slide active">
    <img class="uni-img-desktop" src="media/images/Cherish_the_eternal_bond_of_sibling_love_Celebrate_together_Send_your_Rakhi_now_1_1470x.webp">
    <img class="uni-img-mobile" src="media/images/Buy_1_Pack_Get_1_Free_700x.webp">
  </div>

  <div class="uni-slide">
    <img class="uni-img-desktop" src="media/images/bogo-banner_1440x.webp">
    <img class="uni-img-mobile" src="media/images/bogo-banner-Mobile_700x.webp">
  </div>

  <div class="uni-slide">
    <img class="uni-img-desktop" src="media/images/Guilt-free-banner_1440x.webp">
    <img class="uni-img-mobile" src="media/images/Guilt-free-banner-Mobile_700x.webp">
  </div>

  <div class="uni-arrow uni-prev">&#10094;</div>
  <div class="uni-arrow uni-next">&#10095;</div>

</section>





<!-- FEATURES -->
<section class="features">
  <div>
    <img src="media/images/New_Strip_1800x.webp" alt="">
  </div>
</section>


  <!-- BESTSELLERS -->
<section class="container">
  <h2 class="section-title">Our Bestsellers</h2>
  <div class="products-grid">
    <div class="card">
      <a href="corn.php">
      <img src="media/images/products/Corn_Chips_-_Masala-Back_1000x.webp" data-hover="media/images/products/corn-masala-chips-nutroyumm_590x.webp" alt="">
      <h3>Corn Chips - Masala</h3>
      <p class="price">₹350.00</p></a>
      <a
        href="https://wa.me/919872205549?text=Hi%20there!%20%0AI'm%20interested%20in%20placing%20an%20order%20for%20*Corn%20Chips%20-%20Masala*.%0ACould%20you%20please%20share%20the%20product%20details,%20pricing,%20and%20delivery%20options%3F"
        target="_blank"
        rel="noopener noreferrer">
        <button class="btn-cart">ORDER NOW</button>
      </a>
    </div>
    <div class="card">
      <a href="ragi.php">
      <img src="media/images/products/Ragi-Cream_Onion-Back_1000x.webp" data-hover="media/images/products/ragi-cream-and-onion-chips-nutroyumm_700x.webp" alt="">
      <h3>Ragi Chips - Cream & Onion</h3>
      <p class="price">₹350.00</p></a>
      <a
        href="https://wa.me/919872205549?text=Hi%20there!%20%0AI'm%20interested%20in%20placing%20an%20order%20for%20*Ragi%20Chips%20-%20Cream%20%26%20Onion*.%0ACould%20you%20please%20share%20the%20product%20details,%20pricing,%20and%20delivery%20options%3F"
        target="_blank"
        rel="noopener noreferrer">
        <button class="btn-cart">ORDER NOW</button>
      </a>
    </div>
    <div class="card">
      <a href="oats.php">
      <img src="media/images/products/Oats_Chips_-_Peri_Peri-Back_1000x.webp" data-hover="media/images/products/oats-peri-peri-chips-nutroyumm_1000x.webp" alt="">
      <h3>Oats Chips - Peri Peri</h3>
      <p class="price">₹350.00</p></a>
      <a
        href="https://wa.me/919872205549?text=Hi%20there!%20%0AI'm%20interested%20in%20placing%20an%20order%20for%20*Oats%20Chips%20-%20Peri%20%26%20Peri*.%0ACould%20you%20please%20share%20the%20product%20details,%20pricing,%20and%20delivery%20options%3F"
        target="_blank"
        rel="noopener noreferrer">
        <button class="btn-cart">ORDER NOW</button>
      </a>
    </div>
    <div class="card">
      <a href="beetroot.php">
      <img src="media/images/products/Beetroot_Chips_-_Masala-Back_1000x.webp" data-hover="media/images/products/beetroot-masala-chips-usps-nutroyumm_1000x.webp" alt="">
      <h3>Beetroot Chips - Masala</h3>
      <p class="price">₹350.00</p></a>
      <a
        href="https://wa.me/919872205549?text=Hi%20there!%20%0AI'm%20interested%20in%20placing%20an%20order%20for%20*Betroot%20Chips%20-%20Masala*.%0ACould%20you%20please%20share%20the%20product%20details,%20pricing,%20and%20delivery%20options%3F"
        target="_blank"
        rel="noopener noreferrer">
        <button class="btn-cart">ORDER NOW</button>
      </a>
    </div>
  </div>
</section>

  <!-- SNACKS MOOD -->
  <section class="snacksmood">
    <p>There’s never a wrong time for a healthy munch</p>
    <h2>Snacks to Match Every Mood</h2>
    <div class="masonry">
    
        <div class="masonry-item">
            <img src="media\images\files-For_Late_Night_Cravings_4038a5b9-9ad5-47dd-8b1e-573bb6f2391e.png" alt="image">
        </div>
    
        <div class="masonry-item">
            <img src="media\images\files-For_Healthy_Snacking_adeb826a-6cbe-4847-8e98-328be301f103.png" alt="image">
        </div>
    
        <div class="masonry-item">
            <img src="media\images\files-For_Chai_Time_48b4da3f-a2a0-419b-bc85-ba49502ab2df.png" alt="image">
        </div>
    
        <div class="masonry-item">
            <img src="media\images\files-For_Work_Breaks_d92e34e3-abe3-4762-b046-7cb689127ef9.png" alt="image">
        </div>
    
        <div class="masonry-item">
            <img src="media\images\files-For_Weekend_Vibes_b49ced15-61b3-496c-a111-3fb24e5c51b1.png" alt="image">
        </div>
    
        <div class="masonry-item">
            <img src="media\images\files-For_Road_Trips_439517eb-e7dc-46b2-b297-24fb6be56efa.png" alt="image">
        </div>
    
        <div class="masonry-item">
            <img src="media\images\files-For_Party_Snacks_09cadd95-757b-4012-81ed-268fde72be5c.png" alt="image">
        </div>
    </div>    
  </section>  

  <!-- CRAVINGS -->
  <section class="cravings">
    <h2 class="section-title">Cravings or Queries?</h2>
    <p>Get in touch to place an order or any product-related queries!</p>
    <button>Click to Connect Now</button>
  </section>

<section class="features">
  <div>
    <img src="media/images/Cravings_or_Queries_2000x.webp" alt="">
  </div>
</section>

  <!-- BLOGS -->
  <!--<section class="container">-->
  <!--  <h2 class="section-title">Your Guide to Healthy Snacking, Recipes & More</h2>-->
  <!--  <div class="blogs-grid">-->
  <!--    <div class="card">-->
  <!--      <img src="media/images/products/nutrionists_394x.jpg" alt="">-->
  <!--      <h3>Smart Snack Ideas for Adults</h3>-->
  <!--      <p>Healthy, nutritious snacks for every lifestyle...</p>-->
  <!--      <a href="#">Continue Reading</a>-->
  <!--    </div>-->
  <!--    <div class="card">-->
  <!--      <img src="media/images/products/independence_day_394x.jpg" alt="">-->
  <!--      <h3>Best Snacks for Independence Day</h3>-->
  <!--      <p>Celebrate with delicious healthy options...</p>-->
  <!--      <a href="#">Continue Reading</a>-->
  <!--    </div>-->
  <!--    <div class="card">-->
  <!--      <img src="media/images/products/rakhi_blog_thumbnail_394x.jpg" alt="">-->
  <!--      <h3>Best Guilt-Free Snacks for Raksha Bandhan</h3>-->
  <!--      <p>Make this festival tasty and healthy...</p>-->
  <!--      <a href="#">Continue Reading</a>-->
  <!--    </div>-->
  <!--  </div>-->
  <!--</section>-->

  <!-- FOOTER -->
  <footer>
  <div class="subscribe">
    <h3>Always get first hand information!</h3>
    <p>...be it a new product launch or exciting offers!</p>
    <!--<input type="email" placeholder="Your email">-->
    <!--<button>SUBSCRIBE</button>-->
  </div>
  <div class="footer-links container">
    <div>
      <h4>About NutroYumm</h4>
      <p style="text-align:left">NutroYumm is your super healthy and super tasty <br/>
        snacking partner that brings you a perfect combination of <br/>
        health and taste for guilt-free munching all day.</p>
      <div class="social-links">
        <a href="https://www.facebook.com/NutroYumm-110931571663862"><i class="fab fa-facebook"></i></a>
        <a href="https://twitter.com/nutroyumm"><i class="fab fa-twitter"></i></a>
        <a href="https://www.instagram.com/nutroyumm/"><i class="fab fa-instagram"></i></a>
        <a href="https://in.pinterest.com/nutroyumm/_saved/"><i class="fab fa-pinterest"></i></a>
      </div>
    </div>

    <div>
      <h4>Info</h4>
      <ul style="list-style: none;">
        <li><a href="faq.php">FAQs</a></li>
        <li><a href="privacy-policy.php">Privacy Policy</a></li>
        <li><a href="refund-policy.php">Refund Policy</a></li>
        <li><a href="terms-of-service.php">Terms of Service</a></li>
        <li><a href="shipping-policy.php">Shipping Policy</a></li>
        <li><a href="cancellation-policy.php">Cancellation Policy</a></li>
      </ul>
    </div>
    <div>
      <a href="bulk-order.php"><h4>Bulk Orders</h4></a>
      <p style="text-align:left">For party packs, corporate gifting, or wholesale purchases,<br/> you can contact us. For more info</p><br/>
      <p style="text-align:left"><a href="bulk-order.php">Click here</a></p>
    </div>
  </div>
  <p style="margin-top:50px">Copyright &copy; 2025 NutroYumm. All Rights Reserved. Design & Developed By Uniworld Studios.</p>
</footer>

<?php include('include/script.php'); ?>

<script>
document.addEventListener("DOMContentLoaded", function() {

  const slides = document.querySelectorAll(".uni-slide");
  const prev = document.querySelector(".uni-prev");
  const next = document.querySelector(".uni-next");

  let index = 0;

  function showSlide(i) {
    slides.forEach(slide => slide.classList.remove("active"));
    slides[i].classList.add("active");
  }

  function nextSlide() {
    index = (index + 1) % slides.length;
    showSlide(index);
  }

  function prevSlide() {
    index = (index - 1 + slides.length) % slides.length;
    showSlide(index);
  }

  prev.addEventListener("click", prevSlide);
  next.addEventListener("click", nextSlide);

  setInterval(nextSlide, 5000);

});
</script>



</body>
</html>
