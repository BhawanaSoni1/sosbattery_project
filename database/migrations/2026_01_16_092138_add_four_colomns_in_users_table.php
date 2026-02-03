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
        Schema::table('users', function (Blueprint $table) {
            //
            $table->string('mobile_no', 10)->after('email')->nullable()->unique();
            $table->string('user_type')->after('mobile_no')->default('customer');
            $table->tinyInteger('is_approve')->after('user_type')->default(0);
            $table->date('dob')->after('is_approve')->nullable();
        });
    }

        
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->dropColumn([
                'mobile_no',
                'user_type',
                'is_approve',
                'dob'
            ]);
        });
    }
};
