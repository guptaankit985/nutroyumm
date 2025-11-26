<?php include('include/header.php'); ?>


<section class="faq-section">
  <div class="faq-container">
    <h1 class="faq-title">FAQs</h1>
    <p class="faq-subtitle">
      Find answers to our most frequently asked questions below. 
      If you can’t find what you’re looking for, please contact us and we’ll get in touch within 24 hours.
    </p>

    <div class="faq-item">
      <button class="faq-question">
        WHY SHOULD YOU TRY OUR PRODUCTS?
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round">
          <polyline points="6 9 12 15 18 9"></polyline>
        </svg>
      </button>
      <div class="faq-answer">
        <p>As our name suggests, we bring a perfect combination of health and taste for guilt-free munching. We keep your health at the forefront. Therefore:<br/><br/>
          Fresh virgin vegetable oil is used for every batch.<br/><br/>
          The entire range is gluten-free.<br/><br/>
          All the products are healthy and nutritious.<br/><br/>
          78% less oil than other brands and much more.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">
        HOW TO PLACE BULK ORDERS?
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round">
          <polyline points="6 9 12 15 18 9"></polyline>
        </svg>
      </button>
      <div class="faq-answer">
        <p>If you wish to place a bulk order, go to the BULK ORDER tab at the top of the page, and you will find all the info there. You can write a message or an email with your requirements, and we will get back to you or simply give us a call.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">
        CAN BULK ORDERS BE CUSTOMIZED?
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round">
          <polyline points="6 9 12 15 18 9"></polyline>
        </svg>
      </button>
      <div class="faq-answer">
        <p>Yes. We can customize bulk orders for you. Connect to us with your requirements from the BULK ORDER tab.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">
        IS NUTROYUMM PRODUCTS HEALTHY FOR KIDS?
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round">
          <polyline points="6 9 12 15 18 9"></polyline>
        </svg>
      </button>
      <div class="faq-answer">
        <p>Absolutely YES! All our products are healthy and can be consumed by kids or people of any age. In fact, it is a simple way to make kids consume nutrition. Just give them some super tasty chips, and nutritious food will come automatically.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">
        WHAT MAKES US DIFFERENT FROM OTHERS?
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round">
          <polyline points="6 9 12 15 18 9"></polyline>
        </svg>
      </button>
      <div class="faq-answer">
        <p>Unlike other healthy snacking brands, our products contain 90% the said content and have 78% less oil.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">
        IS IT MADE IN INDIA?
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round">
          <polyline points="6 9 12 15 18 9"></polyline>
        </svg>
      </button>
      <div class="faq-answer">
        <p>A big YES! We are proud to tell you that all our products are made in India with fresh and healthy ingredients.</p>
      </div>
    </div>

    <div class="faq-item">
      <button class="faq-question">
        HOW CAN I FIND MORE INFORMATION ABOUT THE PRODUCT?
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round">
          <polyline points="6 9 12 15 18 9"></polyline>
        </svg>
      </button>
      <div class="faq-answer">
        <p>In case you still have an unanswered question, you can connect to us via call, email or drop a text with your queries and we will get back to you. Just click on the CONTACT US tab at the top of the page and you will find all the info there.</p>
      </div>
    </div>

  </div>
</section>

<!-- FOOTER -->
<?php include('include/footer.php'); ?>S

<script>
  const faqQuestions = document.querySelectorAll('.faq-question');

  faqQuestions.forEach(question => {
    question.addEventListener('click', () => {
      const currentlyActive = document.querySelector('.faq-question.active');
      if (currentlyActive && currentlyActive !== question) {
        currentlyActive.classList.remove('active');
        currentlyActive.nextElementSibling.classList.remove('open');
      }
      question.classList.toggle('active');
      question.nextElementSibling.classList.toggle('open');
    });
  });
</script>

</body>
</html>
