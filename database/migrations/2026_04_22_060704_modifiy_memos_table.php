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
        //
        schema::table('memos', function (Blueprint $table){
            $table->string('username',60)->after("title");
   
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        
             schema::table('memos', function (Blueprint $table){
            $table->dropColumn(['username']);
        });
    }
    
};
