<?php
require 'system/php_func/func.class.php';
require 'inc/optionrank.php';
?>
<?php $pageTitle = $open_DB_Class->servername . ' | Download Game Files'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Download MyConquer Online game client and patch files from MediaFire and Mega hosting services.">
  <link rel="icon" href="images/icon/icon.png" type="image/x-icon">
  <link rel="stylesheet" href="css/bootstrap.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/media.css">
  <link rel="stylesheet" href="css/accessibility-fixes.css">
  <link rel="stylesheet" href="css/layout-fixes.css">
  <link rel="stylesheet" href="css/modern.css">
  <link rel="stylesheet" href="css/download-page.css">
  <script src="https://kit.fontawesome.com/05158f1ae4.js" crossorigin="anonymous"></script>
  <title><?php echo $pageTitle; ?></title>
</head>
<body>
  <?php include 'system/header.php'; ?>

<center>
  <main id="main-content" class="section">
    <div class="news">
        <h1>Download Game Files</h1>
        <p>Choose your preferred hosting service to download the game client and patch files.</p>
    </div>
    
    <div class="container-modern">
      <div class="download-table-container">
        <table class="download-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Hosting</th>
              <th>Size</th>
              <th>Type</th>
              <th>Download</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td><i class="fas fa-cloud"></i> Media Fire</td>
              <td>1.5 GB</td>
              <td><span class="file-type client">Client</span></td>
              <td><a href="<?php echo $open_DB_Class->C_MediaFire; ?>" target="_blank" class="btn btn-primary-modern"><i class="fas fa-download"></i> Download</a></td>
            </tr>
            <tr>
              <td>2</td>
              <td><i class="fas fa-cloud"></i> Media Fire</td>
              <td>84 MB</td>
              <td><span class="file-type patch">Patch</span></td>
              <td><a href="<?php echo $open_DB_Class->P_MediaFire; ?>" target="_blank" class="btn btn-primary-modern"><i class="fas fa-download"></i> Download</a></td>
            </tr>
            <tr>
              <td>3</td>
              <td><i class="fas fa-server"></i> Mega</td>
              <td>1.5 GB</td>
              <td><span class="file-type client">Client</span></td>
              <td><a href="<?php echo $open_DB_Class->C_Mega; ?>" target="_blank" class="btn btn-primary-modern"><i class="fas fa-download"></i> Download</a></td>
            </tr>
            <tr>
              <td>4</td>
              <td><i class="fas fa-server"></i> Mega</td>
              <td>84 MB</td>
              <td><span class="file-type patch">Patch</span></td>
              <td><a href="<?php echo $open_DB_Class->P_Mega; ?>" target="_blank" class="btn btn-primary-modern"><i class="fas fa-download"></i> Download</a></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div style="margin: 40px 0;">
      <h2>Installation Instructions</h2>
      <div style="text-align: left; max-width: 800px; margin: 0 auto; background: rgba(255,255,255,0.1); padding: 20px; border-radius: 8px;">
        <ol style="color: #fff; line-height: 1.8;">
          <li><strong>Download the Client:</strong> Choose either MediaFire or Mega to download the full game client (1.5 GB)</li>
          <li><strong>Install the Game:</strong> Extract and run the installer from the downloaded client file</li>
          <li><strong>Download the Patch:</strong> Get the latest patch file (84 MB) from your preferred hosting service</li>
          <li><strong>Apply the Patch:</strong> Extract the patch to your game installation directory</li>
          <li><strong>Start Playing:</strong> Launch the game and enjoy!</li>
        </ol>
      </div>
    </div>

    <div style="margin: 40px 0;">
      <h2>System Requirements</h2>
      <div style="text-align: left; max-width: 800px; margin: 0 auto; background: rgba(255,255,255,0.1); padding: 20px; border-radius: 8px;">
        <div style="color: #fff; line-height: 1.8;">
          <h3>Minimum Requirements:</h3>
          <ul>
            <li>Windows 7/8/10/11</li>
            <li>2 GB RAM</li>
            <li>DirectX 9.0c compatible graphics card</li>
            <li>2 GB free disk space</li>
            <li>Broadband Internet connection</li>
          </ul>
          
          <h3>Recommended Requirements:</h3>
          <ul>
            <li>Windows 10/11</li>
            <li>4 GB RAM</li>
            <li>DirectX 11 compatible graphics card</li>
            <li>4 GB free disk space</li>
            <li>High-speed Internet connection</li>
          </ul>
        </div>
      </div>
    </div>

    <div style="margin: 40px 0;">
      <p style="color: #fff; font-size: 18px;">
        Need help with installation? <a href="#" style="color: #4da6ff;">Contact our support team</a> or 
        join our <a href="https://discord.gg/uYaCsM78" target="_blank" style="color: #4da6ff;">Discord server</a> for assistance.
      </p>
    </div>

  </main>
</center>

<!-- Start Js File By Ali Radwan !-->
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/jquery-3.3.1.js"></script>
<script src="js/js.js"></script>
<script src="js/bootstrap.min.js"></script>
<!-- End Js File By Ali Radwan  !-->

<?php include 'system/footer.php'; ?>
</body>
</html>
