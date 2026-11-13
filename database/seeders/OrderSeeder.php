<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Bulk-loads orders, their items and payments with multi-row INSERTs.
 *
 * Factories would take hours at this size (one INSERT and many Faker calls
 * per row), so rows are built as plain arrays and written CHUNK orders at
 * a time, each chunk in one transaction (one commit = one log flush).
 *
 * Expects empty orders/order_items/payments tables: run via migrate:fresh --seed.
 */
class OrderSeeder extends Seeder
{
    /** Orders per INSERT. Items for 2,000 orders are ~5,000 rows x 4 columns, well under MySQL's 65,535 placeholder limit. */
    private const int CHUNK = 2_000;

    /** Orders are spread over this many years back from now. */
    private const int YEARS = 3;

    /**
     * Status => share in percent. Deliberately uneven, so "WHERE status = ?"
     * has very different selectivity per value (pending is rare, delivered common).
     *
     * @var array<string, int>
     */
    private const array STATUS_WEIGHTS = [
        'delivered' => 60,
        'cancelled' => 15,
        'shipped' => 10,
        'paid' => 8,
        'pending' => 7,
    ];

    public function run(): void
    {
        $total = (int) config('seeding.orders');

        // Product prices in integer cents: summing cents is exact, summing floats is not.
        /** @var array<int, int> $priceCents */
        $priceCents = DB::table('products')->pluck('price', 'id')
            ->map(fn (mixed $price): int => (int) round((float) $price * 100))
            ->all();
        $productIds = array_keys($priceCents);
        $lastProduct = count($productIds) - 1;

        $minUserId = (int) DB::table('users')->min('id');
        $maxUserId = (int) DB::table('users')->max('id');

        if ($productIds === [] || $maxUserId === 0) {
            throw new RuntimeException('Seed users and products before orders.');
        }

        $statuses = $this->statusPool();
        $now = time();
        $start = strtotime('-'.self::YEARS.' years', $now);
        $span = $now - $start;
        $nextOrderId = (int) DB::table('orders')->max('id') + 1;

        $bar = $this->command->getOutput()->createProgressBar($total);
        $bar->setFormat(' orders   %current%/%max% [%bar%] %percent%% %elapsed% / ~%estimated%');

        for ($done = 0; $done < $total; $done += self::CHUNK) {
            $size = min(self::CHUNK, $total - $done);
            $orders = $items = $payments = [];

            for ($i = 0; $i < $size; $i++) {
                // Explicit ids let us build the items and payments in the same chunk.
                $orderId = $nextOrderId++;

                // sqrt() pushes timestamps toward "now": more orders in recent months.
                $createdTs = $start + (int) ($span * sqrt($this->random()));
                $createdAt = date('Y-m-d H:i:s', $createdTs);

                // Squaring skews toward low ids: a few heavy buyers, a long tail of light ones.
                $userId = $minUserId + (int) (($maxUserId - $minUserId) * $this->random() ** 2);

                $status = $statuses[mt_rand(0, 99)];

                $totalCents = 0;
                for ($n = mt_rand(1, 4); $n > 0; $n--) {
                    $productId = $productIds[mt_rand(0, $lastProduct)];
                    $quantity = mt_rand(1, 3);
                    $totalCents += $priceCents[$productId] * $quantity;
                    $items[] = [
                        'order_id' => $orderId,
                        'product_id' => $productId,
                        'quantity' => $quantity,
                        'unit_price' => $this->money($priceCents[$productId]),
                    ];
                }

                $orders[] = [
                    'id' => $orderId,
                    'user_id' => $userId,
                    'status' => $status,
                    'total' => $this->money($totalCents),
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ];

                $paymentStatus = $this->paymentStatusFor($status);
                if ($paymentStatus instanceof PaymentStatus) {
                    $paidAt = $paymentStatus === PaymentStatus::Failed
                        ? null
                        : date('Y-m-d H:i:s', $createdTs + mt_rand(5, 600));

                    $payments[] = [
                        'order_id' => $orderId,
                        'amount' => $this->money($totalCents),
                        'status' => $paymentStatus->value,
                        'provider' => mt_rand(0, 3) === 0 ? 'paypal' : 'stripe',
                        'provider_reference' => 'pay_'.bin2hex(random_bytes(8)),
                        'paid_at' => $paidAt,
                        'created_at' => $createdAt,
                        'updated_at' => $paidAt ?? $createdAt,
                    ];
                }
            }

            DB::transaction(function () use ($orders, $items, $payments): void {
                DB::table('orders')->insert($orders);
                DB::table('order_items')->insert($items);
                DB::table('payments')->insert($payments);
            });

            $bar->advance($size);
        }

        $bar->finish();
        $this->command->newLine();
    }

    /**
     * 100 status values in the proportions of STATUS_WEIGHTS; picking a random
     * index is then a weighted pick.
     *
     * @return list<string>
     */
    private function statusPool(): array
    {
        $pool = [];
        foreach (self::STATUS_WEIGHTS as $status => $weight) {
            array_push($pool, ...array_fill(0, $weight, $status));
        }

        return $pool;
    }

    private function paymentStatusFor(string $orderStatus): ?PaymentStatus
    {
        return match (OrderStatus::from($orderStatus)) {
            OrderStatus::Pending => null,
            OrderStatus::Cancelled => mt_rand(0, 1) === 0 ? PaymentStatus::Failed : PaymentStatus::Refunded,
            OrderStatus::Paid, OrderStatus::Shipped, OrderStatus::Delivered => PaymentStatus::Succeeded,
        };
    }

    /** Uniform random float in [0, 1). */
    private function random(): float
    {
        return mt_rand() / (mt_getrandmax() + 1);
    }

    private function money(int $cents): string
    {
        return sprintf('%d.%02d', intdiv($cents, 100), $cents % 100);
    }
}
