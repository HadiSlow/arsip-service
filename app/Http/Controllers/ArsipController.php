<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class ArsipController extends Controller
{
    public function index()
    {
        $arsips = Arsip::Latest()->get();
        return view('arsips.index',  ['arsips' => $arsips]);
    }
    public function create()
    {
        return view('arsips.create');  
    }

    public function store(Request $request)
    {
        $request->validate([
            'archive_code' => 'required|unique:arsips',
            'title' => 'required',
            'description' => 'nullable',
            'category' => 'required',
            'upload_at' => 'required|date',
            'file_path' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
        ]);

   
        arsip::create([
            'archive_code' => $request->archive_code,
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
            'upload_at' => $request->upload_at,
            'file_path' => $request->file('file_path') ? $request->file('file_path')->store('arsips', 'public') : null,
        ]);

        return redirect()->route('arsip.index');
    }

    public function destroy(Arsip $arsip)
    {
        $arsip->delete();
        return redirect()->route('arsip.index');
    }

 public function edit(Arsip $arsip)
{
    return view('arsips.edit', compact('arsip'));
}

public function update(Request $request, Arsip $arsip)
{
    $request->validate([
        'archive_code' => 'required|unique:arsips,archive_code,' . $arsip->id,
        'title' => 'required',
        'description' => 'nullable',
        'category' => 'required',
        'upload_at' => 'required|date',
        'file_path' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
    ]);

    // Hapus file lama jika diupdate
    if ($request->hasFile('file_path')) {
        if ($arsip->file_path && Storage::disk('public')->exists($arsip->file_path)) {
            Storage::disk('public')->delete($arsip->file_path);
        }

        $file_path = $request->file('file_path')->store('arsips', 'public');
    } else {
        $file_path = $arsip->file_path;
    }

    $arsip->update([
        'archive_code' => $request->archive_code,
        'title' => $request->title,
        'description' => $request->description,
        'category' => $request->category,
        'upload_at' => $request->upload_at,
        'file_path' => $file_path,
    ]);

    return redirect()->route('arsip.index')->with('success', 'Data arsip berhasil diupdate.');
}


}
