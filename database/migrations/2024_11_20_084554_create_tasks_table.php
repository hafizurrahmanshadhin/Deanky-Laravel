<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('draft_post_id');
            $table->foreign('draft_post_id')->references('id')->on('draft_posts')
                ->onDelete('restrict')
                ->onUpdate('cascade');

            $table->string('task_name');
            $table->enum('task_status', ['todo', 'inprocess', 'complete']);
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->enum('priority', ['urgent', 'high', 'normal', 'low']);

            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('tasks');
    }
};
