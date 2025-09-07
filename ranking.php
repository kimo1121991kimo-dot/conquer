<?php
require 'system/php_func/func.class.php';
require 'system/php_func/enhanced_ranking.class.php';
require 'inc/optionrank.php';

// Initialize ranking class
$ranking = new EnhancedRanking();

// Get parameters
$type = isset($_GET['type']) ? $_GET['type'] : 'level';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$limit = 20; // Players per page
$offset = ($page - 1) * $limit;

// Get data
if (!empty($search)) {
    $players = $ranking->searchPlayers($search, 50);
    $totalPlayers = count($players);
    $totalPages = 1;
} else {
    $players = $ranking->getRankingByType($type, $limit, $offset);
    $totalPlayers = $ranking->getPlayerCount();
    $totalPages = ceil($totalPlayers / $limit);
}

$serverStats = $ranking->getServerStats();
$classStats = $ranking->getClassStats();
?>
<?php $pageTitle = $open_DB_Class->servername . ' | Player Rankings'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo $open_DB_Class->servername; ?> Player Rankings - View top players by level, CPs, VIP status and more.">
    <link rel="icon" href="images/icon/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/media.css">
    <link rel="stylesheet" href="css/accessibility-fixes.css">
    <link rel="stylesheet" href="css/layout-fixes.css">
    <link rel="stylesheet" href="css/modern.css">
    <link rel="stylesheet" href="css/ranking-styles.css">
    <script src="https://kit.fontawesome.com/05158f1ae4.js" crossorigin="anonymous"></script>
    <title><?php echo $open_DB_Class->servername; ?> | Player Rankings</title>
</head>
<body>
    <a href="#main-content" class="skip-link">Skip to main content</a>
    <?php include 'system/header.php'; ?>

    <div class="ranking-container">
        <main id="main-content">
            <!-- Header Section -->
            <div class="ranking-header">
                <h1><i class="fas fa-trophy"></i> Player Rankings</h1>
                <p>Compete with the best players in <?php echo $open_DB_Class->servername; ?></p>
            </div>

            <!-- Server Statistics -->
            <div class="content-center">
                <div class="row">
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-users"></i></div>
                            <div class="stat-info">
                                <h3><?php echo number_format($serverStats['total_players']); ?></h3>
                                <p>Total Players</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-level-up-alt"></i></div>
                            <div class="stat-info">
                                <h3><?php echo number_format($serverStats['highest_level']); ?></h3>
                                <p>Highest Level</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-gem"></i></div>
                            <div class="stat-info">
                                <h3><?php echo number_format($serverStats['highest_cps']); ?></h3>
                                <p>Highest CPs</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="stat-card">
                            <div class="stat-icon"><i class="fas fa-crown"></i></div>
                            <div class="stat-info">
                                <h3><?php echo number_format($serverStats['vip_players']); ?></h3>
                                <p>VIP Players</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search and Filters -->
            <div class="ranking-controls">
                <div class="search-container">
                    <form method="GET" action="ranking">
                        <div class="search-box">
                            <input type="text" name="search" placeholder="Search player name..." 
                                   value="<?php echo htmlspecialchars($search); ?>" class="form-control">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Search
                            </button>
                        </div>
                        <?php if (!empty($search)): ?>
                            <a href="ranking" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Clear Search
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <?php if (empty($search)): ?>
                    <div class="ranking-tabs">
                        <button class="ranking-tab <?php echo $type == 'level' ? 'active' : ''; ?>" 
                                onclick="window.location.href='ranking?type=level'">
                            <i class="fas fa-level-up-alt"></i> By Level
                        </button>
                        <button class="ranking-tab <?php echo $type == 'cps' ? 'active' : ''; ?>" 
                                onclick="window.location.href='ranking?type=cps'">
                            <i class="fas fa-gem"></i> By CPs
                        </button>
                        <button class="ranking-tab <?php echo $type == 'vip' ? 'active' : ''; ?>" 
                                onclick="window.location.href='ranking?type=vip'">
                            <i class="fas fa-crown"></i> By VIP
                        </button>
                        <button class="ranking-tab <?php echo $type == 'class' ? 'active' : ''; ?>" 
                                onclick="window.location.href='ranking?type=class'">
                            <i class="fas fa-shield-alt"></i> By Class
                        </button>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Rankings Display -->
            <div class="player-rank-continer">
                <?php 
                if (!empty($search)) {
                    echo '<h2 class="text-center text-white mb-4">Search Results for "' . htmlspecialchars($search) . '"</h2>';
                }
                
                $startRank = empty($search) ? $offset + 1 : 1;
                $ranking->renderRanking($players, $type, $startRank); 
                ?>
            </div>

            <!-- Pagination -->
            <?php if (empty($search) && $totalPages > 1): ?>
                <div class="pagination-container">
                    <nav aria-label="Rankings pagination">
                        <ul class="pagination justify-content-center">
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="ranking?type=<?php echo $type; ?>&page=<?php echo $page-1; ?>">
                                        <i class="fas fa-chevron-left"></i> Previous
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php
                            $startPage = max(1, $page - 2);
                            $endPage = min($totalPages, $page + 2);
                            
                            for ($i = $startPage; $i <= $endPage; $i++): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="ranking?type=<?php echo $type; ?>&page=<?php echo $i; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="ranking?type=<?php echo $type; ?>&page=<?php echo $page+1; ?>">
                                        Next <i class="fas fa-chevron-right"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                    
                    <div class="pagination-info text-center text-white">
                        Showing <?php echo number_format($offset + 1); ?> - 
                        <?php echo number_format(min($offset + $limit, $totalPlayers)); ?> 
                        of <?php echo number_format($totalPlayers); ?> players
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- Fixed Sidebar Navigation -->
    <div class="sidenav">
        <a href="https://www.facebook.com/ali.radwan.khalifa/" target="_blank" title="Treasure Mall" class="enterpoker">
            <img src="https://hw.99.com/uploads/co/images/2019/icons/treasuremall01.png?v1" alt="Treasure Mall">
        </a>
        <a href="https://www.facebook.com/ali.radwan.khalifa/" target="_blank" title="Event Center" class="enterpoker">
            <img src="https://hw.99.com/uploads/co/images/2019/icons/eventcenter.png?v1" alt="Event Center">
        </a>
        <a href="https://www.facebook.com/ali.radwan.khalifa/" target="_blank" title="FACEBOOK" class="enterpoker">
            <img src="https://www.facebook.com/ali.radwan.khalifa?locale=ar_AR" alt="FACEBOOK">
        </a>
        <a href="https://www.facebook.com/ali.radwan.khalifa/" target="_blank" title="SVIP Privilege" class="enterpoker">
            <img src="https://hw.99.com/uploads/co/images/2019/icons/svips.png?v1" alt="SVIP Privilege">
        </a>
        <a href="https://www.facebook.com/ali.radwan.khalifa/" target="_blank" title="Official Staff" class="enterpoker">
            <img src="https://hw.99.com/uploads/co/images/2019/icons/officialstaff.png?v1" alt="Official Staff">
        </a>
        <a href="https://www.facebook.com/ali.radwan.khalifa/" target="_blank" title="Suppliers Wanted" class="enterpoker">
            <img src="https://hw.99.com/uploads/co/images/2020/icon/suppliers_wanted.png?v1" alt="Suppliers Wanted">
        </a>
    </div>

    <?php include 'system/footer.php'; ?>

    <!-- Scripts -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/jquery-3.3.1.js"></script>
    <script src="js/js.js"></script>
    <script src="js/bootstrap.min.js"></script>

    <script>
    // Auto-refresh rankings every 5 minutes
    setTimeout(function() {
        location.reload();
    }, 300000);
    
    // Loading animation for tab switches
    $('.ranking-tab').click(function() {
        $(this).addClass('loading');
    });
    </script>

</body>
</html>