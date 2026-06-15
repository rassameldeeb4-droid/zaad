<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->unique()->after('name');
            $table->string('email')->nullable()->change();
            $table->timestamp('email_verified_at')->nullable()->change();
            $table->enum('role', ['visitor', 'patient', 'employee', 'supervisor', 'admin'])->default('patient')->after('email');
            $table->integer('age')->nullable()->after('role');
            $table->enum('gender', ['male', 'female'])->nullable()->after('age');
            $table->boolean('is_active')->default(true)->after('gender');
            $table->timestamp('phone_verified_at')->nullable()->after('is_active');
            $table->string('avatar')->nullable()->after('phone_verified_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'role', 'age', 'gender', 'is_active', 'phone_verified_at', 'avatar']);
            $table->string('email')->unique()->change();
        });
    }
};
