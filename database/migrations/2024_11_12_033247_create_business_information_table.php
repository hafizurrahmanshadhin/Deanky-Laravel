<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
            Schema::create('business_information', function (Blueprint $table) {
                $table->id();

                $table->unsignedBigInteger('customer_id');
                $table->foreign('customer_id')->references('id')->on('customers')
                    ->onDelete('restrict')
                    ->onUpdate('cascade');

                $table->string('question');
                $table->text('answer')->nullable();
                $table->enum('type', ['text', 'textarea']);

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
        Schema::dropIfExists('business_information');
    }
};
