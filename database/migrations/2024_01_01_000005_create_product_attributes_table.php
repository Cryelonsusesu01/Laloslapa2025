<?php
// database/migrations/2024_01_01_000005_create_product_attributes_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateProductAttributesTable extends Migration
{
    public function up()
    {
        Schema::create('product_attributes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->string('type')->default('text'); // text, color, image, select
            $table->boolean('is_required')->default(false);
            $table->json('options')->nullable(); // For select type
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index('slug');
        });

        Schema::create('product_attribute_values', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('attribute_id')->constrained('product_attributes')->onDelete('cascade');
            $table->string('value');
            $table->timestamps();

            $table->unique(['product_id', 'attribute_id']);
            $table->index('product_id');
        });
    }
}
