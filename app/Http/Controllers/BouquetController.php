<?php

namespace App\Http\Controllers;

use App\Models\Bouquet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BouquetController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'bouquets' => Bouquet::latest()->get(),
            'total' => Bouquet::count(),
            'stok' => Bouquet::sum('stock'),
            'habis' => Bouquet::where('stock', 0)->count(),
        ]);
    }

    public function create()
    {
        return view('bouquets.form', ['bouquet' => new Bouquet]);
    }

    public function store(Request $request)
    {
        Bouquet::create($this->data($request));

        return redirect()->route('dashboard')->with('ok', 'Buket ditambahkan.');
    }

    public function edit(Bouquet $bouquet)
    {
        return view('bouquets.form', compact('bouquet'));
    }

    public function update(Request $request, Bouquet $bouquet)
    {
        $data = $this->data($request);

        if (isset($data['image']) && $bouquet->image) {
            Storage::disk('public')->delete($bouquet->image);
        }

        $bouquet->update($data);

        return redirect()->route('dashboard')->with('ok', 'Buket diperbarui.');
    }

    public function destroy(Bouquet $bouquet)
    {
        if ($bouquet->image) {
            Storage::disk('public')->delete($bouquet->image);
        }

        $bouquet->delete();

        return back()->with('ok', 'Buket dihapus.');
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('bouquets', 'public');
        } else {
            unset($data['image']);
        }

        return $data;
    }
}
