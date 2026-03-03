<?php
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends \Illuminate\Database\Migrations\Migration {
    public function up(): void
    {
        Schema::table('solutions', function (Blueprint $table) {

            if (!Schema::hasColumn('solutions', 'title')) {
                $table->string('title')->after('id');
            }

            if (!Schema::hasColumn('solutions', 'slug')) {
                $table->string('slug')->unique()->after('title');
            }

            if (!Schema::hasColumn('solutions', 'excerpt')) {
                $table->string('excerpt')->nullable()->after('slug');
            }

            if (!Schema::hasColumn('solutions', 'content')) {
                $table->longText('content')->nullable()->after('excerpt');
            }

            if (!Schema::hasColumn('solutions', 'icon')) {
                $table->string('icon')->nullable()->after('content');
            }

        });
    }

    public function down(): void
    {
        // optional: leave empty
    }
};