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
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191);
            $table->string('slug', 191)->unique('uq_tenants_slug');
            $table->string('status', 191)->default('active');
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191);
            $table->string('scope', 191);
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->unique(['name', 'scope'], 'uq_roles_name_scope');
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('code', 191)->unique('uq_permissions_code');
            $table->longText('description')->nullable();
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);
        });

        Schema::create('tenant_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->restrictOnUpdate();
            $table->string('status', 191)->default('active');
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->unique(['tenant_id', 'user_id'], 'uq_tenant_members_tenant_id_user_id');
            $table->index(['user_id', 'status'], 'ix_tenant_members_user_id_status');
        });

        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_member_id')->constrained('tenant_members')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('role_id')->constrained('roles')->restrictOnDelete()->restrictOnUpdate();
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->unique(['tenant_member_id', 'role_id'], 'uq_user_roles_tenant_member_id_role_id');
            $table->index('role_id', 'ix_user_roles_role_id');
        });

        Schema::create('global_user_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('role_id')->constrained('roles')->restrictOnDelete()->restrictOnUpdate();
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->unique(['user_id', 'role_id'], 'uq_global_user_roles_user_id_role_id');
            $table->index('role_id', 'ix_global_user_roles_role_id');
        });

        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained('roles')->restrictOnDelete()->restrictOnUpdate();
            $table->foreignId('permission_id')->constrained('permissions')->restrictOnDelete()->restrictOnUpdate();
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->unique(['role_id', 'permission_id'], 'uq_role_permissions_role_id_permission_id');
            $table->index('permission_id', 'ix_role_permissions_permission_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('global_user_roles');
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('tenant_members');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('tenants');
    }
};
