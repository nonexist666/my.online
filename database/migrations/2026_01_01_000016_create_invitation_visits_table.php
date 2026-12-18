<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitation_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
            $table->string('visitor_hash', 64);
            $table->date('visited_on');
            $table->timestamp('created_at')->nullable();

            $table->unique(['invitation_id', 'visitor_hash', 'visited_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_visits');
    }
};
