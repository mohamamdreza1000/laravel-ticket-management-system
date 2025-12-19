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
        Schema::create(
            'jobs',
            function (Blueprint $table) {
                $table->bigInteger('id', true)->signed();
                $table->string('queue')->index();
                $table->longText('payload');
                $table->tinyInteger('attempts')->signed();
                // @TODO: Laravel has to let me have datetime.
                $table->integer('reserved_at')->signed()->nullable();
                $table->integer('available_at')->signed();
                $table->integer('created_at')->signed();
            }
        );

        Schema::create(
            'job_batches',
            function (Blueprint $table) {
                $table->bigInteger('id', true)->signed();
                $table->string('name');
                $table->integer('total_jobs')->signed();
                $table->integer('pending_jobs')->signed();
                $table->integer('failed_jobs')->signed();
                $table->longText('failed_job_ids');
                $table->mediumText('options')->nullable();
                // @TODO: Laravel has to let me have datetime.
                $table->integer('cancelled_at')->signed()->nullable();
                $table->integer('created_at')->signed();
                $table->integer('finished_at')->signed()->nullable();
            }
        );

        Schema::create(
            'failed_jobs',
            function (Blueprint $table) {
                $table->bigInteger('id', true)->signed();
                $table->string('uuid')->unique();
                $table->text('connection');
                $table->text('queue');
                $table->longText('payload');
                $table->longText('exception');
                $table->timestamp('failed_at')->useCurrent();
            }
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');
    }
};
