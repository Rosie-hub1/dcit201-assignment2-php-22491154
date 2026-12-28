<?php

declare(strict_types=1);

// Name: Rosemary Adjei
// Student ID: 22491154
// Question: 3-Polymorphism

enum Network: string{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod{
    public function getName(): string;
    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod{
    public function __construct(private Network $network,private string $phone){
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException("Invalid mobile money phone number.");
        }
    }

    public function getName(): string{
        return $this->network->value . " Mobile Money";
    }

    public function getFee(float $amount): float{
        return $amount * 0.01;
    }
}

class CardPayment implements PaymentMethod{
    public function __construct(private string $cardNumber){
        if (!preg_match('/^\d{16}$/', $cardNumber)){
            throw new InvalidArgumentException("Invalid card number.");
        }
    }

    public function getName(): string{
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float{
        return $amount * 0.025;
    }
}

class CashPayment implements PaymentMethod{
    public function getName(): string{
        return "Cash Payment";
    }

    public function getFee(float $amount): float{
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string{
        return $this->bankName . " Bank Transfer";
    }

    public function getFee(float $amount): float{
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() . PHP_EOL .
        "Amount: GHS " . number_format($amount, 2) . PHP_EOL .
        "Fee: GHS " . number_format($fee, 2) . PHP_EOL .
        "Total: GHS " . number_format($total, 2) . PHP_EOL;
}


$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB")
];

$totalFees = 0.0;

foreach ($payments as $payment){
    echo checkout($payment, 200.00);
    echo "------------------------" . PHP_EOL;

    $totalFees += $payment->getFee(200.00);
}

echo "Total Fees: GHS " . number_format($totalFees, 2) . PHP_EOL;

// Test invalid mobile money number
try{
    new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid phone rejected: " . $e->getMessage() . PHP_EOL;
}