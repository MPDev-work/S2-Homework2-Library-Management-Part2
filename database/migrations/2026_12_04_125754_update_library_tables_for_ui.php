<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('isbn', 20)->change();

            if (! Schema::hasColumn('books', 'category')) {
                $table->string('category', 100)->nullable()->after('author');
            }

            if (! Schema::hasColumn('books', 'shelf')) {
                $table->string('shelf', 50)->nullable()->after('available_copies');
            }
        });

        Schema::table('members', function (Blueprint $table) {
            if (! Schema::hasColumn('members', 'member_code')) {
                $table->string('member_code', 20)->nullable()->unique()->after('member_id');
            }

            $table->string('email', 255)->nullable()->change();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE borrowings DROP CONSTRAINT IF EXISTS fk_book');
            DB::statement('ALTER TABLE borrowings ADD CONSTRAINT fk_book FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE');
            DB::statement('ALTER TABLE borrowings DROP CONSTRAINT IF EXISTS fk_member');
            DB::statement('ALTER TABLE borrowings ADD CONSTRAINT fk_member FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (Schema::hasColumn('books', 'category')) {
                $table->dropColumn('category');
            }

            if (Schema::hasColumn('books', 'shelf')) {
                $table->dropColumn('shelf');
            }

            $table->string('isbn', 13)->change();
        });

        Schema::table('members', function (Blueprint $table) {
            if (Schema::hasColumn('members', 'member_code')) {
                $table->dropUnique(['member_code']);
                $table->dropColumn('member_code');
            }

            $table->string('email', 255)->nullable(false)->change();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE borrowings DROP CONSTRAINT IF EXISTS fk_book');
            DB::statement('ALTER TABLE borrowings ADD CONSTRAINT fk_book FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE RESTRICT');
            DB::statement('ALTER TABLE borrowings DROP CONSTRAINT IF EXISTS fk_member');
            DB::statement('ALTER TABLE borrowings ADD CONSTRAINT fk_member FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE RESTRICT');
        }
    }
};
