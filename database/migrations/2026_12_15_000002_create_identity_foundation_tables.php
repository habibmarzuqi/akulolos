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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 191)->nullable()->unique('uq_users_phone')->after('email');
            $table->string('status', 191)->default('active')->after('password');
        });

        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->restrictOnUpdate();
            $table->string('education', 191)->nullable();
            $table->string('region', 191)->nullable();
            $table->string('timezone', 191)->default('Asia/Jakarta');
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->unique('user_id', 'uq_user_profiles_user_id');
        });

        Schema::create('consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->restrictOnUpdate();
            $table->string('purpose', 191);
            $table->string('version', 191);
            $table->dateTime('granted_at', 6);
            $table->dateTime('revoked_at', 6)->nullable();
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->index(['user_id', 'purpose', 'granted_at'], 'ix_consents_user_id_purpose_granted_at');
        });

        Schema::create('oauth_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->restrictOnUpdate();
            $table->string('provider', 191);
            $table->string('provider_user_id', 191);
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->unique(['provider', 'provider_user_id'], 'uq_oauth_accounts_provider_provider_user_id');
            $table->index('user_id', 'ix_oauth_accounts_user_id');
        });

        Schema::create('user_mfa_secrets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->restrictOnUpdate();
            $table->text('secret_encrypted');
            $table->text('recovery_codes_encrypted')->nullable();
            $table->dateTime('enabled_at', 6)->nullable();
            $table->dateTime('confirmed_at', 6)->nullable();
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->unique('user_id', 'uq_user_mfa_secrets_user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_mfa_secrets');
        Schema::dropIfExists('oauth_accounts');
        Schema::dropIfExists('consents');
        Schema::dropIfExists('user_profiles');

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('uq_users_phone');
            $table->dropColumn(['phone', 'status']);
        });
    }
};
