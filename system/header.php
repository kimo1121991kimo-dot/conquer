
<!DOCTYPE html>
<html lang="en" oncontextmenu="return false">
  <head>  <!-- Ali Radwan MyConquer -->
  <link rel = "icon" href="../images/icon/icon.png" type = "image/x-icon">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="MyConquer Online - Free MMORPG Game Server. Experience enhanced gameplay, unique events, and join our active community of players.">  
  <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/media.css">
    <link rel="stylesheet" href="../css/accessibility-fixes.css">
    <link rel="stylesheet" href="../css/layout-fixes.css">
    <link rel="stylesheet" href="../css/modern.css">
    <title><?php echo isset($pageTitle) ? $pageTitle : ($open_DB_Class->servername . ' | A Free Online Game'); ?></title>
    <script src="https://kit.fontawesome.com/05158f1ae4.js" crossorigin="anonymous"></script>
  </head>
<body>
  <a href="#main-content" class="skip-link">Skip to main content</a>
  <header class="site-header" id="header">
    <div class="topbar">
      <ul class="server-info-list-box">
        <li class="server-info-item"><?php echo $open_class->server_info_func_online();?></li>
        <li class="server-info-item"><?php echo $open_class->server_info_func_accounts();?></li>
        <li class="server-info-item"><?php echo $open_class->stauts;?></li>
      </ul>
    </div>
    <nav class="navbar navbar-expand-lg navbar-dark mainnav">
      <div class="container">
        <a class="navbar-brand" href="../home">
          <img src="../images/logo/logo.png" alt="<?php echo $open_DB_Class->servername; ?> logo">
          <?php echo $open_DB_Class->servername; ?>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-menu" aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbar-menu">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item d-flex align-items-center mr-2">
              <span class="badge-online" title="Players Online">
                <i class="fas fa-circle"></i>
                <?php echo $open_class->server_info_func_online();?>
              </span>
            </li>
            <li class="nav-item"><a class="nav-link" href="../home">Overview</a></li>
            <li class="nav-item"><a class="nav-link" href="../download">Download</a></li>
            <li class="nav-item"><a class="nav-link" href="../ranking">Ranks</a></li>
            <li class="nav-item"><a class="nav-link" href="../events">Events</a></li>
            <li class="nav-item"><a class="nav-link" href="<?php echo $open_DB_Class->Voteinglink; ?>" target="_blank">Voting</a></li>
            <li class="nav-item"><a class="nav-link" href="../store">Store</a></li>
            <li class="nav-item"><a class="nav-link cta" href="../join">Sign Up</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
  <!-- Ali Radwan MyConquer -->