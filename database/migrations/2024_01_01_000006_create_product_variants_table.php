<?php
// database/migrations/2024_01_01_000006_create_product_variants_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateProductVariantsTable extends Migration
{
    public function up()
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('sku')->unique();
            $table->string('variant_name')->nullable();
            $table->decimal('price_diff', 15, 2)->default(0.00);
            $table->integer('stock_quantity')->default(0);
            $table->json('attributes'); // {color: 'red', size: 'M'}
            $table->string('image')->nullable();
            $table->decimal('weight', 10, 3)->nullable();
            $table->json('dimensions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('product_id');
            $table->index('sku');
            $table->index('is_active');
        });
    }
}
