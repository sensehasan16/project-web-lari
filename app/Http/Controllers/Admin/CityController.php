<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CityController extends Controller
{
    public function index(): View
    {
        $cities = City::withCount('events')->orderBy('name')->get();

        return view('admin.cities.index', compact('cities'));
    }

    public function create(): View
    {
        return view('admin.cities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:cities,name'],
        ]);

        City::create($validated);

        return redirect()->route('admin.cities.index')->with('success', 'Kota berhasil ditambahkan.');
    }

    public function edit(City $city): View
    {
        return view('admin.cities.edit', compact('city'));
    }

    public function update(Request $request, City $city): RedirectResponse
    {
        $validated = $request->validate([
            // unique diabaikan untuk baris milik $city sendiri (ignore($city->id))
            'name' => ['required', 'string', 'max:100', 'unique:cities,name,' . $city->id],
        ]);

        $city->update($validated);

        return redirect()->route('admin.cities.index')->with('success', 'Kota berhasil diperbarui.');
    }

    public function destroy(City $city): RedirectResponse
    {

        if ($city->events()->exists()) {
            return back()->with('error', 'Kota tidak bisa dihapus karena masih digunakan oleh event aktif.');
        }

        $city->delete();

        return redirect()->route('admin.cities.index')->with('success', 'Kota berhasil dihapus.');
    }
}