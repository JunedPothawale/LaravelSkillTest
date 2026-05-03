<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    private $file = 'products.json';

    private function readData()
    {
        if (!Storage::exists($this->file)) {
            Storage::put($this->file, json_encode([]));
        }
        return json_decode(Storage::get($this->file), true);
    }

    private function writeData($data)
    {
        Storage::put($this->file, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function index()
    {
        return view('index');
    }

    public function fetch()
    {
        return response()->json($this->readData());
    }

    public function store(Request $req)
    {

        $validated = $req->validate([
            'name' => 'required|string|max:255',
            'qty' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0'
        ]);

        $data = $this->readData();

        $data[] = [
            "name" => $validated['name'],
            "qty" => (int)$validated['qty'],
            "price" => (float)$validated['price'],
            "datetime" => now()->toDateTimeString()
        ];

        $this->writeData($data);

        return response()->json(["status" => "saved"]);
    }

    public function update(Request $req)
    {
        $validated = $req->validate([
            'name' => 'required|string|max:255',
            'qty' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'index' => 'required|integer'
        ]);

        $data = $this->readData();

        if (!isset($data[$validated['index']])) {
            return response()->json(["error" => "Invalid index"], 400);
        }

        $data[$validated['index']] = [
            "name" => $validated['name'],
            "qty" => (int)$validated['qty'],
            "price" => (float)$validated['price'],
            "datetime" => now()->toDateTimeString()
        ];

        $this->writeData($data);

        return response()->json(["status" => "updated"]);
    }


    public function delete($index)
    {
        $data = $this->readData();

        if (!isset($data[$index])) {
            return response()->json(["error" => "Invalid index"], 400);
        }

        array_splice($data, $index, 1);

        $this->writeData($data);

        return response()->json(["status" => "deleted"]);
    }
}
