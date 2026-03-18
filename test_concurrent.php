<?php

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Request as ReqModel;
use App\UserRole;
use App\RequestStatus;

// Create a test request
$request = ReqModel::create([
    'clientName' => 'Test Client',
    'phone' => '123456789',
    'address' => 'Test Address',
    'problemText' => 'Test Problem',
    'status' => RequestStatus::New->value,
    'assignedTo' => null,
]);

$master = \App\Models\User::where('role', UserRole::Master)->first();

if (!$master) {
    echo "Create a master user first.\n";
    exit(1);
}

// Simulate concurrent updates
$results = [];

$update = function() use ($request, $master, &$results) {
    try {
        $updated = ReqModel::where('id', $request->id)
            ->where('assignedTo', null)
            ->update([
                'status' => RequestStatus::InProgress->value,
                'assignedTo' => $master->id,
            ]);
        $results[] = $updated > 0 ? 'Success' : 'Failed';
    } catch (Exception $e) {
        $results[] = 'Error: ' . $e->getMessage();
    }
};

// Run two "concurrent" updates
$update();
$update();

echo "Results: " . implode(', ', $results) . "\n";
echo "Final assignedTo: " . $request->fresh()->assignedTo . "\n";