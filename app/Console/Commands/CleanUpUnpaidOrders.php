<?php

namespace App\Console\Commands;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CleanUpUnpaidOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:cleanup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete unpaid orders older than 5 minutes.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $threshold = Carbon::now()->subMinutes(5);
        $orders = Order::where('payment', 'card')
            ->where('paid', false)
            ->where('created_at', '<', $threshold)
            ->get();
        $stripe = new \Stripe\StripeClient(env("STRIPE_SECRET_KEY"));
        if ($orders->count() > 0) {
            foreach ($orders as $order) {
                $status = $stripe->checkout->sessions->retrieve($order->session_id);
                if ($status['status'] === "open") {
                    $stripe->checkout->sessions->expire($order->session_id);
                }
                if ($order->books()->count() > 0) {
                    $order->books()->detach();
                }
                if ($order->giftCards()->count() > 0) {
                    $giftCards = $order->giftCards;
                    $order->giftCards()->detach();
                    foreach ($giftCards as $giftCard) {
                        $stripe->coupons->delete($giftCard->code);
                        $giftCard->delete();
                    }
                }
                $order->delete();
            }
        }

        $this->info('Cleaned up unpaid orders successfully.');
    }
}
