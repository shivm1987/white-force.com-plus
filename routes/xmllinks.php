<?php

use App\Http\Controllers\JobPostingXmlController;

Route::get('job-grion-xml', [JobPostingXmlController::class, 'jobGrinJobXMl']);
Route::get('jobeol-xml', [JobPostingXmlController::class, 'jobeolXml']);
Route::get('jobxoom.xml', [JobPostingXmlController::class, 'jobXoomXml']);

Route::get('debug-bsr', function () {
    $helper = (new ReflectionFunction('SendCromExtentionWhatsAppInfo'))->getFileName();
    $out = [
        'env'          => app()->environment(),
        'db'           => DB::connection()->getDatabaseName(),
        'helper_file'  => $helper,
        'new_code'     => str_contains(file_get_contents($helper), 'getColumnListing') ? 'YES' : 'NO (purana code)',
        'app_key'      => config('app.key') ? 'set' : 'MISSING',
        'log_dir'      => storage_path('logs'),
        'last_ext_candidates' => DB::table('candidates')->where('added_from', 'extension')->orderByDesc('id')->limit(3)->get(['id', 'email', 'created_at']),
    ];

    try {
        $id = DB::table('bulk_send_report')->insertGetId([
            'source'              => 'debug_test',
            'source_reference_id' => 1,
            'channel'             => 'email',
            'status'              => 'sent',
            'created_at'          => now(),
            'updated_at'          => now(),
        ]);
        $out['insert'] = "OK (id $id)";
       // DB::table('bulk_send_report')->where('id', $id)->delete();
    } catch (\Throwable $e) {
        $out['insert'] = 'FAILED: ' . $e->getMessage();
    }

    return response()->json($out);
});
