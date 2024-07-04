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
        Schema::create('post_user_likes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('post_id');
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            $table->index('post_id','post_idx');
            $table->index('post_id','user_idx');

            $table->foreign('post_id','post_fk')->on('posts')->references('id');
            $table->foreign('user_id','user_fk')->on('users')->references('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('post_user_likes', function (Blueprint $table) {
            $table->dropForeign('post_fk');
            $table->dropForeign('user_fk');
            $table->dropIndex('post_idx');
            $table->dropIndex('user_idx');
        });
        Schema::dropIfExists('post_user_likes');
    }
};
