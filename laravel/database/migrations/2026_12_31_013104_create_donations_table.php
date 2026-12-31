
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('donations')) {
            return;
        }

        Schema::create('donations', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('campaign_id')->nullable();
            $table->string('campaign_name', 255);
            $table->decimal('amount', 15, 2);
            $table->unsignedInteger('payment_method_id')->nullable();
            $table->string('donor_name', 150)->default('Hamba Allah');
            $table->enum('status', [
                'pending',
                'verified',
                'rejected'
            ])->default('pending');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('campaign_id')
                ->references('id')
                ->on('campaigns')
                ->nullOnDelete();

            $table->foreign('payment_method_id')
                ->references('id')
                ->on('payment_methods')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
