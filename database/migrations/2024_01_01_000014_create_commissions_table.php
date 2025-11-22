<?php
// database/migrations/2024_01_01_000014_create_commissions_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateCommissionsTable extends Migration
{
    public function up()
    {
        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('seller_id')->constrained()->onDelete('cascade');
            $table->decimal('commission_rate', 5, 2); // 5.00 for 5%
            $table->decimal('commission_amount', 15, 2);
            $table->decimal('marketplace_fee', 15, 2);
            $table->enum('status', ['pending', 'unpaid', 'paid'])->default('unpaid');
            $table->timestamps();

            $table->index('order_id');
            $table->index('seller_id');
            $table->index('status');
        });
    }
}
