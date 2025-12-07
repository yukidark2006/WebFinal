<?php
/*
Template Name: About Games
*/

include('db_connect.php');

// Start session for password protection
session_start();

// Set your password here (change this to whatever you want)
define('LEADERBOARD_PASSWORD', 'Echoes26');

// Handle password submission
$passwordError = "";
if (isset($_POST['unlock_leaderboard'])) {
    $enteredPassword = $_POST['leaderboard_password'];
    if ($enteredPassword === LEADERBOARD_PASSWORD) {
        $_SESSION['leaderboard_unlocked'] = true;
    } else {
        $passwordError = " Incorrect password. Please try again.";
    }
}

// Handle logout
if (isset($_POST['lock_leaderboard'])) {
    unset($_SESSION['leaderboard_unlocked']);
}

// Check if leaderboard is unlocked
$isUnlocked = isset($_SESSION['leaderboard_unlocked']) && $_SESSION['leaderboard_unlocked'] === true;

// ===== DATA STRUCTURE 1: MAX HEAP CLASS =====
class MaxHeap {
    private $heap = [];
    
    // Insert a new score into the heap - O(log n)
    public function insert($username, $score) {
        $this->heap[] = ['username' => $username, 'score' => $score];
        $this->heapifyUp(count($this->heap) - 1);
    }
    
    // Heapify up - maintain max heap property
    private function heapifyUp($index) {
        while ($index > 0) {
            $parentIndex = floor(($index - 1) / 2);
            if ($this->heap[$index]['score'] > $this->heap[$parentIndex]['score']) {
                $this->swap($index, $parentIndex);
                $index = $parentIndex;
            } else {
                break;
            }
        }
    }
    
    // Get top N scores - O(k) where k = n
    public function getTopN($n) {
        return array_slice($this->heap, 0, $n);
    }
    
    // Swap two elements
    private function swap($i, $j) {
        $temp = $this->heap[$i];
        $this->heap[$i] = $this->heap[$j];
        $this->heap[$j] = $temp;
    }
    
    // Build heap from array - O(n)
    public function buildHeap($data) {
        $this->heap = $data;
        for ($i = floor(count($this->heap) / 2); $i >= 0; $i--) {
            $this->heapifyDown($i);
        }
    }
    
    // Heapify down - maintain max heap property
    private function heapifyDown($index) {
        $size = count($this->heap);
        while (true) {
            $largest = $index;
            $left = 2 * $index + 1;
            $right = 2 * $index + 2;
            
            if ($left < $size && $this->heap[$left]['score'] > $this->heap[$largest]['score']) {
                $largest = $left;
            }
            if ($right < $size && $this->heap[$right]['score'] > $this->heap[$largest]['score']) {
                $largest = $right;
            }
            if ($largest !== $index) {
                $this->swap($index, $largest);
                $index = $largest;
            } else {
                break;
            }
        }
    }
}

// ===== DATA STRUCTURE 2: HASH TABLE CLASS =====
class HashTable {
    private $table = [];
    private $size = 100;
    
    // Hash function - converts string to index
    private function hash($key) {
        $hash = 0;
        for ($i = 0; $i < strlen($key); $i++) {
            $hash = ($hash + ord($key[$i]) * ($i + 1)) % $this->size;
        }
        return $hash;
    }
    
    // Insert key-value pair - O(1) average case
    // Uses CHAINING for collision resolution
    public function insert($key, $value) {
        $index = $this->hash($key);
        if (!isset($this->table[$index])) {
            $this->table[$index] = [];
        }
        
        // Check if key already exists (update)
        foreach ($this->table[$index] as &$item) {
            if ($item['key'] === $key) {
                $item['value'] = $value;
                return;
            }
        }
        
        // Add new entry (collision resolution via chaining)
        $this->table[$index][] = ['key' => $key, 'value' => $value];
    }
    
    // Search for a key - O(1) average case
    public function search($key) {
        $index = $this->hash($key);
        if (isset($this->table[$index])) {
            foreach ($this->table[$index] as $item) {
                if ($item['key'] === $key) {
                    return $item['value'];
                }
            }
        }
        return null;
    }
}

// ===== HANDLE SCORE SUBMISSION (only if unlocked) =====
$message = "";
if ($isUnlocked && isset($_POST['submit_score'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $score = intval($_POST['score']);
    
    if ($score > 0) {
        $query = "INSERT INTO leaderboard (username, score) VALUES ('$username', $score)";
        if (mysqli_query($conn, $query)) {
            $message = " Score submitted successfully!";
        } else {
            $message = " Error: " . mysqli_error($conn);
        }
    } else {
        $message = " Please enter a valid score.";
    }
}

// ===== LOAD DATA AND BUILD DSA STRUCTURES (only if unlocked) =====
$heap = new MaxHeap();
$hashTable = new HashTable();
$top10 = [];
$searchResult = "";

if ($isUnlocked) {
    // Fetch all scores from database
    $result = mysqli_query($conn, "SELECT username, score FROM leaderboard ORDER BY score DESC");
    $allScores = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $allScores[] = $row;
        $hashTable->insert($row['username'], $row['score']);
    }

    // Build heap from data - O(n) complexity
    $heap->buildHeap($allScores);
    $top10 = $heap->getTopN(10);

    // Handle player search using Hash Table
    if (isset($_POST['search_player'])) {
        $searchName = mysqli_real_escape_string($conn, $_POST['search_name']);
        $playerScore = $hashTable->search($searchName);
        
        if ($playerScore !== null) {
            // Find rank
            $rank = 1;
            foreach ($allScores as $player) {
                if ($player['username'] === $searchName) {
                    break;
                }
                $rank++;
            }
            $searchResult = " $searchName | Score: $playerScore | Rank: #$rank";
        } else {
            $searchResult = " Player not found.";
        }
    }
}
?>

<?php get_header(); ?>

<main class="aboutgames-main">
    <h1 class="page-title">About My Games</h1>
    <p class="intro-text">Each game I create is designed to push creativity and challenge the player's reflexes.</p>
    <p class="intro-text">This site is a space to share my ideas, progress, and love for game design.</p>
    
    <!-- GAME LORE SECTION (Always visible) -->
    <section class="game-lore">
        <div class="lore-card">
            <h2> Echoes of the Forest</h2>
            <p>
                Deep within the ancient woods lies a mystery that has haunted travelers for centuries. 
                You awaken alone, disoriented, with only two weapons by your side. The forest whispers 
                secrets of those who came before, and terrifying creatures lurk in every shadow.
            </p>
            <p>
                As you venture deeper, you'll discover powerful weapons left behind by fallen warriors. 
                Each step brings you closer to the truth — but can you survive long enough to escape? 
                Or will you become another echo in the forest's endless night?
            </p>
        </div>
    </section>

    <!-- LEADERBOARD SECTION WITH PASSWORD PROTECTION -->
    <section class="leaderboard-section">
        <h2 class="section-title"> Leaderboard - Top Players</h2>
        
        <?php if (!$isUnlocked): ?>
            <!-- PASSWORD PROMPT -->
            <div class="password-prompt">
                <p class="lock-message"> This leaderboard is password protected.</p>
                <p class="lock-description">Enter the password to view scores, submit your score, and search rankings.</p>
                
                <form method="POST" class="password-form">
                    <input type="password" name="leaderboard_password" placeholder="Enter Password" required>
                    <button type="submit" name="unlock_leaderboard"> Unlock Leaderboard</button>
                </form>
                
                <?php if (!empty($passwordError)): ?>
                    <p class="password-error"><?php echo $passwordError; ?></p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <!-- UNLOCKED LEADERBOARD CONTENT -->
            <div class="leaderboard-unlocked">
                <div class="unlock-header">
                    <p class="unlock-message"> Leaderboard Unlocked</p>
                    <form method="POST" style="display: inline;">
                        <button type="submit" name="lock_leaderboard" class="lock-button"> Lock</button>
                    </form>
                </div>
                
                <p class="dsa-note">
                    <em>Powered by Max Heap & Hash Table data structures for efficient score management</em>
                </p>
                
                <?php if (!empty($message)): ?>
                    <p class="message"><?php echo $message; ?></p>
                <?php endif; ?>

                <!-- TOP 10 DISPLAY (Using Max Heap) -->
                <div class="top-players">
                    <h3> Top 10 Scores</h3>
                    <?php if (!empty($top10)): ?>
                        <table class="leaderboard-table">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Player</th>
                                    <th>Score</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($top10 as $index => $player): ?>
                                    <tr class="<?php echo $index === 0 ? 'first-place' : ''; ?>">
                                        <td>
                                            <?php 
                                            if ($index === 0) echo '1st';
                                            elseif ($index === 1) echo '2nd';
                                            elseif ($index === 2) echo '3rd';
                                            else echo '#' . ($index + 1);
                                            ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($player['username']); ?></td>
                                        <td><?php echo number_format($player['score']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="empty-message">No scores yet. Be the first champion!</p>
                    <?php endif; ?>
                </div>

                <!-- SUBMIT SCORE FORM -->
                <div class="submit-score">
                    <h3> Submit Your Score</h3>
                    <form method="POST" class="score-form">
                        <input type="text" name="username" placeholder="Your Username" required>
                        <input type="number" name="score" placeholder="Your Score" min="1" required>
                        <button type="submit" name="submit_score">Submit Score</button>
                    </form>
                </div>

                <!-- SEARCH PLAYER (Using Hash Table) -->
                <div class="search-player">
                    <h3> Search Your Rank</h3>
                    <p class="search-description">Uses Hash Table for O(1) lookup time</p>
                    <form method="POST" class="search-form">
                        <input type="text" name="search_name" placeholder="Enter Username" required>
                        <button type="submit" name="search_player">Search</button>
                    </form>
                    <?php if (!empty($searchResult)): ?>
                        <p class="search-result"><?php echo $searchResult; ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </section>
</main>

<style>
/* Password Protection Styles */
.password-prompt {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 40px;
    border-radius: 15px;
    text-align: center;
    max-width: 500px;
    margin: 30px auto;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.lock-message {
    font-size: 1.4em;
    color: white;
    margin-bottom: 10px;
    font-weight: bold;
}

.lock-description {
    color: rgba(255,255,255,0.9);
    margin-bottom: 25px;
    font-size: 1.05em;
}

.password-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
    align-items: center;
}

.password-form input {
    padding: 15px 20px;
    border: none;
    border-radius: 8px;
    font-size: 1.1em;
    width: 80%;
    max-width: 300px;
    text-align: center;
}

.password-form button {
    padding: 15px 35px;
    background: white;
    color: #667eea;
    border: none;
    border-radius: 8px;
    font-size: 1.1em;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
}

.password-form button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.password-error {
    color: #ffcccc;
    margin-top: 15px;
    font-weight: bold;
}

.unlock-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #e8f5e9;
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.unlock-message {
    color: #2e7d32;
    font-weight: bold;
    margin: 0;
}

.lock-button {
    padding: 8px 16px;
    background: #f44336;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 0.9em;
    transition: background 0.3s ease;
}

.lock-button:hover {
    background: #d32f2f;
}
</style>

<?php get_footer(); ?>
