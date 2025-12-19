<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table(
            'tickets',
            function (Blueprint $table) {
                $table->mediumInteger('category_id', false, false)->after('user_id');

                $table->foreign('category_id')
                    ->references('id')
                    ->on('categories')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();

                $table->string('title')->after('id');
            }
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table(
            'tickets',
            function (Blueprint $table) {
                $table->dropForeign(['category_id',]);
                $table->dropColumn(['category_id', 'title',]);
            }
        );
    }
};
