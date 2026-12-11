<?php
// ===== CLASS = naksha (blueprint) =====
// Class khud kuch nahi karti, bas batati hai ki "ChaiShop ka order kaisa hoga"
class ChaiShop
{
    // ----- Constants (class ke andar const, bahar se ChaiShop::GST_RATE se milta hai) -----
    const SHOP_NAME      = "Raju Chai Corner";
    const GST_RATE       = 5;     // percent
    const DISCOUNT_LIMIT = 200;

    // ----- Properties = class ke andar ke variables -----
    public $customerName;   // string
    public $chaiPrice;      // integer
    public $samosaPrice;    // float
    public $chaiQty;        // integer
    public $samosaQty;      // integer
    public $isMember;       // boolean

    // ----- Constructor = object bante hi apne aap chalta hai, values set karta hai -----
    public function __construct($customerName, $chaiPrice, $samosaPrice, $chaiQty, $samosaQty, $isMember)
    {
        // $this = "ye wala object khud", $this->customerName = is object ka customerName
        $this->customerName = $customerName;
        $this->chaiPrice    = $chaiPrice;
        $this->samosaPrice  = $samosaPrice;
        $this->chaiQty      = $chaiQty;
        $this->samosaQty    = $samosaQty;
        $this->isMember     = $isMember;
    }

    // ----- Methods = class ke andar ke functions (kaam) -----

    // Arithmetic: chai ka total
    public function chaiTotal()
    {
        return $this->chaiPrice * $this->chaiQty;          // 15 * 4 = 60
    }

    // Arithmetic: samosa ka total
    public function samosaTotal()
    {
        return $this->samosaPrice * $this->samosaQty;      // 12.5 * 6 = 75
    }

    // Dono ka subtotal
    public function subTotal()
    {
        return $this->chaiTotal() + $this->samosaTotal();  // 60 + 75 = 135
    }

    // Sirf GST ka amount
    public function gstAmount()
    {
        return $this->subTotal() * self::GST_RATE / 100;   // 135 * 5 / 100 = 6.75
        // self:: = isi class ka constant
    }

    // Assignment operators: subtotal se start, += se GST add
    public function finalBill()
    {
        $final = $this->subTotal();     // 135
        $final += $this->gstAmount();   // 135 + 6.75 = 141.75
        return $final;
    }

    // -= se discount
    public function discountedBill()
    {
        $bill = $this->finalBill();
        $bill -= 10;                    // 141.75 - 10 = 131.75
        return $bill;
    }

    // Bill baantna: / aur %
    public function perPerson($people = 3)
    {
        return $this->finalBill() / $people;               // 141.75 / 3 = 47.25
    }

    public function leftover($people = 3)
    {
        return (int)$this->finalBill() % $people;          // 141 % 3 = 0
    }

    // *= se chai double
    public function doubleChaiQty()
    {
        $this->chaiQty *= 2;            // 4 -> 8
    }

    // .= se naam ke peeche text
    public function makeRegular()
    {
        $this->customerName .= " (Regular)";
    }

    // Comparison operators, result true/false
    public function isAboveLimit()
    {
        return $this->finalBill() > self::DISCOUNT_LIMIT;  // 141.75 > 200 -> false
    }

    // Bill print karna
    public function printBill()
    {
        echo "===== " . self::SHOP_NAME . " =====<br>";
        echo "Customer: " . $this->customerName . "<br>";
        echo "Chai Total: " . $this->chaiTotal() . "<br>";
        echo "Samosa Total: " . $this->samosaTotal() . "<br>";
        echo "Subtotal: " . $this->subTotal() . "<br>";
        echo "GST (" . self::GST_RATE . "%): " . $this->gstAmount() . "<br>";
        echo "Final Bill: " . $this->finalBill() . "<br>";
        echo "Discount ke baad: " . $this->discountedBill() . "<br>";
        echo "3 dost me ek ka hissa: " . $this->perPerson() . "<br>";
        echo "Baatne ke baad bacha: " . $this->leftover() . "<br>";
    }
}

// ===== OBJECT = naksha se bana asli ghar =====
// new ChaiShop(...) likhte hi constructor chalta hai aur values set ho jaati hain
$order = new ChaiShop("Junaid", 15, 12.50, 4, 6, true);

$order->makeRegular();      // naam me " (Regular)" jud gaya
$order->printBill();        // bill print

// Comparison (var_dump se true/false dikhega)
echo "<br>----- Comparison -----<br>";
echo "finalBill > DISCOUNT_LIMIT: ";
var_dump($order->isAboveLimit());                  // false
echo "<br>";

echo "chaiPrice == '15': ";
var_dump($order->chaiPrice == "15");               // true
echo "<br>";

echo "chaiPrice === '15': ";
var_dump($order->chaiPrice === "15");              // false
echo "<br>";

echo "chaiPrice != samosaPrice: ";
var_dump($order->chaiPrice != $order->samosaPrice); // true
echo "<br>";

echo "chaiQty <= samosaQty: ";
var_dump($order->chaiQty <= $order->samosaQty);    // 4 <= 6 -> true (abhi double nahi hua)
echo "<br>";

echo "chaiPrice <=> samosaPrice: ";
var_dump($order->chaiPrice <=> $order->samosaPrice); // 1
echo "<br>";

// Ab chai double karke dekho, total badal jayega kyunki method har baar naya hisaab karta hai
echo "<br>----- Chai double karne ke baad -----<br>";
$order->doubleChaiQty();
echo "chaiQty: " . $order->chaiQty . "<br>";        // 8
echo "Chai Total ab: " . $order->chaiTotal() . "<br>"; // 120
echo "chaiQty <= samosaQty: ";
var_dump($order->chaiQty <= $order->samosaQty);    // 8 <= 6 -> false