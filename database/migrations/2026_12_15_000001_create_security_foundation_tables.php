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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->restrictOnDelete()->restrictOnUpdate();
            $table->string('action', 191);
            $table->string('resource_type', 191);
            $table->string('resource_id', 191);
            $table->string('request_id', 191);
            $table->json('metadata')->nullable();
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->index(['actor_id', 'created_at'], 'ix_audit_logs_actor_id_created_at');
            $table->index(['resource_type', 'resource_id'], 'ix_audit_logs_resource_type_resource_id');
            $table->index('request_id', 'ix_audit_logs_request_id');
        });

        Schema::create('outbox_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_type', 191);
            $table->json('payload');
            $table->string('status', 191)->default('pending');
            $table->dateTime('available_at', 6);
            $table->dateTime('processed_at', 6)->nullable();
            $table->string('event_key', 191);
            $table->string('claimed_by', 191)->nullable();
            $table->dateTime('claimed_until', 6)->nullable();
            $table->unsignedInteger('attempts')->default(0);
            $table->text('last_error')->nullable();
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->unique('event_key', 'uq_outbox_events_event_key');
            $table->index(['status', 'available_at', 'claimed_until'], 'ix_outbox_events_status_available_claimed');
        });

        Schema::create('security_incidents', function (Blueprint $table) {
            $table->id();
            $table->string('category', 191);
            $table->string('severity', 191);
            $table->string('status', 191);
            $table->longText('details');
            $table->dateTime('detected_at', 6);
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->index(['status', 'severity'], 'ix_security_incidents_status_severity');
        });

        Schema::create('privacy_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->restrictOnUpdate();
            $table->string('type', 191);
            $table->string('status', 191);
            $table->dateTime('completed_at', 6)->nullable();
            $table->dateTime('created_at', 6);
            $table->dateTime('updated_at', 6);

            $table->index(['user_id', 'status'], 'ix_privacy_requests_user_id_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('privacy_requests');
        Schema::dropIfExists('security_incidents');
        Schema::dropIfExists('outbox_events');
        Schema::dropIfExists('audit_logs');
    }
};
