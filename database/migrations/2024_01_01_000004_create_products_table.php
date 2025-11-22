<?php
// database/migrations/2024_01_01_000004_create_products_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateProductsTable extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('restrict');
            $table->foreignId('brand_id')->nullable()->constrained()->onDelete('set null');
            $table->string('sku')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('short_desc')->nullable();
            $table->text('long_desc')->nullable();
            $table->boolean('is_active')->default(true);
            $table->enum('type', ['simple', 'variable'])->default('simple');
            $table->decimal('base_price', 15, 2);
            $table->decimal('sale_price', 15, 2)->nullable();
            $table->integer('stock_quantity')->default(0);
            $table->decimal('weight', 10, 3)->default(0.000);
            $table->json('dimensions')->nullable();
            $table->json('attributes')->nullable();
            $table->json('images')->nullable();
            $table->integer('view_count')->default(0);
            $table->integer('sold_count')->default(0);
            $table->timestamps();

            $table->index('seller_id');
            $table->index('category_id');
            $table->index('brand_id');
            $table->index('sku');
            $table->index('is_active');
            $table->index(['is_active', 'stock_quantity']);
        });
    }
}
