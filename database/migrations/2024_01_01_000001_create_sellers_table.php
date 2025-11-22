<?php
// database/migrations/2024_01_01_000001_create_sellers_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellersTable extends Migration
{
    public function up()
    {
        Schema::create('sellers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('shop_name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('verified')->default(false);
            $table->json('documents')->nullable();
            $table->decimal('rating_avg', 3, 2)->default(0.00);
            $table->integer('total_sales')->default(0);
            $table->decimal('balance', 15, 2)->default(0);
            $table->string('bank_name')->nullable();
            $table->string('bank_account')->nullable();
            $table->string('bank_account_name')->nullable();
            $table->timestamps();

            $table->index('user_id');
            $table->index('verified');
            $table->index('rating_avg');
        });
    }
}
