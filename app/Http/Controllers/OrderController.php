<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Kreait\Firebase\ServiceAccount;

class OrderController extends Controller
{
    public function index()
    {
        $factory = (new Factory)
            ->withServiceAccount(storage_path('app/firebase_credentials.json'));

        $firestore = $factory->createFirestore();
        $database = $firestore->database();

        $orders = $database->collection('orders')->documents();

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $factory = (new Factory)
            ->withServiceAccount(storage_path('app/firebase_credentials.json'));

        $firestore = $factory->createFirestore();
        $database = $firestore->database();

        $database->collection('orders')->add([
            'name' => $request->name,
            'product' => $request->product,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'address' => $request->address
        ]);

        return response()->json(['message' => 'Order added']);
    }
}