<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'randomBot';
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('daily_actions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id');
            $table->boolean('show_pics')->default(false);
            $table->boolean('show_video')->default(false);
            $table->boolean('show_video_note')->default(false);
            $table->boolean('show_audio')->default(false);

            $table->boolean('load_pics')->default(false);
            $table->boolean('load_video')->default(false);
            $table->boolean('load_video_note')->default(false);
            $table->boolean('load_audio')->default(false);

            $table->boolean('refs_joined')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_actions');
    }
};
