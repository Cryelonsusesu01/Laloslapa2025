<?php
// database/migrations/2024_01_01_000012_create_couriers_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateCouriersTable extends Migration
{
    public function up()
    {
        Schema::create('couriers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // JNE, TIKI, POS
            $table->string('name');
            $table->json('api_config')->nullable();
            $table->boolean('active')->default(true);
            $table->decimal('base_cost', 15, 2)->default(0.00);
            $table->json('service_types')->nullable();
            $table->timestamps();

            $table->index('code');
            $table->index('active');
        });
    }
}
