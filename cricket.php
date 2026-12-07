<?php
// ===== PART 1: CONSTANTS =====
const TEAM_NAME = "Gali Ke Sher";
const TOTAL_OVERS = 20;
const TARGET = 160;           // jo score chase karna hai

// ===== PART 2: VARIABLES =====
$playerName = "Junaid";       // string
$runs       = 48;             // integer
$balls      = 30;             // integer
$fours      = 5;              // integer
$sixes      = 3;              // integer
$isNotOut   = true;           // boolean

// ===== PART 3: ARITHMETIC =====
$fourRuns     = $fours * 4;                 // 5 * 4 = 20
$sixRuns      = $sixes * 6;                 // 3 * 6 = 18
$boundaryRuns = $fourRuns + $sixRuns;       // 20 + 18 = 38
$runningRuns  = $runs - $boundaryRuns;      // 48 - 38 = 10 (doud ke run)
$strikeRate   = ($runs / $balls) * 100;     // (48 / 30) * 100 = 160
$runsNeeded   = TARGET - $runs;             // 160 - 48 = 112

$oversDone = intdiv($balls, 6);             // 30 / 6 = 5 poore over (intdiv = bina decimal wala division)
$ballsLeft = $balls % 6;                    // % se bachi hui balls: 30 % 6 = 0

// ===== PART 4: ASSIGNMENT OPERATORS =====
$totalScore = $runs;          // start: 48
$totalScore += 6;             // last ball pe chhakka: 54
$totalScore -= 2;             // short run kaat diya: 52
$sixes *= 2;                  // sixes double (yahan galti hui thi, totalScore pe nahi, $sixes pe lagana tha): 3 -> 6
$playerName .= " (Captain)";  // string ke peeche text jod diya

// ===== PART 5: COMPARISON OPERATORS =====
// Pehle apne dimaag se answer soch, phir chala ke match kar
echo "----- Comparison -----<br>";

echo "totalScore >= TARGET: ";
var_dump($totalScore >= TARGET);          // 52 >= 160 -> false
echo "<br>";

echo "runs == '48': ";
var_dump($runs == "48");                  // sirf value -> true
echo "<br>";

echo "runs === '48': ";
var_dump($runs === "48");                 // value + type, int vs string -> false
echo "<br>";

echo "fours != sixes: ";
var_dump($fours != $sixes);               // 5 != 6 (sixes double ho chuke hain) -> true
echo "<br>";

echo "balls < TOTAL_OVERS * 6: ";
var_dump($balls < TOTAL_OVERS * 6);       // 30 < 120 -> true (overs abhi bache hain)
echo "<br>";

echo "totalScore <=> TARGET: ";
var_dump($totalScore <=> TARGET);         // 52 chhota hai 160 se -> -1
echo "<br><br>";

// ===== PART 6: FINAL OUTPUT =====
echo "===== " . TEAM_NAME . " =====<br>";
echo "Player: " . $playerName . "<br>";
echo "Runs: " . $runs . "<br>";
echo "Boundary Runs: " . $boundaryRuns . "<br>";
echo "Running Runs: " . $runningRuns . "<br>";
echo "Strike Rate: " . round($strikeRate, 2) . "<br>";
echo "Jeetne ke liye aur chahiye: " . $runsNeeded . "<br>";
echo "Overs khele: " . $oversDone . "." . $ballsLeft . "<br>";
echo "Total Score (adjust ke baad): " . $totalScore . "<br>";
echo "Sixes (double ke baad): " . $sixes . "<br>";

// ===== BONUS: gettype() =====
echo "<br>----- Bonus -----<br>";
echo "playerName: " . gettype($playerName) . "<br>";    // string
echo "runs: " . gettype($runs) . "<br>";                // integer
echo "strikeRate: " . gettype($strikeRate) . "<br>";    // double
echo "isNotOut: " . gettype($isNotOut) . "<br>";        // boolean