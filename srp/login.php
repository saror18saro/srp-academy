<?php
include 'includes/db.php';
$error = '';
if(isset($_POST['login'])) {
  $email    = $_POST['email'];
  $password = $_POST['password'];
  $query    = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
  $user     = mysqli_fetch_assoc($query);
  if($user && password_verify($password, $user['password'])) {
    echo "<script>alert('Login Successful! Welcome back.');</script>";
  } else {
    $error = 'Incorrect email or password. Please try again.';
  }
}
?>
<?php include 'includes/header.php'; ?>

<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="logo-badge" style="width:54px;height:54px;font-size:18px;margin:0 auto 14px;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#007FFF,#3399FF);border-radius:14px;color:white;font-weight:800;">SRP</div>
      <h2>Welcome Back</h2>
      <p>Sign in to your SRP Academy account</p>
    </div>

    <?php if($error): ?>
      <div style="background:#FFF0F0;border:1px solid #FFD0D0;border-radius:var(--radius-sm);padding:12px 16px;margin-bottom:22px;color:#CC0000;font-size:14px;font-weight:500;">
        ⚠️ <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="you@example.com" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password" required>
      </div>
      <button type="submit" name="login" class="btn-submit">&#x1F513; Sign In</button>
    </form>

    <div class="auth-footer">
      Don't have an account? <a href="register.php">Enroll Now</a>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
