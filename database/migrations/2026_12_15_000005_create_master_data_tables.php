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
            $table->string('slug', 191)->unique('uq_programs_slug');
            $table->string('name', 191);
            $table->string('status', 191)->default('draft');
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);
        });

        Schema::create('periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->restrictOnDelete()->restrictOnUpdate();
            $table->unsignedInteger('year');
            $table->unsignedInteger('version');
            $table->string('status', 191)->default('draft');
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->unique(['program_id', 'year', 'version'], 'uq_periods_program_id_year_version');
        });

        Schema::create('competencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('parent_id')->nullable()->constrained('competencies')->restrictOnDelete()->restrictOnUpdate();
            $table->string('name', 191);
            $table->string('code', 191);
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->unique(['program_id', 'code'], 'uq_competencies_program_id_code');
            $table->index('parent_id', 'ix_competencies_parent_id');
        });

        Schema::create('institutions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191);
            $table->string('code', 191)->unique('uq_institutions_code');
            $table->longText('source_url')->nullable();
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);
        });

        Schema::create('formations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('periods')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('institution_id')->constrained('institutions')->restrictOnDelete()->restrictOnUpdate();
            $table->string('code', 191);
            $table->string('title', 191);
            $table->json('requirements');
            $table->longText('source_url');
            $table->dateTime('verified_at', 6)->nullable();
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->unique(['period_id', 'institution_id', 'code'], 'uq_formations_period_id_institution_id_code');
            $table->index('institution_id', 'ix_formations_institution_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formations');
        Schema::dropIfExists('institutions');
        Schema::dropIfExists('competencies');
        Schema::dropIfExists('periods');
        Schema::dropIfExists('programs');
    }
};
