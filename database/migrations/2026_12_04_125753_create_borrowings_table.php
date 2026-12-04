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
        if (! Schema::hasTable('borrowings')) {
            Schema::create('borrowings', function (Blueprint $table) {
                $table->increments('borrowing_id');
                $table->unsignedInteger('book_id');
                $table->unsignedInteger('member_id');
                $table->date('borrow_date')->useCurrent();
                $table->date('due_date');
                $table->date('return_date')->nullable();

                $table->foreign('book_id', 'fk_book')
                    ->references('book_id')
                    ->on('books')
                    ->cascadeOnDelete();

                $table->foreign('member_id', 'fk_member')
                    ->references('member_id')
                    ->on('members')
                    ->cascadeOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
