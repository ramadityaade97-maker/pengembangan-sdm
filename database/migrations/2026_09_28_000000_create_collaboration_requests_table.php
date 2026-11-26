<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Submissions from the collaboration form on /kolaborasi.
 *
 * The table is the destination of record: a submission is written here first
 * and only then copied to the team's Gmail inbox through the dedicated 'gmail'
 * mailer (mail.collaboration in config/mail.php). The row is what survives a
 * mail failure, which is why the confirmation page can honestly say the
 * submission was recorded without promising that an email went anywhere.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collaboration_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('organisation', 160);
            $table->string('email', 190);
            $table->string('phone', 40)->nullable();
            $table->text('message');

            // Where the submission came from. Kept so a spam wave can be traced
            // without adding tracking cookies to a form that asks for no data.
            $table->string('source_ip', 45)->nullable();

            $table->timestamps();

            // Reads are always "latest first, for this address", and an index
            // on email avoids a full scan once the table grows.
            $table->index(['email', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collaboration_requests');
    }
};
