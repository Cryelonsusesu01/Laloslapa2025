<?php
// database/migrations/2024_01_01_000029_create_audit_logs_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateAuditLogsTable extends Migration
{
    public function up()
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->constrained('users')->onDelete('cascade');
            $table->enum('actor_type', ['admin', 'user', 'system']);
            $table->string('action'); // create, update, delete, login, etc
            $table->string('object_type'); // User, Product, Order, etc
            $table->unsignedBigInteger('object_id');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->json('meta')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();

            $table->index('actor_id');
            $table->index('actor_type');
            $table->index('action');
            $table->index(['object_type', 'object_id']);
            $table->index('created_at');
        });
    }
}
