<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DataSensor; // <-- Import model
use Illuminate\Http\Request;

class SensorDataController extends Controller
{
    /**
     * Menggantikan api/insert.php
     */
    public function store(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            'esp_suhu' => 'required|numeric',
            'esp_kelembapan' => 'required|numeric',
        ]);

        // Simpan ke database menggunakan Eloquent
        $data = DataSensor::create($validated);

        return response()->json([
            "message" => "Data masuk bro",
            "data" => $data
        ], 201); // 201 = Created
    }

    /**
     * Menggantikan api/read.php
     */
    public function latest()
    {
        // Ambil data terbaru
        $latestData = DataSensor::latest()->first();

        if ($latestData) {
            return response()->json([
                'temperature' => $latestData->esp_suhu,
                'humidity' => $latestData->esp_kelembapan,
                'timestamp' => $latestData->created_at->format('Y-m-d H:i:s'), // Format timestamp
                'sisaPakan' => rand(20, 100) // Logika sisa pakan Anda
            ]);
        }

        return response()->json(['error' => 'Data tidak ditemukan'], 404);
    }
}