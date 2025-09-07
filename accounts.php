
<?php
require 'system/php_func/func.class.php';
$pageTitle = $open_DB_Class->servername . ' | Login Account';
require 'system/header.php';
?>

<!-- Modern Login Hero Section -->
<section class="login-hero">
  <div class="container-modern">
    <div class="login-hero-content">
      <h1>Welcome Back</h1>
      <p>Sign in to your account and continue your adventure</p>
      <div class="hero-stats">
        <div class="hero-stat">
          <i class="fas fa-users"></i>
          <span>1000+ Active Players</span>
        </div>
        <div class="hero-stat">
          <i class="fas fa-trophy"></i>
          <span>Weekly Events</span>
        </div>
        <div class="hero-stat">
          <i class="fas fa-shield-alt"></i>
          <span>Secure Login</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Modern Login Form Section -->
<section class="login-section">
  <div class="container-modern">
    <div class="login-container">
      <div class="login-form-container">
        <div class="login-form-header">
          <h2>Sign In</h2>
          <p>Access your account to continue playing</p>
        </div>
        
        <?php if (isset($open_class->error)): ?>
          <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo $open_class->error; ?>
          </div>
        <?php endif; ?>

        <form class="login-form" action="" method="POST">
          <div class="form-group">
            <label for="login_username">
              <i class="fas fa-user"></i>
              Username
            </label>
            <input type="text" id="login_username" name="login_username" placeholder="Enter your username" required>
          </div>

          <div class="form-group">
            <label for="login_password">
              <i class="fas fa-lock"></i>
              Password
            </label>
            <input type="password" id="login_password" name="login_password" placeholder="Enter your password" required>
          </div>

          <button type="submit" name="login_btn" class="btn-login">
            <i class="fas fa-sign-in-alt"></i>
            Sign In
          </button>
        </form>

        <div class="login-footer">
          <p>Don't have an account? <a href="join">Create one here</a></p>
          <p>Forgot your password? <a href="recoverpassword">Reset it here</a></p>
        </div>
      </div>

      <div class="login-benefits">
        <h3>Game Features</h3>
        <div class="benefit">
          <i class="fas fa-swords"></i>
          <div>
            <h4>Epic PvP Combat</h4>
            <p>Engage in thrilling player vs player battles with skill-based combat</p>
          </div>
        </div>
        <div class="benefit">
          <i class="fas fa-users"></i>
          <div>
            <h4>Guild System</h4>
            <p>Join or create guilds and participate in massive guild wars</p>
          </div>
        </div>
        <div class="benefit">
          <i class="fas fa-trophy"></i>
          <div>
            <h4>Weekly Events</h4>
            <p>Compete in events and climb the leaderboards for rewards</p>
          </div>
        </div>
        <div class="benefit">
          <i class="fas fa-download"></i>
          <div>
            <h4>Free Download</h4>
            <p>Get the game client and start playing immediately</p>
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
