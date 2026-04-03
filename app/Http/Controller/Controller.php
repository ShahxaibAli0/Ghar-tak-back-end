<?php

namespace App\Http\Controllers;

use Kreait\Firebase\Factory;

class WorkerController extends Controller
{

    private function firebaseDB()
    {
        $factory = (new Factory)
            ->withServiceAccount(base_path('firebase_credentials.json'))
            ->withDatabaseUri(env('FIREBASE_DATABASE_URL'));

        return $factory->createDatabase();
    }

    // GET all workers
    public function getAllWorkers()
    {
        $database = $this->firebaseDB();

        $workers = $database->getReference('service_workers')->getValue();

        return response()->json($workers);
    }

    // GET workers by profession
    public function getWorkersByProfession($profession)
    {
        $database = $this->firebaseDB();

        $workers = $database->getReference("service_workers/$profession")->getValue();

        return response()->json($workers);
    }

    // GET single worker profile
    public function getWorkerProfile($profession, $workerId)
    {
        $database = $this->firebaseDB();

        $worker = $database->getReference("service_workers/$profession/$workerId")->getValue();

        return response()->json($worker);
    }
}