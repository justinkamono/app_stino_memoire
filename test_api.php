<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$codes = App\Models\Stock::where('warehouse', 'CONCENTRATOR')->limit(1)->pluck('article_code')->toArray();
$response = Illuminate\Support\Facades\Http::post('http://127.0.0.1:5000/api/prediction/batch-predict', ['articles' => $codes]);
print_r($response->json());
