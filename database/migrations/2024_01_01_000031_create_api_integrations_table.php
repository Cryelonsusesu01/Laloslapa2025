<?php
// database/migrations/2024_01_01_000031_create_api_integrations_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateApiIntegrationsTable extends Migration
{
    public function up()
    {
        Schema::create('api_integrations', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Midtrans, RajaOngkir, etc
            $table->string('type'); // payment, shipping, sms, etc
            $table->boolean('is_active')->default(false);
            $table->json('credentials')->nullable();
            $table->json('config')->nullable();
            $table->text('webhook_url')->nullable();
            $table->timestamps();

            $table->index('name');
            $table->index('type');
            $table->index('is_active');
        });
    }
}
