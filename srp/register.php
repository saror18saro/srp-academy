<?php
include 'includes/db.php';
$success = false;
if(isset($_POST['register'])) {
  $fullname = $_POST['fullname'];
  $email    = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  mysqli_query($conn, "INSERT INTO users(fullname,email,password) VALUES('$fullname','$email','$password')");
  $success = true;
}
?>
<?php include 'includes/header.php'; ?>

<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="logo-badge" style="width:54px;height:54px;font-size:18px;margin:0 auto 14px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#007FFF,#3399FF);border-radius:14px;color:white;font-weight:800;">SRP</div>
      <h2>Create Your Account</h2>
      <p>Start your CA &amp; CMA journey with SRP Academy</p>
    </div>

    <?php if($success): ?>
      <div style="background:var(--sky-pale);border:1px solid var(--border);border-radius:var(--radius-sm);padding:14px 18px;margin-bottom:22px;color:var(--azure);font-weight:600;font-size:14.5px;">
        ✅ Registration successful! <a href="login.php" style="color:var(--azure-dark);">Sign in now →</a>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="fullname" placeholder="e.g. Priya Ramaswamy" required>
      </div>
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="you@example.com" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Create a strong password" required>
      </div>
      <button type="submit" name="register" class="btn-submit">&#x1F680; Create Account</button>
    </form>

    <div class="auth-footer">
      Already have an account? <a href="login.php">Sign In</a>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
