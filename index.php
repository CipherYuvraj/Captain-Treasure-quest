<?php
session_start();

// Initialize game state
if (!isset($_SESSION['level'])) {
    $_SESSION['level'] = 1;
    $_SESSION['score'] = 0;
    $_SESSION['grade'] = 4; // Default grade
}

// Handle grade selection
if (isset($_POST['set_grade'])) {
    $_SESSION['grade'] = intval($_POST['grade']);
    $_SESSION['level'] = 1;
    $_SESSION['score'] = 0;
}

// Handle level progression
if (isset($_POST['next_level'])) {
    $_SESSION['level']++;
    $_SESSION['score'] += 100;
}

// Reset game
if (isset($_POST['reset_game'])) {
    session_destroy();
    session_start();
    $_SESSION['level'] = 1;
    $_SESSION['score'] = 0;
    $_SESSION['grade'] = 4;
}

$currentLevel = $_SESSION['level'];
$currentScore = $_SESSION['score'];
$currentGrade = $_SESSION['grade'];

// Generate equation based on level and grade
function generateEquation($level, $grade) {
    $pirateObjects = [
        'gold' => ['🪙', 'gold doubloons'],
        'gems' => ['�', 'sparkling gems'], 
        'cannons' => ['⚫', 'iron cannonballs'],
        'chests' => ['🗝️', 'treasure keys'],
        'maps' => ['🗞️', 'map pieces'],
        'coins' => ['�', 'golden coins'],
        'jewels' => ['�', 'royal jewels'],
        'pearls' => ['⚪', 'ocean pearls']
    ];
    
    $objectKeys = array_keys($pirateObjects);
    $leftType = $objectKeys[array_rand($objectKeys)];
    $rightType = $objectKeys[array_rand($objectKeys)];
    $unknownType = $objectKeys[array_rand($objectKeys)];
    
    if ($level <= 3 || $grade <= 4) {
        // Simple: x + a = b
        $a = rand(1, 5);
        $x = rand(1, 8);
        $b = $a + $x;
        return [
            'type' => 'simple',
            'a' => $a,
            'x' => $x,
            'b' => $b,
            'leftObject' => $pirateObjects[$leftType][0],
            'leftName' => $pirateObjects[$leftType][1],
            'rightObject' => $pirateObjects[$rightType][0],
            'rightName' => $pirateObjects[$rightType][1],
            'unknownObject' => $pirateObjects[$unknownType][0],
            'unknownName' => $pirateObjects[$unknownType][1],
            'equation' => "$a + x = $b"
        ];
    } else if ($level <= 7) {
        // Medium: a + x = b
        $a = rand(2, 6);
        $x = rand(2, 9);
        $b = $a + $x;
        return [
            'type' => 'simple',
            'a' => $a,
            'x' => $x,
            'b' => $b,
            'leftObject' => $pirateObjects[$leftType][0],
            'leftName' => $pirateObjects[$leftType][1],
            'rightObject' => $pirateObjects[$rightType][0],
            'rightName' => $pirateObjects[$rightType][1],
            'unknownObject' => $pirateObjects[$unknownType][0],
            'unknownName' => $pirateObjects[$unknownType][1],
            'equation' => "$a + x = $b"
        ];
    } else {
        // Hard: 2x + c = d
        $c = rand(1, 3);
        $x = rand(1, 4);
        $d = (2 * $x) + $c;
        return [
            'type' => 'multiplier',
            'c' => $c,
            'x' => $x,
            'd' => $d,
            'multiplier' => 2,
            'leftObject' => $pirateObjects[$leftType][0],
            'leftName' => $pirateObjects[$leftType][1],
            'rightObject' => $pirateObjects[$rightType][0],
            'rightName' => $pirateObjects[$rightType][1],
            'unknownObject' => $pirateObjects[$unknownType][0],
            'unknownName' => $pirateObjects[$unknownType][1],
            'equation' => "2x + $c = $d"
        ];
    }
}

// Generate pirate story context for equation
function generatePirateStory($equation) {
    $stories = [
        'simple' => [
            "Captain Redbeard needs {b} gold doubloons to buy a treasure map! We already found {a} doubloons buried in the sand. How many more doubloons do we need to find?",
            "The pirate crew spotted {b} enemy ships on the horizon! We already have {a} cannons ready. How many more cannons do we need to prepare?",
            "To unlock the treasure chest, we need {b} magical gems! Our parrot Polly already collected {a} gems. How many more gems must we gather?",
            "The ship's cook needs {b} coconuts to make dinner for the crew! We found {a} coconuts on the beach. How many more do we need to collect?",
            "Captain needs {b} pieces of eight to pay the crew! The treasure chest contains {a} pieces. How many more pieces are needed?"
        ],
        'multiplier' => [
            "Each treasure chest contains 2 gold coins! We need {d} coins total, and we already have {c} loose coins. How many treasure chests must we find?",
            "Every cannonball weighs 2 pounds! Our ship can carry {d} pounds total, and we have {c} pounds of supplies. How many cannonballs can we load?",
            "Each island has 2 palm trees! We can see {d} palm trees in the distance, and {c} are on our current island. How many new islands are there?",
            "Every pirate has 2 hands for rowing! We need {d} hands total to row the ship, and {c} hands are busy with other tasks. How many pirates do we need?"
        ]
    ];
    
    $type = $equation['type'];
    $storyTemplates = $stories[$type];
    $selectedStory = $storyTemplates[array_rand($storyTemplates)];
    
    // Replace placeholders with actual values
    if ($type == 'simple') {
        $selectedStory = str_replace(['{a}', '{b}'], [$equation['a'], $equation['b']], $selectedStory);
    } else {
        $selectedStory = str_replace(['{c}', '{d}'], [$equation['c'], $equation['d']], $selectedStory);
    }
    
    return $selectedStory;
}

$equation = generateEquation($currentLevel, $currentGrade);
$pirateStory = generatePirateStory($equation);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🦊 Treasure Quest Algebra Adventure 🏴‍☠️</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Pirata+One&family=Baloo+2:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Baloo 2', cursive; 
            background: linear-gradient(135deg, #1e3a8a 0%, #3730a3 25%, #1e40af 50%, #075985 75%, #0c4a6e 100%);
            position: relative;
            overflow-x: hidden;
        }
        
        .pirate-font { font-family: 'Pirata One', cursive; }
        
        /* Animated Pirate Ship Background */
        .pirate-scene {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        
        .ocean-waves {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 200%;
            height: 200px;
            background: linear-gradient(to top, #065f46, #047857, #059669);
            border-radius: 50%;
            animation: wave 8s ease-in-out infinite;
        }
        
        @keyframes wave {
            0%, 100% { transform: translateX(-50%) rotate(0deg); }
            50% { transform: translateX(-50%) rotate(5deg); }
        }
        
        .pirate-ship {
            position: absolute;
            bottom: 120px;
            right: 10%;
            width: 120px;
            height: 80px;
            background: #8b4513;
            border-radius: 0 0 20px 20px;
            animation: shipFloat 6s ease-in-out infinite;
        }
        
        .ship-sail {
            position: absolute;
            top: -40px;
            left: 20px;
            width: 30px;
            height: 50px;
            background: #f3f4f6;
            border-radius: 10px;
            transform-origin: bottom;
            animation: sailWave 4s ease-in-out infinite;
        }
        
        .ship-mast {
            position: absolute;
            top: -60px;
            left: 35px;
            width: 3px;
            height: 70px;
            background: #92400e;
        }
        
        @keyframes shipFloat {
            0%, 100% { transform: translateY(0px) rotate(-1deg); }
            50% { transform: translateY(-10px) rotate(1deg); }
        }
        
        @keyframes sailWave {
            0%, 100% { transform: scaleX(1); }
            50% { transform: scaleX(1.1); }
        }
        
        .treasure-island {
            position: absolute;
            bottom: 100px;
            left: 5%;
            width: 100px;
            height: 60px;
            background: #16a34a;
            border-radius: 50%;
        }
        
        .palm-tree {
            position: absolute;
            top: -30px;
            left: 40px;
            width: 4px;
            height: 40px;
            background: #92400e;
        }
        
        .palm-leaves {
            position: absolute;
            top: -35px;
            left: 35px;
            font-size: 20px;
            color: #16a34a;
        }
        
        .floating-clouds {
            position: absolute;
            top: 20%;
            width: 100%;
            height: 100px;
        }
        
        .cloud {
            position: absolute;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 50px;
            animation: cloudFloat 20s linear infinite;
        }
        
        .cloud:before {
            content: '';
            position: absolute;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 50px;
        }
        
        .cloud1 {
            width: 60px;
            height: 30px;
            top: 20px;
            left: -60px;
            animation-delay: 0s;
        }
        
        .cloud1:before {
            width: 40px;
            height: 40px;
            top: -20px;
            left: 10px;
        }
        
        .cloud2 {
            width: 80px;
            height: 40px;
            top: 60px;
            left: -80px;
            animation-delay: -10s;
        }
        
        .cloud2:before {
            width: 50px;
            height: 50px;
            top: -25px;
            left: 15px;
        }
        
        @keyframes cloudFloat {
            0% { transform: translateX(-100px); }
            100% { transform: translateX(calc(100vw + 100px)); }
        }
        
        .stars {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 50%;
        }
        
        .star {
            position: absolute;
            color: #fbbf24;
            font-size: 12px;
            animation: twinkle 3s ease-in-out infinite;
        }
        
        @keyframes twinkle {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.2); }
        }
        
        .balance-scale {
            transition: transform 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            transform-origin: center center;
        }
        
        .scale-container {
            width: 600px;
            height: 400px;
            margin: 0 auto;
            position: relative;
            background: radial-gradient(circle at center, rgba(92, 64, 51, 0.9), rgba(69, 39, 160, 0.7));
            border-radius: 20px;
            border: 3px solid #8b4513;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }
        
        .pirate-scale-stand {
            background: linear-gradient(to bottom, #8b4513, #654321, #4a2c17);
            position: relative;
            width: 20px;
            height: 280px;
            margin: 0 auto;
            border-radius: 10px 10px 0 0;
            box-shadow: inset 0 0 10px rgba(0, 0, 0, 0.3);
        }
        
        .scale-base {
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 40px;
            background: linear-gradient(to bottom, #654321, #4a2c17);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.4);
        }
        
        .brass-top {
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 20px;
            background: linear-gradient(to bottom, #ffd700, #daa520);
            border-radius: 50%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }
        
        .balance-beam {
            width: 500px;
            height: 12px;
            background: linear-gradient(to bottom, #8b4513, #654321);
            border-radius: 6px;
            position: absolute;
            top: 140px;
            left: 50%;
            transform: translateX(-50%);
            transition: transform 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.4);
            border: 2px solid #4a2c17;
        }
        
        .rope-chain {
            position: absolute;
            top: -60px;
            width: 4px;
            height: 60px;
            background: repeating-linear-gradient(
                to bottom,
                #8b4513 0px,
                #8b4513 8px,
                #654321 8px,
                #654321 16px
            );
            border-radius: 2px;
        }
        
        .rope-left {
            left: -80px;
        }
        
        .rope-right {
            right: -80px;
        }
        
        .pirate-pan {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            position: absolute;
            top: -80px;
            padding: 12px;
            display: flex;
            flex-wrap: wrap;
            align-content: flex-start;
            justify-content: center;
            gap: 4px;
            overflow: hidden;
            box-sizing: border-box;
            background: radial-gradient(circle at 30% 30%, #ffd700, #daa520, #b8860b);
            border: 4px solid #8b4513;
            box-shadow: 
                inset 0 0 20px rgba(0, 0, 0, 0.2),
                0 8px 25px rgba(0, 0, 0, 0.4);
        }
        
        .pirate-pan.left {
            left: -80px;
        }
        
        .pirate-pan.right {
            right: -80px;
        }
        
        .pirate-pan:before {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            right: 2px;
            bottom: 2px;
            border-radius: 50%;
            background: radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.3), transparent 50%);
            pointer-events: none;
        }
        
        .treasure-object {
            font-size: 1.5rem;
            line-height: 1;
            flex-shrink: 0;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            filter: drop-shadow(2px 2px 4px rgba(0, 0, 0, 0.3));
            transition: all 0.3s ease;
        }
        
        .treasure-object:hover {
            transform: scale(1.1) rotate(5deg);
        }
        
        .wobble {
            animation: wobble 0.5s ease-in-out;
        }
        
        @keyframes wobble {
            0%, 100% { transform: translateX(-50%) rotate(0deg); }
            25% { transform: translateX(-50%) rotate(-3deg); }
            75% { transform: translateX(-50%) rotate(3deg); }
        }
        
        .bounce {
            animation: bounce 0.6s ease-in-out;
        }
        
        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }
        
        .giggle {
            animation: giggle 0.3s ease-in-out infinite;
        }
        
        @keyframes giggle {
            0%, 100% { transform: translateX(0px); }
            50% { transform: translateX(1px); }
        }
        
        .dance {
            animation: dance 1s ease-in-out infinite;
        }
        
        @keyframes dance {
            0%, 100% { transform: rotate(0deg) scale(1); }
            25% { transform: rotate(-5deg) scale(1.05); }
            50% { transform: rotate(0deg) scale(1.1); }
            75% { transform: rotate(5deg) scale(1.05); }
        }
        
        .treasure-path {
            background: linear-gradient(45deg, #ffd700, #ffed4e);
            border: 2px dashed #8b5cf6;
        }
        
        .draggable {
            cursor: grab;
            transition: all 0.3s ease;
            user-select: none;
            -webkit-user-select: none;
        }
        
        .draggable:hover {
            transform: scale(1.1) rotate(3deg);
        }
        
        .draggable:active {
            cursor: grabbing;
        }
        
        .drop-zone.drag-over {
            background-color: #fef3c7 !important;
            transform: scale(1.02);
            box-shadow: 0 0 20px rgba(251, 191, 36, 0.5);
        }
        
        .sound-emoji {
            position: absolute;
            font-size: 1.5rem;
            animation: soundPop 1s ease-out forwards;
        }
        
        @keyframes soundPop {
            0% { transform: scale(0) rotate(0deg); opacity: 1; }
            50% { transform: scale(1.5) rotate(180deg); opacity: 0.8; }
            100% { transform: scale(0) rotate(360deg); opacity: 0; }
        }
        
        .confetti {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1000;
        }
        
        .compact-header {
            font-size: 2.5rem;
        }
        
        .compact-info {
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
        }
        
        .compact-button {
            font-size: 1.125rem;
            font-weight: bold;
            padding: 0.75rem 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .compact-tray {
            padding: 1rem;
        }
        
        .compact-equation {
            font-size: 2rem;
            padding: 1rem;
        }
    </style>
</head>
<body class="min-h-screen">
    <!-- Animated Pirate Scene Background -->
    <div class="pirate-scene">
        <!-- Ocean Waves -->
        <div class="ocean-waves"></div>
        
        <!-- Pirate Ship -->
        <div class="pirate-ship">
            <div class="ship-mast"></div>
            <div class="ship-sail"></div>
        </div>
        
        <!-- Treasure Island -->
        <div class="treasure-island">
            <div class="palm-tree"></div>
            <div class="palm-leaves">🌴</div>
        </div>
        
        <!-- Floating Clouds -->
        <div class="floating-clouds">
            <div class="cloud cloud1"></div>
            <div class="cloud cloud2"></div>
        </div>
        
        <!-- Twinkling Stars -->
        <div class="stars">
            <div class="star" style="top: 10%; left: 15%; animation-delay: 0s;">⭐</div>
            <div class="star" style="top: 20%; left: 80%; animation-delay: 1s;">✨</div>
            <div class="star" style="top: 15%; left: 60%; animation-delay: 2s;">⭐</div>
            <div class="star" style="top: 25%; left: 30%; animation-delay: 1.5s;">✨</div>
            <div class="star" style="top: 10%; left: 90%; animation-delay: 0.5s;">⭐</div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8 relative z-10">
        <!-- Header -->
        <div class="text-center mb-4">
            <h1 class="pirate-font text-5xl font-bold text-yellow-400 mb-2 animate-bounce drop-shadow-lg">
                ⚔️ Captain's Treasure Quest ⚔️
            </h1>
            <div class="flex justify-center items-center space-x-4 mb-2">
                <div class="bg-yellow-600 bg-opacity-90 compact-info rounded-lg border-2 border-yellow-400 shadow-lg backdrop-blur-sm">
                    <span class="font-bold text-yellow-100">Level: <?php echo $currentLevel; ?>/10</span>
                </div>
                <div class="bg-green-600 bg-opacity-90 compact-info rounded-lg border-2 border-green-400 shadow-lg backdrop-blur-sm">
                    <span class="font-bold text-green-100">Treasure: <?php echo $currentScore; ?></span>
                </div>
                <div class="bg-blue-600 bg-opacity-90 compact-info rounded-lg border-2 border-blue-400 shadow-lg backdrop-blur-sm">
                    <span class="font-bold text-blue-100">Grade: <?php echo $currentGrade; ?></span>
                </div>
            </div>
            
            <!-- Captain Polly the Parrot Guide -->
            <div class="bg-green-800 bg-opacity-90 rounded-lg p-3 mb-3 border-2 border-green-400 backdrop-blur-sm">
                <div class="flex items-center justify-center space-x-3">
                    <div class="text-4xl animate-bounce">🦜</div>
                    <div class="text-left">
                        <div class="text-green-200 font-bold text-sm">Captain Polly says:</div>
                        <div class="text-green-100 text-sm" id="polly-message">
                            "Ahoy matey! Let's solve this treasure riddle together! 🏴‍☠️"
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grade Selection (if first time) -->
        <?php if (!isset($_SESSION['grade_set'])): ?>
        <div class="bg-white rounded-3xl shadow-2xl p-8 mb-8 border-4 border-purple-400">
            <h2 class="text-4xl font-bold text-center text-purple-700 mb-6">
                🎓 What grade are you in, brave adventurer? 🎓
            </h2>
            <form method="POST" class="flex justify-center space-x-4">
                <input type="hidden" name="set_grade" value="1">
                <?php for($i = 4; $i <= 7; $i++): ?>
                <button type="submit" name="grade" value="<?php echo $i; ?>" 
                        class="bg-gradient-to-r from-pink-400 to-purple-500 hover:from-pink-500 hover:to-purple-600 text-white font-bold py-4 px-8 rounded-full text-2xl transform hover:scale-110 transition-all duration-300 shadow-lg">
                    <?php echo $i; ?>th Grade
                </button>
                <?php endfor; ?>
            </form>
        </div>
        <?php 
        $_SESSION['grade_set'] = true;
        endif; 
        ?>

            <!-- Pirate Story Context -->
            <div class="bg-amber-900 bg-opacity-95 rounded-lg p-4 mb-4 border-2 border-amber-600 backdrop-blur-sm">
                <h2 class="pirate-font text-2xl font-bold text-amber-200 mb-3 text-center">
                    📜 The Captain's Riddle 📜
                </h2>
                <div class="bg-amber-800 bg-opacity-80 rounded-lg p-3 border border-amber-500">
                    <p class="text-amber-100 text-lg leading-relaxed text-center">
                        <?php echo $pirateStory; ?>
                    </p>
                </div>
                <div class="text-center mt-3">
                    <div class="inline-block bg-amber-700 px-4 py-2 rounded-lg border border-amber-500">
                        <span class="pirate-font text-amber-200 text-xl"><?php echo $equation['equation']; ?></span>
                    </div>
                </div>
            </div>

        <!-- Main Game Area -->
        <div class="bg-white rounded-xl shadow-lg p-4 border-2 border-blue-400">
            <!-- Equation Display -->
            <div class="text-center mb-4">
                <h2 class="text-xl font-bold text-blue-700 mb-2">
                    🧮 Solve the Magic Equation! 🧮
                </h2>
                <div class="bg-gradient-to-r from-yellow-200 to-orange-200 rounded-lg compact-equation border-2 border-orange-400">
                    <p class="compact-equation font-bold text-orange-800" id="equation-display">
                        <?php echo $equation['equation']; ?>
                    </p>
                    <p class="text-sm text-orange-600 -mt-2">
                        Find the value of x by balancing the magical scale! 🎭
                    </p>
                </div>
            </div>

            <!-- Balance Scale - Now with Pirate Theme -->
            <div class="flex justify-center mb-6">
                <div class="scale-container">
                    <!-- Pirate Scale Stand -->
                    <div class="pirate-scale-stand">
                        <!-- Brass Top -->
                        <div class="brass-top"></div>
                        <!-- Scale Base -->
                        <div class="scale-base"></div>
                    </div>
                    
                    <!-- Balance Beam with Ropes -->
                    <div id="balance-beam" class="balance-beam">
                        <!-- Rope Chains -->
                        <div class="rope-chain rope-left"></div>
                        <div class="rope-chain rope-right"></div>
                        
                        <!-- Left Pirate Pan -->
                        <div class="pirate-pan left drop-zone" 
                             id="left-pan" ondrop="drop(event)" ondragover="allowDrop(event)" ondragleave="dragLeave(event)">
                            <!-- Initial objects for left side -->
                            <?php if($equation['type'] == 'simple'): ?>
                                <?php for($i = 0; $i < $equation['a']; $i++): ?>
                                <span class="treasure-object giggle"><?php echo $equation['leftObject']; ?></span>
                                <?php endfor; ?>
                            <?php else: ?>
                                <?php for($i = 0; $i < $equation['c']; $i++): ?>
                                <span class="treasure-object giggle"><?php echo $equation['leftObject']; ?></span>
                                <?php endfor; ?>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Right Pirate Pan -->
                        <div class="pirate-pan right" id="right-pan">
                            <!-- Objects for right side -->
                            <?php if($equation['type'] == 'simple'): ?>
                                <?php for($i = 0; $i < $equation['b']; $i++): ?>
                                <span class="treasure-object dance"><?php echo $equation['rightObject']; ?></span>
                                <?php endfor; ?>
                            <?php else: ?>
                                <?php for($i = 0; $i < $equation['d']; $i++): ?>
                                <span class="treasure-object dance"><?php echo $equation['rightObject']; ?></span>
                                <?php endfor; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Treasure Chest (Object Tray) -->
            <div class="bg-gradient-to-br from-amber-800 to-amber-900 rounded-lg compact-tray border-4 border-amber-600 shadow-xl relative overflow-hidden">
                <!-- Chest Design Elements -->
                <div class="absolute inset-0 opacity-20">
                    <div class="absolute top-0 left-0 w-full h-2 bg-amber-600"></div>
                    <div class="absolute bottom-0 left-0 w-full h-2 bg-amber-600"></div>
                    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-4 h-4 bg-yellow-400 rounded-full"></div>
                </div>
                
                <h3 class="pirate-font text-2xl font-bold text-center text-amber-200 mb-3 relative z-10">
                    �‍☠️ Captain's Treasure Chest �‍☠️
                </h3>
                <div class="flex flex-wrap justify-center gap-3 relative z-10">
                    <?php if($equation['type'] == 'simple'): ?>
                        <?php for($i = 0; $i < 15; $i++): ?>
                        <div class="draggable text-3xl cursor-pointer hover:scale-110 transition-transform duration-300 bg-amber-700 bg-opacity-50 rounded-lg p-1 border border-amber-500" 
                             draggable="true" ondragstart="drag(event)" data-value="1" title="<?php echo $equation['unknownName']; ?>">
                            <?php echo $equation['unknownObject']; ?>
                        </div>
                        <?php endfor; ?>
                    <?php else: ?>
                        <div class="text-center">
                            <p class="text-amber-200 font-bold mb-2 pirate-font">Drag treasure pairs (2x):</p>
                            <div class="flex flex-wrap justify-center gap-2">
                                <?php for($i = 0; $i < 10; $i++): ?>
                                <div class="draggable inline-flex text-2xl cursor-pointer hover:scale-110 transition-transform duration-300 bg-amber-700 bg-opacity-50 border-2 border-amber-500 rounded-lg p-1" 
                                     draggable="true" ondragstart="drag(event)" data-value="2" title="2x <?php echo $equation['unknownName']; ?>">
                                    <span><?php echo $equation['unknownObject']; ?></span>
                                    <span><?php echo $equation['unknownObject']; ?></span>
                                </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pirate Answer Scroll -->
            <div class="bg-gradient-to-r from-amber-100 to-orange-100 rounded-lg p-4 mt-4 border-4 border-amber-600 shadow-lg relative overflow-hidden">
                <!-- Scroll Design -->
                <div class="absolute inset-0 opacity-30">
                    <div class="absolute top-2 left-2 right-2 h-1 bg-amber-800 rounded"></div>
                    <div class="absolute bottom-2 left-2 right-2 h-1 bg-amber-800 rounded"></div>
                    <div class="absolute top-0 bottom-0 left-2 w-1 bg-amber-800 rounded"></div>
                    <div class="absolute top-0 bottom-0 right-2 w-1 bg-amber-800 rounded"></div>
                </div>
                
                <h3 class="pirate-font text-2xl font-bold text-center text-amber-800 mb-3 relative z-10">
                    📜 What be yer answer, matey? 📜
                </h3>
                <div class="flex justify-center items-center space-x-4 relative z-10">
                    <label class="pirate-font text-amber-800 font-bold text-xl">x = </label>
                    <input type="number" id="answer-input" min="0" max="20" 
                           class="w-24 h-14 text-3xl font-bold text-center border-4 border-amber-600 rounded-lg bg-amber-50 focus:outline-none focus:ring-4 focus:ring-amber-400 focus:border-amber-800"
                           placeholder="?">
                    <button onclick="checkAnswer()" 
                            class="bg-gradient-to-r from-red-600 to-red-800 hover:from-red-700 hover:to-red-900 text-white font-bold px-6 py-3 rounded-lg transform hover:scale-105 transition-all duration-300 shadow-lg pirate-font border-2 border-red-900">
                        ⚔️ Check Answer! ⚔️
                    </button>
                </div>
                <div id="answer-feedback" class="text-center mt-4 min-h-[3rem] relative z-10">
                    <!-- Feedback will appear here -->
                </div>
            </div>

            <!-- Pirate Control Buttons -->
            <div class="flex flex-wrap justify-center gap-3 mt-4">
                <button onclick="getHint()" 
                        class="bg-gradient-to-r from-blue-600 to-blue-800 hover:from-blue-700 hover:to-blue-900 text-white font-bold compact-button rounded-lg transform hover:scale-105 transition-all duration-300 shadow-lg pirate-font border-2 border-blue-900">
                    �️ Parrot's Hint
                </button>
                <button onclick="clearLeftPan()" 
                        class="bg-gradient-to-r from-gray-600 to-gray-800 hover:from-gray-700 hover:to-gray-900 text-white font-bold compact-button rounded-lg transform hover:scale-105 transition-all duration-300 shadow-lg pirate-font border-2 border-gray-900">
                    🧹 Clear Deck
                </button>
                <button onclick="playPirateSound('ahoy')" 
                        class="bg-gradient-to-r from-green-600 to-green-800 hover:from-green-700 hover:to-green-900 text-white font-bold compact-button rounded-lg transform hover:scale-105 transition-all duration-300 shadow-lg pirate-font border-2 border-green-900">
                    🎵 Ahoy Matey!
                </button>
            </div>
        </div>

        <!-- Pirate Control Panel -->
        <div class="flex justify-center space-x-3 mt-4">
            <form method="POST" class="inline">
                <button type="submit" name="reset_game" 
                        class="bg-gradient-to-r from-gray-700 to-gray-900 hover:from-gray-800 hover:to-black text-white font-bold compact-button rounded-lg transform hover:scale-105 transition-all duration-300 pirate-font border-2 border-gray-900">
                    🔄 New Quest
                </button>
            </form>
            
            <?php if($currentLevel < 10): ?>
            <form method="POST" class="inline">
                <button type="submit" name="next_level" id="next-level-btn" style="display: none;"
                        class="bg-gradient-to-r from-yellow-600 to-orange-600 hover:from-yellow-700 hover:to-orange-700 text-white font-bold compact-button rounded-lg transform hover:scale-105 transition-all duration-300 pirate-font border-2 border-orange-800 animate-pulse">
                    ⚡ Next Island! ⚡
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Confetti Canvas -->
    <canvas id="confetti-canvas" class="confetti"></canvas>

    <!-- Sound Effects Container -->
    <div id="sound-container"></div>

    <script>
        // Game state
        let leftPanWeight = <?php echo $equation['type'] == 'simple' ? $equation['a'] : $equation['c']; ?>;
        let rightPanWeight = <?php echo $equation['type'] == 'simple' ? $equation['b'] : $equation['d']; ?>;
        let draggedItems = 0;
        let isMultiplier = <?php echo $equation['type'] == 'multiplier' ? 'true' : 'false'; ?>;
        let correctAnswer = <?php echo $equation['x']; ?>;
        let levelCompleted = false;

        // Drag and Drop functions
        function allowDrop(ev) {
            ev.preventDefault();
            ev.target.closest('.drop-zone').classList.add('drag-over');
        }
        
        function dragLeave(ev) {
            ev.target.closest('.drop-zone').classList.remove('drag-over');
        }

        function drag(ev) {
            ev.dataTransfer.setData("text", ev.target.dataset.value);
            playPirateSound('ahoy');
            
            // Update Polly's message when dragging starts
            updatePollyMessage("Aye! Drag that treasure to the scale, ye savvy sailor!");
        }

        function drop(ev) {
            ev.preventDefault();
            let dropZone = ev.target.closest('.drop-zone');
            dropZone.classList.remove('drag-over');
            
            let value = parseInt(ev.dataTransfer.getData("text"));
            draggedItems += value;
            
            // Add visual item to left pan with enhanced effects
            let newItem = document.createElement('span');
            newItem.className = 'treasure-object bounce';
            newItem.innerHTML = isMultiplier ? '<?php echo $equation['unknownObject'] . $equation['unknownObject']; ?>' : '<?php echo $equation['unknownObject']; ?>';
            
            document.getElementById('left-pan').appendChild(newItem);
            
            // Enhanced drop effects
            playPirateSound('drop');
            
            // Shake the scale for dramatic effect
            let scaleContainer = document.querySelector('.scale-container');
            scaleContainer.style.animation = 'shake 0.5s ease-in-out';
            setTimeout(() => scaleContainer.style.animation = '', 500);
            
            // Update balance
            updateBalance();
            
            // Auto-check balance and provide feedback
            autoCheckBalance();
            
            // Update answer display
            updateAnswerDisplay();
        }
        
        function autoCheckBalance() {
            let totalLeftWeight = leftPanWeight + draggedItems;
            
            if (totalLeftWeight === rightPanWeight) {
                // Perfect balance achieved!
                setTimeout(() => {
                    updatePollyMessage("Blimey! The scale be balanced! Now enter yer answer, ye clever pirate!");
                    playPirateSound('treasure');
                }, 500);
            } else if (Math.abs(totalLeftWeight - rightPanWeight) <= 1) {
                // Close to balance
                updatePollyMessage("Arrr! Almost there, matey! Just a wee bit more adjustment needed!");
            } else if (totalLeftWeight > rightPanWeight + 2) {
                // Too heavy
                updatePollyMessage("Shiver me timbers! Too much treasure on the left, ye scallywag!");
            }
        }
        
        function adjustPanSize() {
            let leftPan = document.getElementById('left-pan');
            let itemCount = leftPan.children.length;
            
            // Dynamically adjust the height based on content
            if (itemCount > 12) {
                leftPan.style.maxHeight = '250px';
                leftPan.style.overflowY = 'auto';
            } else if (itemCount > 8) {
                leftPan.style.maxHeight = '200px';
            } else {
                leftPan.style.maxHeight = '150px';
            }
            
            // Add gentle expansion animation
            leftPan.style.transition = 'all 0.3s ease-in-out';
        }

        function updateBalance() {
            let totalLeftWeight = leftPanWeight + draggedItems;
            let weightDifference = rightPanWeight - totalLeftWeight;
            let tiltAngle = Math.max(-12, Math.min(12, weightDifference * 2));
            
            let balanceBeam = document.getElementById('balance-beam');
            balanceBeam.style.transform = 'translateX(-50%) rotate(' + tiltAngle + 'deg)';
            
            // Add wobble effect
            balanceBeam.classList.add('wobble');
            setTimeout(() => balanceBeam.classList.remove('wobble'), 500);
            
            // Make objects giggle if unbalanced
            if (Math.abs(weightDifference) > 0) {
                document.querySelectorAll('#left-pan .scale-object, #right-pan .scale-object').forEach(item => {
                    item.classList.add('giggle');
                    item.classList.remove('dance');
                });
            } else {
                document.querySelectorAll('#left-pan .scale-object, #right-pan .scale-object').forEach(item => {
                    item.classList.remove('giggle');
                    item.classList.add('dance');
                });
            }
        }

        function checkAnswer() {
            let answerInput = document.getElementById('answer-input');
            let feedbackDiv = document.getElementById('answer-feedback');
            let userAnswer = parseInt(answerInput.value) || draggedItems;
            
            if (userAnswer === correctAnswer) {
                // Correct answer!
                levelCompleted = true;
                feedbackDiv.innerHTML = `
                    <div class="bg-green-200 border-4 border-green-600 rounded-lg p-4 animate-bounce shadow-lg">
                        <span class="text-green-800 font-bold text-xl pirate-font">
                            🎉 Yo ho ho! x = ${correctAnswer} be the right answer, ye clever pirate! 🎉
                        </span>
                    </div>
                `;
                
                // Captain Polly celebrates
                updatePollyMessage("Blimey! Ye solved it perfectly! This treasure be yers, matey!");
                
                // Celebrate with enhanced effects
                celebrate();
                playPirateSound('correct');
                
                // Show next level button after celebration
                setTimeout(() => {
                    document.getElementById('next-level-btn').style.display = 'inline-block';
                    feedbackDiv.innerHTML += `
                        <div class="mt-3 pirate-font">
                            <span class="text-purple-700 font-bold text-lg">⚡ Ready to sail to the next island, captain? ⚡</span>
                        </div>
                    `;
                }, 2000);
                
                // Speak success with pirate voice
                if ('speechSynthesis' in window) {
                    let messages = [
                        "Yo ho ho! Incredible treasure hunting, matey!",
                        "Shiver me timbers! You're a true pirate genius!",
                        "Arrr! Captain Polly be mighty impressed!"
                    ];
                    let utterance = new SpeechSynthesisUtterance(messages[Math.floor(Math.random() * messages.length)]);
                    utterance.rate = 1.1;
                    utterance.pitch = 1.4;
                    speechSynthesis.speak(utterance);
                }
                
            } else if (userAnswer < correctAnswer) {
                // Too few items
                feedbackDiv.innerHTML = `
                    <div class="bg-yellow-200 border-4 border-yellow-600 rounded-lg p-4 shadow-lg">
                        <span class="text-yellow-800 font-bold pirate-font text-lg">
                            🤔 Arrr! Ye need ${correctAnswer - userAnswer} more treasure pieces, savvy sailor! 
                        </span>
                    </div>
                `;
                updatePollyMessage(`Almost there, matey! Add ${correctAnswer - userAnswer} more to yer treasure pile!`);
                playPirateSound('ahoy');
                
            } else {
                // Too many items
                feedbackDiv.innerHTML = `
                    <div class="bg-orange-200 border-4 border-orange-600 rounded-lg p-4 shadow-lg">
                        <span class="text-orange-800 font-bold pirate-font text-lg">
                            😅 Avast! Ye have ${userAnswer - correctAnswer} too many doubloons! Take some back to the chest! 
                        </span>
                    </div>
                `;
                updatePollyMessage(`Whoa there, greedy pirate! Put ${userAnswer - correctAnswer} treasures back in the chest!`);
                playPirateSound('ahoy');
            }
            
            // Clear input for next attempt
            answerInput.value = '';
        }

        function checkBalance() {
            // This function is now just for visual balance feedback
            // Actual checking is done through checkAnswer()
            return;
        }

        function celebrate() {
            // Confetti explosion
            createConfetti();
            
            // Sound celebration
            playSound('celebration');
            
            // Make everything dance
            document.querySelectorAll('#left-pan span, #right-pan span').forEach(item => {
                item.classList.add('dance');
            });
            
            // Show celebration message
            showSoundEmoji('🎉', Math.random() * window.innerWidth, Math.random() * window.innerHeight);
            showSoundEmoji('🎊', Math.random() * window.innerWidth, Math.random() * window.innerHeight);
            showSoundEmoji('⭐', Math.random() * window.innerWidth, Math.random() * window.innerHeight);
        }

        function showSuccess() {
            // This function is now handled by checkAnswer()
            return;
        }

        function showFeedback(needMore) {
            // This function is now handled by checkAnswer()
            return;
        }

        function getHint() {
            let feedbackDiv = document.getElementById('answer-feedback');
            feedbackDiv.innerHTML = `
                <div class="bg-blue-200 border-4 border-blue-600 rounded-lg p-4 shadow-lg">
                    <span class="text-blue-800 font-bold pirate-font text-lg">
                        🦜 Captain Polly squawks: "The answer be ${correctAnswer} doubloons, ye landlubber!" 
                    </span>
                </div>
            `;
            
            updatePollyMessage(`Psst! Between you and me, the answer be ${correctAnswer}! Don't tell the other pirates!`);
            
            // Speak the hint with pirate voice
            if ('speechSynthesis' in window) {
                let utterance = new SpeechSynthesisUtterance(`Arrr! The answer be ${correctAnswer}, matey!`);
                utterance.rate = 1.0;
                utterance.pitch = 1.2;
                speechSynthesis.speak(utterance);
            }
            
            // Show the answer in the input field
            document.getElementById('answer-input').value = correctAnswer;
        }
        
        function clearLeftPan() {
            let leftPan = document.getElementById('left-pan');
            let initialChildren = <?php echo $equation['type'] == 'simple' ? $equation['a'] : $equation['c']; ?>;
            
            // Remove only the dragged items, keep initial ones
            let children = Array.from(leftPan.children);
            for(let i = children.length - 1; i >= initialChildren; i--) {
                leftPan.removeChild(children[i]);
            }
            
            // Reset dragged items count
            draggedItems = 0;
            
            // Update balance
            updateBalance();
            
            // Clear answer input and feedback
            document.getElementById('answer-input').value = '';
            document.getElementById('answer-input').placeholder = '?';
            document.getElementById('answer-feedback').innerHTML = '';
            
            // Play clear sound
            playSound('pickup');
            
            showSoundEmoji('🧹', Math.random() * window.innerWidth, Math.random() * window.innerHeight);
        }

        function updatePollyMessage(message) {
            document.getElementById('polly-message').innerHTML = `"${message}"`;
            
            // Make Polly bounce when speaking
            const pollyElement = document.querySelector('.animate-bounce');
            pollyElement.classList.remove('animate-bounce');
            setTimeout(() => pollyElement.classList.add('animate-bounce'), 50);
        }

        function playPirateSound(type) {
            // Enhanced pirate sound effects
            let pirateMessages = {
                'ahoy': ['Ahoy matey!', 'Batten down the hatches!', 'Shiver me timbers!'],
                'treasure': ['Treasure found!', 'X marks the spot!', 'Pieces of eight!'],
                'drop': ['Clank!', 'Thud!', 'Splash!'],
                'correct': ['Yo ho ho!', 'Well done, ye scurvy dog!', 'Aye aye, captain!']
            };
            
            let messages = pirateMessages[type] || ['Arrr!'];
            let message = messages[Math.floor(Math.random() * messages.length)];
            
            updatePollyMessage(message);
            showSoundEmoji('🏴‍☠️', Math.random() * window.innerWidth, Math.random() * window.innerHeight);
            
            // Create enhanced audio with pirate theme
            if (window.AudioContext || window.webkitAudioContext) {
                try {
                    let audioContext = new (window.AudioContext || window.webkitAudioContext)();
                    let oscillator = audioContext.createOscillator();
                    let gainNode = audioContext.createGain();
                    
                    oscillator.connect(gainNode);
                    gainNode.connect(audioContext.destination);
                    
                    switch(type) {
                        case 'ahoy':
                            // Deep pirate voice simulation
                            oscillator.frequency.setValueAtTime(200, audioContext.currentTime);
                            oscillator.frequency.exponentialRampToValueAtTime(150, audioContext.currentTime + 0.5);
                            break;
                        case 'treasure':
                            // Treasure chest opening sound
                            oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
                            oscillator.frequency.exponentialRampToValueAtTime(1200, audioContext.currentTime + 0.3);
                            break;
                        case 'drop':
                            // Heavy object dropping
                            oscillator.frequency.setValueAtTime(300, audioContext.currentTime);
                            oscillator.frequency.exponentialRampToValueAtTime(100, audioContext.currentTime + 0.4);
                            break;
                        case 'correct':
                            // Victory fanfare
                            oscillator.frequency.setValueAtTime(523, audioContext.currentTime); // C
                            oscillator.frequency.setValueAtTime(659, audioContext.currentTime + 0.2); // E
                            oscillator.frequency.setValueAtTime(784, audioContext.currentTime + 0.4); // G
                            break;
                    }
                    
                    gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
                    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.6);
                    
                    oscillator.start(audioContext.currentTime);
                    oscillator.stop(audioContext.currentTime + 0.6);
                } catch(e) {
                    console.log('Audio not supported');
                }
            }
        }

        function showSoundEmoji(emoji, x, y) {
            let soundDiv = document.createElement('div');
            soundDiv.className = 'sound-emoji';
            soundDiv.innerHTML = emoji;
            soundDiv.style.left = x + 'px';
            soundDiv.style.top = y + 'px';
            
            document.body.appendChild(soundDiv);
            
            setTimeout(() => {
                document.body.removeChild(soundDiv);
            }, 1000);
        }

        function createConfetti() {
            let canvas = document.getElementById('confetti-canvas');
            let ctx = canvas.getContext('2d');
            
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            
            let confettiPieces = [];
            let colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7', '#DDA0DD', '#98D8C8'];
            
            // Create confetti pieces
            for(let i = 0; i < 100; i++) {
                confettiPieces.push({
                    x: Math.random() * canvas.width,
                    y: Math.random() * canvas.height - canvas.height,
                    width: Math.random() * 10 + 5,
                    height: Math.random() * 10 + 5,
                    color: colors[Math.floor(Math.random() * colors.length)],
                    speed: Math.random() * 3 + 2,
                    angle: Math.random() * 360
                });
            }
            
            function animateConfetti() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                
                confettiPieces.forEach((piece, index) => {
                    piece.y += piece.speed;
                    piece.angle += 5;
                    
                    ctx.save();
                    ctx.translate(piece.x, piece.y);
                    ctx.rotate(piece.angle * Math.PI / 180);
                    ctx.fillStyle = piece.color;
                    ctx.fillRect(-piece.width/2, -piece.height/2, piece.width, piece.height);
                    ctx.restore();
                    
                    // Remove pieces that have fallen off screen
                    if(piece.y > canvas.height) {
                        confettiPieces.splice(index, 1);
                    }
                });
                
                if(confettiPieces.length > 0) {
                    requestAnimationFrame(animateConfetti);
                } else {
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                }
            }
            
            animateConfetti();
        }

        // Add random silly events
        setInterval(() => {
            if(!levelCompleted && Math.random() < 0.1) {
                let sillyEvents = [
                    () => {
                        playSound('giggle');
                        showSoundEmoji('💨', Math.random() * window.innerWidth, Math.random() * window.innerHeight);
                    },
                    () => {
                        document.querySelectorAll('.naughty-wiggle').forEach(item => {
                            item.style.transform = 'rotate(' + (Math.random() * 20 - 10) + 'deg)';
                            setTimeout(() => item.style.transform = '', 1000);
                        });
                    },
                    () => {
                        showSoundEmoji('🤪', Math.random() * window.innerWidth, Math.random() * window.innerHeight);
                    }
                ];
                
                sillyEvents[Math.floor(Math.random() * sillyEvents.length)]();
            }
        }, 5000);

        function updateAnswerDisplay() {
            let answerInput = document.getElementById('answer-input');
            if (answerInput && !answerInput.value) {
                answerInput.placeholder = draggedItems;
            }
        }

        // Initialize the game
        updateBalance();
        
        // Add Enter key support for answer input
        document.getElementById('answer-input').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                checkAnswer();
            }
        });
        
        // Add CSS for shake animation
        const shakeCSS = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                75% { transform: translateX(5px); }
            }
        `;
        const styleSheet = document.createElement('style');
        styleSheet.textContent = shakeCSS;
        document.head.appendChild(styleSheet);
        
        // Welcome sound with pirate theme
        setTimeout(() => {
            updatePollyMessage("Ahoy there, brave pirate! Welcome aboard me ship! Let's solve this treasure riddle together!");
            if ('speechSynthesis' in window) {
                let utterance = new SpeechSynthesisUtterance("Ahoy matey! Welcome to the pirate treasure quest!");
                utterance.rate = 1.1;
                utterance.pitch = 1.3;
                speechSynthesis.speak(utterance);
            }
        }, 1000);
    </script>
</body>
</html>

