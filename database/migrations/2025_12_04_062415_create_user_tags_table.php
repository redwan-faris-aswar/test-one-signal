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
        // Tags table - stores all available tags
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('key')->unique(); // key for OneSignal API
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // User tags table - stores player_id and their associated tags
        Schema::create('user_tags', function (Blueprint $table) {
            $table->id();
            $table->string('player_id')->index(); // OneSignal player ID
            $table->foreignId('tag_id')->constrained('tags')->onDelete('cascade');
            $table->string('value')->default('1'); // Tag value (OneSignal tags are key-value pairs)
            $table->timestamps();
            
            // Unique constraint to prevent duplicate tag assignments
            $table->unique(['player_id', 'tag_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_tags');
        Schema::dropIfExists('tags');
    }
};
