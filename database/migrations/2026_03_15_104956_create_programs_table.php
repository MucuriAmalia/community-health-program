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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('program_type')->nullable();

            $table->foreignId('community_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('partner_organization_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('venue')->nullable();
            $table->date('program_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();

            $table->integer('expected_attendance')->default(0);
            $table->integer('actual_attendance')->default(0);

            $table->string('status')->default('Planned');
            $table->text('objective')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};