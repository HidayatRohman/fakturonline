<?php

namespace App\Http\Controllers;

use App\Models\Faktur;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FakturController extends Controller
{
    public function index()
    {
        $fakturs = Faktur::query()
            ->latest('tanggal')
            ->paginate(10)
            ->through(fn ($f) => [
                'id' => $f->id,
                'nomor' => $f->nomor,
                'tanggal' => $f->tanggal->format('Y-m-d'),
                'pelanggan' => $f->pelanggan,
                'total' => (string) $f->total,
            ]);

        return Inertia::render('faktur/Index', [
            'fakturs' => $fakturs,
        ]);
    }

    public function create()
    {
        return Inertia::render('faktur/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor' => ['required', 'string', 'max:100', 'unique:fakturs,nomor'],
            'tanggal' => ['required', 'date'],
            'pelanggan' => ['nullable', 'string', 'max:255'],
            'total' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
        ]);

        Faktur::create($validated);

        return redirect()->route('faktur.index')
            ->with('status', 'Faktur created');
    }

    public function edit(Faktur $faktur)
    {
        return Inertia::render('faktur/Edit', [
            'faktur' => [
                'id' => $faktur->id,
                'nomor' => $faktur->nomor,
                'tanggal' => $faktur->tanggal->format('Y-m-d'),
                'pelanggan' => $faktur->pelanggan,
                'total' => (string) $faktur->total,
                'keterangan' => $faktur->keterangan,
            ],
        ]);
    }

    public function update(Request $request, Faktur $faktur)
    {
        $validated = $request->validate([
            'nomor' => ['required', 'string', 'max:100', 'unique:fakturs,nomor,'.$faktur->id],
            'tanggal' => ['required', 'date'],
            'pelanggan' => ['nullable', 'string', 'max:255'],
            'total' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $faktur->update($validated);

        return redirect()->route('faktur.index')
            ->with('status', 'Faktur updated');
    }

    public function destroy(Faktur $faktur)
    {
        $faktur->delete();

        return redirect()->route('faktur.index')
            ->with('status', 'Faktur deleted');
    }
}
