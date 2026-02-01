<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    // 1. Melihat semua quotes
    public function index()
    {
        $quotes = Quote::latest()->get();
        return view('quotes.index', compact('quotes'));
    }

    // 2. Form tambah quote
    public function create()
    {
        return view('quotes.create');
    }

    // 3. Simpan quote baru
    public function store(Request $request)
    {
        $request->validate([
            'author' => 'required|max:100',
            'content' => 'required',
        ]);

        Quote::create($request->all());
        return redirect()->route('quotes.index')->with('success', 'Quote berhasil ditambahkan!');
    }

    // 4. Form edit quote
    public function edit($id)
    {
        $quote = Quote::findOrFail($id);
        return view('quotes.edit', compact('quote'));
    }

    // 5. Update data quote
    public function update(Request $request, $id)
    {
        $request->validate([
            'author' => 'required|max:100',
            'content' => 'required',
        ]);

        $quote = Quote::findOrFail($id);
        $quote->update($request->all());

        return redirect()->route('quotes.index')->with('success', 'Quote berhasil diperbarui!');
    }

    // 6. Hapus quote
    public function destroy($id)
    {
        $quote = Quote::findOrFail($id);
        $quote->delete();

        return redirect()->route('quotes.index')->with('success', 'Quote telah dihapus.');
    }
}