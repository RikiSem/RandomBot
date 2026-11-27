<?php

use App\Http\Bots\EventBetBestBot\src\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'eventBetBestBot';
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('telegram_id')->nullable(true);
            $table->string('username')->nullable(true);
            $table->boolean('is_admin')->default(false);
            $table->bigInteger('balance')->default(0);
            $table->bigInteger('total_wins_count')->default(0);
            //$table->json('params')->default(User::PARAMS_DEFAULT);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
