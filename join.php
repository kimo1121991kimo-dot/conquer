<?php
require 'system/php_func/func.class.php';
?>
    <?php $pageTitle = $open_DB_Class->servername . ' | Create Account'; ?>
    <?php require 'system/header.php'; ?>

    <!-- Modern Signup Hero Section -->
    <section class="signup-hero">
      <div class="container-modern">
        <div class="signup-hero-content">
          <h1>Join the Adventure</h1>
          <p>Create your account and start your journey in the legendary world of Conquer Online</p>
          <div class="hero-stats">
            <div class="hero-stat">
              <i class="fas fa-users"></i>
              <span>1000+ Active Players</span>
            </div>
            <div class="hero-stat">
              <i class="fas fa-shield-alt"></i>
              <span>100% Free to Play</span>
            </div>
            <div class="hero-stat">
              <i class="fas fa-clock"></i>
              <span>24/7 Server Uptime</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Modern Signup Form Section -->
    <section class="signup-section">
      <div class="container-modern">
        <div class="signup-container">
          <div class="signup-form-container">
            <div class="signup-form-header">
              <h2>Create Your Account</h2>
              <p>Join thousands of players in epic adventures</p>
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

            <form class="signup-form" action="" method="post">
              <div class="form-group">
                <label for="username">
                  <i class="fas fa-user"></i>
                  Username
                </label>
                <input type="text" id="username" name="username" placeholder="Enter your username" required>
                <small>5-20 characters allowed</small>
              </div>

              <div class="form-group">
                <label for="email">
                  <i class="fas fa-envelope"></i>
                  Email Address
                </label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
                <small>We'll never share your email</small>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="password">
                    <i class="fas fa-lock"></i>
                    Password
                  </label>
                  <input type="password" id="password" name="password" placeholder="Create password" required>
                  <small>6-26 characters</small>
                </div>

                <div class="form-group">
                  <label for="repassword">
                    <i class="fas fa-lock"></i>
                    Confirm Password
                  </label>
                  <input type="password" id="repassword" name="repassword" placeholder="Confirm password" required>
                </div>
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

              <button type="submit" name="join_btn" class="btn-signup">
                <i class="fas fa-user-plus"></i>
                Create Account
              </button>
            </form>

            <div class="signup-footer">
              <p>Already have an account? <a href="accounts">Sign in here</a></p>
              <p>Forgot your password? <a href="recoverpassword">Reset it here</a></p>
            </div>
          </div>

          <div class="signup-benefits">
            <h3>Why Join Us?</h3>
            <div class="benefit">
              <i class="fas fa-rocket"></i>
              <div>
                <h4>Enhanced Experience</h4>
                <p>Enjoy optimized gameplay with modern enhancements and quality-of-life improvements</p>
              </div>
            </div>
            <div class="benefit">
              <i class="fas fa-users"></i>
              <div>
                <h4>Active Community</h4>
                <p>Join hundreds of active players and participate in guild wars, events, and competitions</p>
              </div>
            </div>
            <div class="benefit">
              <i class="fas fa-trophy"></i>
              <div>
                <h4>Regular Events</h4>
                <p>Participate in weekly events with amazing rewards and exclusive titles</p>
              </div>
            </div>
            <div class="benefit">
              <i class="fas fa-headset"></i>
              <div>
                <h4>24/7 Support</h4>
                <p>Get help anytime through our Discord community and dedicated support team</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <?php include 'system/footer.php'; ?>
      <!-- Start Js File By Ali Radwan !-->
        <script src="js/jquery-3.3.1.min.js"></script>
        <script src="js/jquery-3.3.1.js"></script>
        <script src="js/js.js"></script>
        <script src="js/bootstrap.min.js"></script>
      <!-- End Js File By Ali Radwan  !-->
      <script>
      // Download table functionality removed - now handled by dedicated download page
            // Download button functionality removed - buttons now link directly to download page
      </script>
  </body>

</html>
