<?php
include 'includes/db.php';
$success = false;
if(isset($_POST['submit'])) {
  $name    = $_POST['name'];
  $email   = $_POST['email'];
  $message = $_POST['message'];
  mysqli_query($conn, "INSERT INTO contacts(name,email,message) VALUES('$name','$email','$message')");
  $success = true;
}
?>
<?php include 'includes/header.php'; ?>

<div class="page-header">
  <div class="section-label">Get In Touch</div>
  <h1>Contact Us</h1>
  <p>Our counsellors are here to help you choose the right course and batch.</p>
</div>

<div class="page-body">
  <div class="contact-layout reveal">
    <div class="contact-info">
      <h1>Let's Talk</h1>
      <p>Whether you have questions about our courses, fees, or batches — we're just a message away. Expect a response within 24 hours.</p>

      <div class="contact-detail">
        <div class="contact-detail-icon">&#x1F4CD;</div>
        <div>
          <h4>Address</h4>
          <p>SRP Academy, Tiruchirappalli, Tamil Nadu</p>
        </div>
      </div>
      <div class="contact-detail">
        <div class="contact-detail-icon">&#x1F4DE;</div>
        <div>
          <h4>Phone</h4>
          <p>+91 98765 43210</p>
        </div>
      </div>
      <div class="contact-detail">
        <div class="contact-detail-icon">&#x2709;&#xFE0F;</div>
        <div>
          <h4>Email</h4>
          <p>info@srpacademy.in</p>
        </div>
      </div>
      <div class="contact-detail">
        <div class="contact-detail-icon">&#x1F552;</div>
        <div>
          <h4>Hours</h4>
          <p>Monday – Saturday: 9 AM – 7 PM</p>
        </div>
      </div>
    </div>

    <div class="form-card">
      <?php if($success): ?>
        <div style="background:var(--sky-pale);border:1px solid var(--border);border-radius:var(--radius-sm);padding:18px 22px;margin-bottom:28px;color:var(--azure);font-weight:600;font-size:15px;">
          ✅ Message sent! We'll get back to you shortly.
        </div>
      <?php endif; ?>

      <form method="POST">
        <div class="form-group">
          <label>Your Name</label>
          <input type="text" name="name" placeholder="e.g. Arjun Kumar" required>
        </div>
        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" placeholder="you@example.com" required>
        </div>
        <div class="form-group">
          <label>Message</label>
          <textarea name="message" placeholder="Tell us which course you're interested in, your current level, and any questions you have…"></textarea>
        </div>
        <button type="submit" name="submit" class="btn-submit">&#x1F4E8; Send Message</button>
      </form>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
