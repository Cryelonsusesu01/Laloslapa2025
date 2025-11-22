<?php
// database/migrations/2024_01_01_000009_create_payments_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreatePaymentsTable extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('payment_provider'); // midtrans, stripe, etc
            $table->string('provider_txn_id')->nullable()->unique();
            $table->decimal('amount', 15, 2);
            $table->enum('status', [
                'initiated', 'pending', 'paid', 'failed',
                'cancelled', 'refunded', 'expired', 'completed'
            ])->default('initiated');
            $table->string('method'); // transfer_bank, credit_card, e-wallet
            $table->json('raw_response')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamp('notified_at')->nullable();
            $table->timestamps();

            $table->index('order_id');
            $table->index('provider_txn_id');
            $table->index('status');
            $table->index('payment_provider');
        });
    }
}
