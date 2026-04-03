<?php

use Illuminate\Support\Facades\Route;
use Kreait\Firebase\Factory;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Firebase Connection Test
|--------------------------------------------------------------------------
*/

Route::get('/firebase-test', function () {

    $factory = (new Factory)
        ->withServiceAccount(base_path('firebase_credentials.json'))
        ->withDatabaseUri(env('FIREBASE_DATABASE_URL'));

    $database = $factory->createDatabase();

    $database->getReference('laravel-test')->set([
        'message' => 'Laravel successfully connected to Firebase'
    ]);

    return "Firebase connected successfully!";
});

/*
|--------------------------------------------------------------------------
| Upload Workers Script
|--------------------------------------------------------------------------
*/

Route::get('/upload-workers', function () {

    $factory = (new Factory)
        ->withServiceAccount(base_path('firebase_credentials.json'))
        ->withDatabaseUri(env('FIREBASE_DATABASE_URL'));

    $database = $factory->createDatabase();

    // Read JSON file
    $json = file_get_contents(base_path('workers.json'));
    $data = json_decode($json, true);

    $workers = $data['workers'];

    $result = [];

    foreach ($workers as $profession => $professionWorkers) {

        foreach ($professionWorkers as $workerId => $workerData) {

            $path = "service_workers/$profession/$workerId";

            // check if worker already exists
            $existing = $database->getReference($path)->getValue();

            if ($existing) {
                $result[] = "$profession/$workerId already exists → skipped";
            } else {
                $database->getReference($path)->set($workerData);
                $result[] = "$profession/$workerId uploaded successfully";
            }
        }
    }

    return $result;
});