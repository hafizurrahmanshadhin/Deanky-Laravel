<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('draft_posts', function (Blueprint $table) {
            $table->id();
            $table->enum('post_type', ['post', 'reel', 'story'])->default('post');
            $table->json('platform');
            $table->string('scheduling_date');
            $table->string('title');
            $table->string('place')->nullable();
            $table->string('link_to_chain_store')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('draft_posts');
    }
};
