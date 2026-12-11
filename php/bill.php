<?php
// ===== PART 1: CONSTANTS =====
// const se bani value baad me change nahi hoti, aur naam ke aage $ nahi lagta
const SHOP_NAME = "Raju Chai Corner";
const GST_RATE = 5;            // percent
const DISCOUNT_LIMIT = 200;

// ===== PART 2: VARIABLES AUR DATA TYPES =====
$customerName = "Junaid";      // string
$chaiPrice    = 15;            // integer
$samosaPrice  = 12.50;         // float
$chaiQty      = 4;             // integer
$samosaQty    = 6;             // integer
$isMember     = true;          // boolean

// ===== PART 3: ARITHMETIC OPERATORS =====
$totalChai   = $chaiPrice * $chaiQty;        // 15 * 4 = 60
$totalSamosa = $samosaPrice * $samosaQty;    // 12.5 * 6 = 75
$subTotal    = $totalChai + $totalSamosa;    // 60 + 75 = 135

$gstAmount = $subTotal * GST_RATE / 100;     // 135 * 5 / 100 = 6.75 (sirf GST)

// ===== PART 4: ASSIGNMENT OPERATORS (1) =====
$finalBill = $subTotal;      // pehle subtotal se start
$finalBill += $gstAmount;    // += se GST jod diya: 135 + 6.75 = 141.75

// 3 dost me baantna
$hissa = $finalBill / 3;     // / division: ek ka hissa = 47.25
$bacha = (int)$finalBill % 3; // % modulus: % integer pe chalta hai, isliye (int) se 141 bana ke use kiya

$chaiSquare = $chaiQty ** 2; // ** power: 4 ka square = 16

// ===== PART 4: ASSIGNMENT OPERATORS (2) =====
$finalBill -= 10;            // -= se 10 rupay discount: 141.75 - 10 = 131.75
$chaiQty *= 2;               // *= se double: 4 * 2 = 8
$customerName .= " (Regular)"; // .= se string ke peeche text jod diya

// ===== PART 5: OUTPUT =====
echo "===== " . SHOP_NAME . " =====<br>";
echo "Customer: " . $customerName . "<br>";
echo "Chai Total: " . $totalChai . "<br>";
echo "Samosa Total: " . $totalSamosa . "<br>";
echo "Subtotal: " . $subTotal . "<br>";
echo "GST (" . GST_RATE . "%): " . $gstAmount . "<br>";
echo "Final Bill (discount ke baad): " . $finalBill . "<br>";
echo "Ek dost ka hissa (GST ke saath): " . $hissa . "<br>";
echo "Baatne ke baad bacha (%): " . $bacha . "<br>";
echo "Chai Qty ka square (**): " . $chaiSquare . "<br>";
echo "Chai Qty ab (double ke baad): " . $chaiQty . "<br>";

// ===== PART 6: COMPARISON OPERATORS =====
// var_dump() type bhi dikhata hai aur true/false bhi
echo "<br>----- Comparison -----<br>";

echo "finalBill > DISCOUNT_LIMIT: ";
var_dump($finalBill > DISCOUNT_LIMIT);       // 131.75 > 200 -> false
echo "<br>";

echo "chaiPrice == '15': ";
var_dump($chaiPrice == "15");                // sirf value check hoti hai -> true
echo "<br>";

echo "chaiPrice === '15': ";
var_dump($chaiPrice === "15");               // value + type dono -> int vs string -> false
echo "<br>";

echo "chaiPrice != samosaPrice: ";
var_dump($chaiPrice != $samosaPrice);        // 15 != 12.5 -> true
echo "<br>";

echo "chaiQty <= samosaQty: ";
var_dump($chaiQty <= $samosaQty);            // chaiQty ab 8 hai, 8 <= 6 -> false
echo "<br>";

echo "chaiPrice <=> samosaPrice: ";
var_dump($chaiPrice <=> $samosaPrice);       // spaceship: bada = 1, barabar = 0, chhota = -1 -> 1
echo "<br>";

// ===== BONUS: gettype() aur casting =====
echo "<br>----- Bonus -----<br>";
echo "customerName: " . gettype($customerName) . "<br>";   // string
echo "chaiPrice: " . gettype($chaiPrice) . "<br>";         // integer
echo "samosaPrice: " . gettype($samosaPrice) . "<br>";     // double (PHP float ko double bolta hai)
echo "isMember: " . gettype($isMember) . "<br>";           // boolean
echo "finalBill: " . gettype($finalBill) . "<br>";         // double

echo "finalBill round(): " . round($finalBill) . "<br>";   // 132 (nearest)
echo "finalBill (int): " . (int)$finalBill . "<br>";       // 131 (decimal kaat deta hai)