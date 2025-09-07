<?php
require 'system/php_func/func.class.php';
?>
<?php $pageTitle = 'Password Recovery'; ?>
<?php require 'system/header.php'; ?>

<!-- Modern Password Recovery Hero Section -->
<section class="recovery-hero">
  <div class="container-modern">
    <div class="recovery-hero-content">
      <h1>Password Recovery</h1>
      <p>Don't worry! Recover your account access in just a few simple steps</p>
      <div class="recovery-steps">
        <div class="step">
          <div class="step-number">1</div>
          <span>Enter Username</span>
        </div>
        <div class="step">
          <div class="step-number">2</div>
          <span>Verify Email</span>
        </div>
        <div class="step">
          <div class="step-number">3</div>
          <span>Complete Captcha</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Modern Recovery Form Section -->
<section class="recovery-section">
  <div class="container-modern">
    <div class="recovery-container">
      <div class="recovery-form-container">
        <div class="recovery-form-header">
          <h2>Recover Your Password</h2>
          <p>We'll help you get back into your account</p>
        </div>
        
        <?php if (isset($open_class->error)): ?>
          <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo $open_class->error; ?>
          </div>
        <?php endif; ?>
        
        <?php if (isset($open_class->succ)): ?>
          <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <?php echo $open_class->succ; ?>
          </div>
        <?php endif; ?>

        <form class="recovery-form" action="" method="post">
          <div class="form-group">
            <label for="username">
              <i class="fas fa-user"></i>
              Username
            </label>
            <input type="text" id="username" name="username" placeholder="Enter your username" required>
            <small>The username you use to login</small>
          </div>

          <div class="form-group">
            <label for="email">
              <i class="fas fa-envelope"></i>
              Email Address
            </label>
            <input type="email" id="email" name="email" placeholder="Enter your email address" required>
            <small>The email linked to your account</small>
          </div>

          <div class="form-group captcha-group">
            <label for="captcha">
              <i class="fas fa-shield-alt"></i>
              Security Verification
            </label>
            <div class="captcha-container">
              <input type="text" id="captcha" name="rand" placeholder="Enter captcha code" required>
              <img src="inc/captcha.php" alt="Captcha" class="captcha-image" onclick="this.src='inc/captcha.php?'+Math.random()">
            </div>
            <small>Click the image to refresh</small>
          </div>

          <button type="submit" name="fpass_btn" class="btn-recovery">
            <i class="fas fa-key"></i>
            Recover Password
          </button>
        </form>

        <div class="recovery-footer">
          <p>Remember your password? <a href="accounts">Sign in here</a></p>
          <p>Need a new account? <a href="join">Create one here</a></p>
        </div>
      </div>

      <div class="recovery-help">
        <h3>Need Help?</h3>
        <div class="help-item">
          <i class="fas fa-question-circle"></i>
          <div>
            <h4>Can't Remember Username?</h4>
            <p>Your username is case-sensitive and should be exactly as you created it during registration</p>
          </div>
        </div>
        <div class="help-item">
          <i class="fas fa-envelope"></i>
          <div>
            <h4>Wrong Email Address?</h4>
            <p>Make sure you enter the same email you used when creating your account</p>
          </div>
        </div>
        <div class="help-item">
          <i class="fas fa-headset"></i>
          <div>
            <h4>Still Having Issues?</h4>
            <p>Contact our support team on Discord for additional help</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'system/footer.php'; ?>
<!-- Start Js File By Mustafa Gamal !-->
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/jquery-3.3.1.js"></script>
<script src="js/js.js"></script>
<script src="js/bootstrap.min.js"></script>
<!-- End Js File By Mustafa Gamal  !-->
<script>
          // Download table functionality removed - now handled by dedicated download page
          // Download button functionality removed - buttons now link directly to download page
</script>
</body>

</html>
