<?php

namespace Tests\Unit;

use App\Models\Transaction;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\TestCase;

class TransactionCalculationTest extends TestCase
{
    public function test_cash_change_is_calculated_from_paid_amount_minus_total(): void
    {
        self::assertSame(46000, Transaction::calculateChange(54000, 100000, 'cash'));
    }

    public function test_exact_cash_payment_has_zero_change(): void
    {
        self::assertSame(0, Transaction::calculateChange(54000, 54000, 'cash'));
    }

    public function test_cash_payment_below_total_is_rejected(): void
    {
        $this->expectException(ValidationException::class);
        Transaction::calculateChange(54000, 53999, 'cash');
    }

    public function test_non_cash_payment_has_zero_change(): void
    {
        self::assertSame(0, Transaction::calculateChange(54000, 54000, 'qris'));
        self::assertSame(0, Transaction::calculateChange(54000, 54000, 'transfer'));
    }
}
