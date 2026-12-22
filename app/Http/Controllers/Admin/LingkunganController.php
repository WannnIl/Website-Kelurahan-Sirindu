<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lingkungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LingkunganController extends Controller
{
    public function index()
    {
        $lingkungans = Lingkungan::all();
        return view('admin.lingkungan.index', compact('lingkungans'));
    }

    public function edit(Lingkungan $lingkungan)
    {
        return view('admin.lingkungan.edit', compact('lingkungan'));
    }

    public function update(Request $request, Lingkungan $lingkungan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'area_size' => 'nullable|string|max:255',
            'population' => 'nullable|string|max:255',
            'livelihood' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480',
            'image2' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480',
            'image3' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480',
        ]);

        $data = $request->except(['image', 'image2', 'image3', 'delete_image', 'delete_image2', 'delete_image3']);

        if ($request->hasFile('image')) {
            if ($lingkungan->image) {
                Storage::disk('public')->delete($lingkungan->image);
            }
            $data['image'] = $request->file('image')->store('lingkungan', 'public');
        } elseif ($request->input('delete_image') == '1') {
            if ($lingkungan->image) {
                Storage::disk('public')->delete($lingkungan->image);
            }
            $data['image'] = null;
        }

        if ($request->hasFile('image2')) {
            if ($lingkungan->image2) {
                Storage::disk('public')->delete($lingkungan->image2);
            }
            $data['image2'] = $request->file('image2')->store('lingkungan', 'public');
        } elseif ($request->input('delete_image2') == '1') {
            if ($lingkungan->image2) {
                Storage::disk('public')->delete($lingkungan->image2);
            }
            $data['image2'] = null;
        }

        if ($request->hasFile('image3')) {
            if ($lingkungan->image3) {
                Storage::disk('public')->delete($lingkungan->image3);
            }
            $data['image3'] = $request->file('image3')->store('lingkungan', 'public');
        } elseif ($request->input('delete_image3') == '1') {
            if ($lingkungan->image3) {
                Storage::disk('public')->delete($lingkungan->image3);
            }
            $data['image3'] = null;
        }

        $lingkungan->update($data);

        return redirect()->back()->with('success', 'Data Lingkungan berhasil diperbarui.');
    }
}
