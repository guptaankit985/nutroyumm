<?php include('include/header.php'); ?>





<section class="contact-section">
  <h2 style="color:black">A quick call, lazy text or a meticulous email??</h2>
  <h4>Choose what suits you best</h4>
  
  <div class="contact-wrapper">
    <!-- Left Side (Address & Info) -->
    <div class="contact-info">
      <p>NutroYumm Unit No. 416,<br>
      FBD ONE Complex,<br>
      Faridabad, Sector-37,<br>
      Haryana, INDIA</p>
      <p><a href="#">OPEN IN MAPS</a></p>
      <p><strong>Phone:</strong><br>+91 98722 05549</p>
      <p><strong>E-Mail:</strong><br>nutroyumm@gmail.com</p>
    </div>

    <!-- Right Side (Form) -->
    <div class="contact-form">
<?php
// Start session for showing errors
session_start();

// If errors exist, store them locally
$errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
$old = isset($_SESSION['old']) ? $_SESSION['old'] : [];

// Clear errors after loading once
unset($_SESSION['errors']);
unset($_SESSION['old']);
?>

<form action="submit_contact.php" method="POST">
    <div style="display:flex; gap:10px;">
        <div style="flex:1;">
            <input type="text" name="name" placeholder="Name" value="<?= $old['name'] ?? '' ?>">
            <div style="color:red; font-size:14px;">
                <?= $errors['name'] ?? '' ?>
            </div>
        </div>

        <div style="flex:1;">
            <input type="email" name="email" placeholder="Email" value="<?= $old['email'] ?? '' ?>">
            <div style="color:red; font-size:14px;">
                <?= $errors['email'] ?? '' ?>
            </div>
        </div>
    </div>

    <textarea rows="5" name="message" placeholder="Message"><?= $old['message'] ?? '' ?></textarea>
    <div style="color:red; font-size:14px;">
        <?= $errors['message'] ?? '' ?>
    </div>

    <button type="submit">SEND</button>
</form>

<?php if (isset($_GET['success'])): ?>
    <p style="color:green;">Message sent successfully!</p>
<?php endif; ?>

    </div>
  </div>

  <!-- Social Icons -->
  <div class="social-links">
    <a href="#"><i class="fab fa-facebook-f"></i></a>
    <a href="#"><i class="fab fa-twitter"></i></a>
    <a href="#"><i class="fab fa-instagram"></i></a>
    <a href="#"><i class="fab fa-pinterest"></i></a>
  </div>
</section>

<!-- FOOTER -->
<?php include('include/footer.php'); ?>

<?php include('include/script.php'); ?>  

</body>
</html>
