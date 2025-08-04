<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('draft_post_video_type_pivot', function (Blueprint $table) {
            $table->id();
            $table->foreignId('draft_post_id')->constrained()->onDelete('cascade');
            $table->foreignId('draft_post_video_type_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('draft_post_video_type_pivot');
    }
};
