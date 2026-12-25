<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up()
    {
        Schema::table('pipelines', function (Blueprint $table) {
            // candidate_id
            if (! $this->indexExists('pipelines', 'pipelines_candidate_id_index')) {
                $table->index('candidate_id');
            }

            // created_by
            if (! $this->indexExists('pipelines', 'pipelines_created_by_index')) {
                $table->index('created_by');
            }

            // position_id
            if (! $this->indexExists('pipelines', 'pipelines_position_id_index')) {
                $table->index('position_id');
            }
        });
    }

    public function down()
    {
        Schema::table('pipelines', function (Blueprint $table) {
            $table->dropIndex(['candidate_id']);
            $table->dropIndex(['created_by']);
            $table->dropIndex(['position_id']);
        });
    }

    private function indexExists($table, $indexName)
    {
        return DB::select("
            SHOW INDEX FROM {$table} WHERE Key_name = '{$indexName}'
        ");
    }
};
