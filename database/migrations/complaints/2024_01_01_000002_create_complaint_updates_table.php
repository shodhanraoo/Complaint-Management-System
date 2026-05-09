<?php

// database/migrations/complaints/2024_01_01_000002_create_complaint_updates_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'complaints';

    public function up(): void
    {
        Schema::connection('complaints')->create('complaint_updates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('complaint_id');
            $table->string('updated_by_name');
            $table->enum('updated_by_role', ['user', 'manager', 'co_manager']);
            $table->string('status_from')->nullable();
            $table->string('status_to')->nullable();
            $table->text('comment');
            $table->timestamps();

            $table->foreign('complaint_id')->references('id')->on('complaints')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::connection('complaints')->dropIfExists('complaint_updates');
    }
};
