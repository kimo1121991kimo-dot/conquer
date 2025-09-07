<?php

class EnhancedRanking extends functions_class {
    
    // Get rankings by different criteria
    public function getRankingByType($type = 'level', $limit = 50, $offset = 0) {
        $connection = $this->Connection();
        
        $orderBy = '';
        switch($type) {
            case 'level':
                $orderBy = 'Level DESC, ConquerPoints DESC';
                break;
            case 'cps':
                $orderBy = 'ConquerPoints DESC, Level DESC';
                break;
            case 'vip':
                $orderBy = 'VIPLevel DESC, Level DESC';
                break;
            case 'class':
                $orderBy = 'Class ASC, Level DESC';
                break;
            default:
                $orderBy = 'Level DESC, ConquerPoints DESC';
        }
        
        try {
            $stmt = $connection->prepare("
                SELECT Name, ConquerPoints, Level, Face, Class, VIPLevel 
                FROM entities 
                WHERE Level > 1 
                ORDER BY $orderBy 
                LIMIT :limit OFFSET :offset
            ");
            
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return [];
        }
    }
    
    // Search players by name
    public function searchPlayers($searchTerm, $limit = 20) {
        $connection = $this->Connection();
        
        try {
            $stmt = $connection->prepare("
                SELECT Name, ConquerPoints, Level, Face, Class, VIPLevel 
                FROM entities 
                WHERE Name LIKE :search 
                ORDER BY Level DESC, ConquerPoints DESC 
                LIMIT :limit
            ");
            
            $searchParam = '%' . $searchTerm . '%';
            $stmt->bindParam(':search', $searchParam);
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return [];
        }
    }
    
    // Get player count for pagination
    public function getPlayerCount() {
        $connection = $this->Connection();
        
        try {
            $stmt = $connection->prepare("SELECT COUNT(*) as total FROM entities WHERE Level > 1");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'];
        } catch(Exception $e) {
            return 0;
        }
    }
    
    // Get class statistics
    public function getClassStats() {
        $connection = $this->Connection();
        
        try {
            $stmt = $connection->prepare("
                SELECT Class, COUNT(*) as count, AVG(Level) as avg_level 
                FROM entities 
                WHERE Level > 1 
                GROUP BY Class 
                ORDER BY count DESC
            ");
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return [];
        }
    }
    
    // Get server statistics
    public function getServerStats() {
        $connection = $this->Connection();
        
        try {
            $stmt = $connection->prepare("
                SELECT 
                    COUNT(*) as total_players,
                    MAX(Level) as highest_level,
                    MAX(ConquerPoints) as highest_cps,
                    AVG(Level) as avg_level,
                    COUNT(CASE WHEN VIPLevel > 0 THEN 1 END) as vip_players
                FROM entities 
                WHERE Level > 1
            ");
            $stmt->execute();
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(Exception $e) {
            return [
                'total_players' => 0,
                'highest_level' => 0,
                'highest_cps' => 0,
                'avg_level' => 0,
                'vip_players' => 0
            ];
        }
    }
    
    // Render enhanced ranking display
    public function renderRanking($players, $type = 'level', $startRank = 1) {
        if (empty($players)) {
            echo '<div class="ranking-empty">
                    <i class="fas fa-users-slash"></i>
                    <h3>No Players Found</h3>
                    <p>No players match your criteria.</p>
                  </div>';
            return;
        }
        
        echo '<div class="player-rank-box">';
        
        $currentRank = $startRank;
        foreach ($players as $player) {
            $playerClass = classs($player['Class']);
            $classSlug = strtolower(str_replace(' ', '-', $playerClass));
            $isTop3 = $currentRank <= 3;
            $isTopPlayer = $currentRank == 1;
            
            echo '<div class="player-rank-card ' . ($isTopPlayer ? 'top-player' : '') . ' class-' . $classSlug . '">';
            
            // Rank number badge
            echo '<div class="rank-number ' . ($isTop3 ? 'top3' : '') . '">' . $currentRank . '</div>';
            
            // Player avatar
            echo '<img src="inc/image/faces/' . $player['Face'] . '.jpg" 
                       class="player-avatar" 
                       alt="' . htmlspecialchars($player['Name']) . ' Avatar" 
                       onerror="this.src=\'inc/image/faces/avatar.png\'">';
            
            // Player name
            echo '<h4 class="player-name">
                    <i class="fas fa-user"></i> 
                    ' . htmlspecialchars($player['Name']) . '
                  </h4>';
            
            // Player stats
            echo '<ul class="player-rank-list">';
            echo '<li class="class-' . $classSlug . '">
                    <i class="fas fa-shield-alt"></i> 
                    Class: <strong>' . $playerClass . '</strong>
                  </li>';
            echo '<li>
                    <i class="fas fa-level-up-alt"></i> 
                    Level: <strong>' . number_format($player['Level']) . '</strong>
                  </li>';
            echo '<li>
                    <i class="fas fa-gem"></i> 
                    CPs: <strong>' . number_format($player['ConquerPoints']) . '</strong>
                  </li>';
            
            if ($player['VIPLevel'] > 0) {
                echo '<li>
                        <i class="fas fa-crown"></i> 
                        VIP Level: <strong>' . $player['VIPLevel'] . '</strong>
                      </li>';
            }
            
            echo '</ul>';
            echo '</div>';
            
            $currentRank++;
        }
        
        echo '</div>';
    }
}

?>
