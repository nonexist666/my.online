<?php

use App\Enums\InvitationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('template_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('status')->default(InvitationStatus::Draft->value)->index();

            $table->string('bride_name');
            $table->string('bride_nickname');
            $table->string('bride_parents');
            $table->string('groom_name');
            $table->string('groom_nickname');
            $table->string('groom_parents');

            $table->string('thumbnail')->nullable();
            $table->string('cover_photo')->nullable();
            $table->string('music_url')->nullable();
            $table->string('og_image')->nullable();

            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();

            $table->string('manage_token', 64)->nullable()->unique();
            $table->timestamp('manage_token_expires_at')->nullable();

            $table->unsignedInteger('visitor_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitations');
    }
};
