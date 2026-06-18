<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('receiver_id')->nullable()->constrained('users')->onDelete('cascade');
            
            // Department-based messaging
            $table->foreignId('sender_department_id')->nullable()->constrained('departments')->onDelete('set null');
            $table->foreignId('receiver_department_id')->nullable()->constrained('departments')->onDelete('set null');
            
            // Role-based messaging
            $table->foreignId('sender_role_id')->nullable()->constrained('roles')->onDelete('set null');
            $table->foreignId('receiver_role_id')->nullable()->constrained('roles')->onDelete('set null');
            
            $table->string('subject');
            $table->text('body');
            
            // Read status
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            
            // For replies
            $table->foreignId('parent_id')->nullable()->constrained('messages')->onDelete('cascade');
            
            $table->timestamps();
            
            // Indexes for better performance
            $table->index('sender_id');
            $table->index('receiver_id');
            $table->index('receiver_department_id');
            $table->index('receiver_role_id');
            $table->index('is_read');
            $table->index('parent_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
