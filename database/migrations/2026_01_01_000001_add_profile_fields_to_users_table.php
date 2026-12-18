<?php

use App\Enums\UserRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 32)->nullable()->after('email');
            $table->string('role')->default(UserRole::Customer->value)->index()->after('password');
            $table->unsignedInteger('quota')->default(0)->after('role');
            $table->boolean('is_active')->default(true)->after('quota');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'role', 'quota', 'is_active', 'deleted_at']);
        });
    }
};
