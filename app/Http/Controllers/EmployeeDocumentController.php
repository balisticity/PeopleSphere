<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeDocumentController extends Controller
{
    public function store(Request $request, Employee $employee)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ]);

        $file = $request->file('file');

        $employee->documents()->create([
            'title' => $request->title,
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $file->store('documents'), // private disk
            'uploaded_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Document uploaded.');
    }

    public function download(EmployeeDocument $document)
    {
        return Storage::download($document->file_path, $document->original_name);
    }

    public function destroy(EmployeeDocument $document)
    {
        Storage::delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document deleted.');
    }
}