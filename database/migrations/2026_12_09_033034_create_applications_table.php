
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('job_id')
    ->constrained('job_listings')
    ->cascadeOnDelete();

            $table->text('cover_letter')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('applied_at')->nullable();

            $table->unique(['user_id', 'job_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
