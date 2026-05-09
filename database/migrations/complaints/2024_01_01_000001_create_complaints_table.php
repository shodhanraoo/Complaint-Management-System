<?php

// database/migrations/complaints/2024_01_01_000001_create_complaints_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'complaints';

    public function up(): void
    {
        Schema::connection('complaints')->create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('complaint_number')->unique(); // e.g. CMS-2024-00001
            $table->unsignedBigInteger('user_id');       // references cms_auth.users.id
            $table->string('user_name');
            $table->string('user_email');
            $table->string('user_phone')->nullable();

            $table->string('title');
            $table->text('description');
            $table->enum('category', [
                'Product Issue',
                'Service Issue',
                'Billing Issue',
                'Technical Issue',
                'Delivery Issue',
                'Staff Behavior',
                'Other'
            ])->default('Other');
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->enum('status', [
                'pending',
                'open',
                'in_progress',
                'resolved',
                'closed',
                'rejected'
            ])->default('pending');

            // Manager assignment (references cms_auth.managers.id)
            $table->unsignedBigInteger('assigned_manager_id')->nullable();
            $table->string('assigned_manager_name')->nullable();
            $table->timestamp('assigned_at')->nullable();

            // Resolution
            $table->text('resolution_notes')->nullable();
            $table->timestamp('resolved_at')->nullable();

            // Attachments (JSON array of file paths)
            $table->json('attachments')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::connection('complaints')->dropIfExists('complaints');
    }
};
