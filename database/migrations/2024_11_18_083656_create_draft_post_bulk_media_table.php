<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('draft_post_bulk_media', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('draft_post_id');
            $table->foreign('draft_post_id')->references('id')->on('draft_posts')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->unsignedBigInteger('bulk_media_id');
            $table->foreign('bulk_media_id')->references('id')->on('bulk_media')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('draft_post_bulk_media');
    }
};
