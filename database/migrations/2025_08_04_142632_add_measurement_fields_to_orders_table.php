<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
           Schema::table('orders', function (Blueprint $table) {
            $table->json('accessories')->nullable()->after('grand_total');
            $table->json('neckline')->nullable()->after('accessories');
            $table->json('illusion_neckline')->nullable()->after('neckline');
            $table->json('sleeves')->nullable()->after('illusion_neckline');
            $table->json('off_shoulder')->nullable()->after('sleeves');
            $table->json('physical_measurements')->nullable()->after('off_shoulder');
            $table->json('signature')->nullable()->after('physical_measurements');
            $table->json('signed_by')->nullable()->after('signature');


            
            
         
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
         Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'accessories',
                'neckline',
                'illusion_neckline',
                'sleeves',
                'off_shoulder',
                'physical_measurements',
                'signature',
                'signed_by'
            ]);
        });
    }
};
