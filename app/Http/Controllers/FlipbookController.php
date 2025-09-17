<?php

namespace App\Http\Controllers;

use App\Models\Flipbook;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class FlipbookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $flipbooks = Flipbook::orderBy('id', 'desc')->paginate(10);
        return view('flipbooks.index', compact('flipbooks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('flipbooks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'pdf_file' => 'required|file|mimes:pdf|max:20480', // max 20MB
        ]);

        if ($request->hasFile('pdf_file')) {
            // Simpan file ke storage/app/public/flipbooks
            $path = $request->file('pdf_file')->store('flipbooks', 'public');

            // Buat hash unik
            $hash = Str::random(12);

            // Simpan data ke database
            Flipbook::create([
                'title' => $request->title,
                'hash' => $hash,
                'file_path' => $path,
            ]);

            return redirect()->route('flipbooks.index')->with('success', 'Flipbook berhasil dibuat!');
        }

        return back()->with('error', 'Gagal mengupload file.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Flipbook $flipbook)
    {
        // Hapus file dari storage
        if (Storage::disk('public')->exists($flipbook->file_path)) {
            Storage::disk('public')->delete($flipbook->file_path);
        }

        // Hapus record dari database
        $flipbook->delete();

        return redirect()->route('flipbooks.index')->with('success', 'Flipbook berhasil dihapus.');
    }

    /**
     * Display the public view of the flipbook.
     */
    public function publicView($hash)
    {
        $flipbook = Flipbook::where('hash', $hash)->firstOrFail();

        // 1. Buat variabel $url dari file_path yang tersimpan di database
        $url = Storage::url($flipbook->file_path);

        // 2. Kirim variabel $url ke view bersama dengan $flipbook
        return view('vendor.flipbook.pdfs.view', compact('flipbook', 'url'));
    }
}