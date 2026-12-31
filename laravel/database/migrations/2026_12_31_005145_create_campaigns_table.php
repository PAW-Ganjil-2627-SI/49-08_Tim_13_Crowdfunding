
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Jika tabel sudah ada dari SQL lama,
        // jangan membuat tabel baru.
        if (Schema::hasTable('campaigns')) {
            return;
        }

        Schema::create('campaigns', function (Blueprint $table) {
            $table->integer('id')->autoIncrement()->primary();

            $table->string('title', 255);
            $table->string('category', 100);

            $table->bigInteger('target_amount');

            $table->bigInteger('current_amount')
                  ->nullable()
                  ->default(0);

            $table->text('description');
            $table->string('image', 255)->nullable();

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
