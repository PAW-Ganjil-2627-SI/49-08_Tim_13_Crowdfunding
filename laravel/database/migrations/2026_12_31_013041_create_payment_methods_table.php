
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payment_methods')) {
            return;
        }

        Schema::create('payment_methods', function (Blueprint $table) {
            $table->increments('id');
            $table->string('bank_name', 100);
            $table->enum('type', ['bank', 'ewallet']);
            $table->string('account_number', 50);
            $table->string('owner_name', 150);
            $table->string('logo', 255)->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])
                ->default('aktif');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')
                ->useCurrent()
                ->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};

