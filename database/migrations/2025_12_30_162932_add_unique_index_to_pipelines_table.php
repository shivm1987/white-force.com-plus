<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pipelines', function (Blueprint $table) {
            // duplicate position + candidate allow nahi hoga
            $table->unique(['position_id', 'candidate_id'], 'pipelines_position_candidate_unique');
        });
    }

    public function down()
    {
        Schema::table('pipelines', function (Blueprint $table) {
            $table->dropUnique('pipelines_position_candidate_unique');
        });
    }
};
