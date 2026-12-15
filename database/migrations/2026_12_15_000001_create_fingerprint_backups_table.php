<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fingerprint_backups', function (Blueprint $table): void {
            $table->id();
            $table->string('profile_type');
            $table->unsignedBigInteger('profile_id')->nullable()->index();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->unsignedBigInteger('branch_id')->nullable()->index();
            $table->string('employee_number')->nullable()->index();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->mediumText('fingerprint_template');
            $table->boolean('is_fingerprint_registered')->default(false);
            $table->string('action', 40);
            $table->text('reason')->nullable();
            $table->unsignedBigInteger('backed_up_by')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fingerprint_backups');
    }
};
