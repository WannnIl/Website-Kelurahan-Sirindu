<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Demographic;
use Illuminate\Http\Request;

class DemographicController extends Controller
{
    public function index()
    {
        $demographic = Demographic::first() ?? new Demographic([
            'total_population' => 0,
            'male_population' => 0,
            'female_population' => 0,
        ]);
        return view('admin.demographics.index', compact('demographic'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'total_population' => 'required|integer|min:0',
            'male_population' => 'required|integer|min:0',
            'female_population' => 'required|integer|min:0',
        ]);

        $demographic = Demographic::first();
        
        if ($demographic) {
            $demographic->update($request->all());
        } else {
            Demographic::create($request->all());
        }

        return redirect()->route('admin.demographics.index')->with('success', 'Data demografi berhasil diperbarui.');
    }
}
