
<?php
require 'system/php_func/func.class.php';
$pageTitle = $open_DB_Class->servername . ' | Store';
require 'system/header.php';
?>
<center>
    <div class="download_table" id="download_table_show">
        <table width="50%">
            <tr>
                <th>Number</th>
                <th>Hosting</th>
                <th>Size</th>
                <th>Name</th>
                <th>download</th>
            </tr>
            <tr>
                <td>1</td>
                <td>Media Fire</td>
                <td>1.5: GB</td>
                <td>Client</td>
                <td><a href="<?php echo $open_DB_Class->C_MediaFire; ?>" target="_blank"><i class="fas fa-file-download"></i> Dwonload</a></td>
            </tr>
            <tr>
                <td>1</td>
                <td>Media Fire</td>
                <td>84 : MB</td>
                <td>Patch</td>
                <td><a href="<?php echo $open_DB_Class->C_MediaFire; ?>" target="_blank"><i class="fas fa-file-download"></i> Dwonload</a></td>
            </tr>
        </table>
    </div>
</center>
<section class="hero">
  <video class="bg-video" autoplay muted loop playsinline poster="images/logo/bg-chaos.png">
    <source src="images/logo/header_vid.webm" type="video/webm">
  </video>
  <div class="content">
    <img src="images/logo/logo.png" alt="<?php echo $open_DB_Class->servername; ?>" style="height:72px; width:auto; margin-bottom:12px; filter: drop-shadow(0 4px 24px rgba(0,0,0,0.6));">
    <h1>Game Store</h1>
    <div class="actions">
      <a class="btn btn-primary-modern" id="download_btn" href="#">Download Game</a>
      <a class="btn btn-ghost" href="accounts">Login Account</a>
    </div>
  </div>
 </section>
    <main id="main-content" class="section">
        <div class="container-modern">
            <h2 class="section-title">Game Store</h2>
            <p style="text-align: center; color: var(--muted); margin-bottom: 40px;">Purchase premium items and packages to enhance your gaming experience</p>
            
            <div class="store-grid">
                <div class="store-card">
                    <div class="store-item-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h3>CPS Package</h3>
                    <p class="store-price">$1.00</p>
                    <p class="store-description">1,000,000 Conquer Points</p>
                    <a href="#" class="btn btn-primary-modern"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                </div>

                <div class="store-card store-featured">
                    <div class="store-badge">Most Popular</div>
                    <div class="store-item-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                    <h3>VIP 6</h3>
                    <p class="store-price">$5.00</p>
                    <p class="store-description">30 Days VIP 6 Status</p>
                    <a href="#" class="btn btn-primary-modern"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                </div>

                <div class="store-card">
                    <div class="store-item-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>VIP 7</h3>
                    <p class="store-price">$20.00</p>
                    <p class="store-description">30 Days VIP 7 Status</p>
                    <a href="#" class="btn btn-primary-modern"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                </div>

                <div class="store-card">
                    <div class="store-item-icon">
                        <i class="fas fa-magic"></i>
                    </div>
                    <h3>Anima P18</h3>
                    <p class="store-price">$25.00</p>
                    <p class="store-description">Powerful Enhancement Item</p>
                    <a href="#" class="btn btn-primary-modern"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                </div>

                <div class="store-card">
                    <div class="store-item-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3>Runes+9 Strike Booster</h3>
                    <p class="store-price">$30.00</p>
                    <p class="store-description">Enhanced Runes Package</p>
                    <a href="#" class="btn btn-primary-modern"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                </div>

                <div class="store-card">
                    <div class="store-item-icon">
                        <i class="fas fa-coins"></i>
                    </div>
                    <h3>Mega CPS</h3>
                    <p class="store-price">$10.00</p>
                    <p class="store-description">10,000,000 Conquer Points</p>
                    <a href="#" class="btn btn-primary-modern"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                </div>

                <div class="store-card">
                    <div class="store-item-icon">
                        <i class="fas fa-chess-king"></i>
                    </div>
                    <h3>King Title</h3>
                    <p class="store-price">$50.00</p>
                    <p class="store-description">30 Days King Status</p>
                    <a href="#" class="btn btn-primary-modern"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                </div>

                <div class="store-card">
                    <div class="store-item-icon">
                        <i class="fas fa-chess-queen"></i>
                    </div>
                    <h3>Princess Title</h3>
                    <p class="store-price">$15.00</p>
                    <p class="store-description">30 Days Princess Status</p>
                    <a href="#" class="btn btn-primary-modern"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                </div>

                <div class="store-card">
                    <div class="store-item-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h3>Holy Grail</h3>
                    <p class="store-price">$25.00</p>
                    <p class="store-description">Legendary Equipment Item</p>
                    <a href="#" class="btn btn-primary-modern"><i class="fas fa-shopping-cart"></i> Buy Now</a>
                </div>
            </div>
        </div>
    </main>
<br>
<br>
<br>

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
