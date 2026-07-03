<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('Member')->after('email');
        });

        Schema::create('iso_controls', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();          // e.g. "5.1"
            $table->string('name');
            $table->string('theme');                   // organizational | people | physical | technological
            $table->string('status')->default('not_started'); // implemented | in_progress | not_started | not_applicable
            $table->string('owner')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('policies', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();          // e.g. "ISP-001"
            $table->string('name');
            $table->string('status')->default('draft'); // active | draft | under_review
            $table->string('owner')->nullable();
            $table->date('review_due_at')->nullable();
            $table->timestamps();
        });

        Schema::create('risks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('severity');                // low | medium | high | critical
            $table->unsignedTinyInteger('likelihood'); // 1-5
            $table->unsignedTinyInteger('impact');     // 1-5
            $table->string('status')->default('open'); // open | mitigating | accepted | closed
            $table->string('owner')->nullable();
            $table->string('control_code')->nullable(); // related Annex A control
            $table->timestamps();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('event');                   // e.g. "Control updated"
            $table->string('subject');                 // e.g. "A.8.13 Information backup"
            $table->string('status');                  // completed | open | attention
            $table->string('actor')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
        Schema::dropIfExists('risks');
        Schema::dropIfExists('policies');
        Schema::dropIfExists('iso_controls');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
