<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

class AdminDocumentController extends Controller
{
    public function index()
    {
        $documents = AdminDocument::orderBy('type')->orderBy('name')->get();
        return view('admin.documents.index', compact('documents'));
    }

    public function create()
    {
        return view('admin.documents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:venta,arriendo,administracion',
            'description' => 'nullable|string|max:500',
            'file' => 'required|file|mimes:pdf,doc,docx|max:10240'
        ]);

        $file = $request->file('file');
        $path = $file->store('admin-documents', 'public');

        AdminDocument::create([
            'name' => $request->name,
            'type' => $request->type,
            'description' => $request->description,
            'file_path' => $path,
            'active' => true
        ]);

        return redirect()->route('admin.documents.index')
            ->with('success', 'Documento subido exitosamente');
    }

    public function destroy(AdminDocument $document)
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return redirect()->route('admin.documents.index')
            ->with('success', 'Documento eliminado exitosamente');
    }

    public function sendEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'name' => 'required|string|max:255',
            'documents' => 'required|array|min:1',
            'message' => 'nullable|string|max:1000'
        ]);

        $documents = AdminDocument::whereIn('id', $request->documents)->get();
        
        try {
            Mail::send('emails.admin-documents', [
                'clientName' => $request->name,
                'message' => $request->message,
                'documents' => $documents
            ], function ($mail) use ($request, $documents) {
                $mail->to($request->email)
                     ->cc('gerencia@ventadirectaquindio.com')
                     ->subject('Documentos - Venta Directa Quindío');
                
                foreach ($documents as $doc) {
                    $mail->attach(storage_path('app/public/' . $doc->file_path), [
                        'as' => $doc->name . '.' . pathinfo($doc->file_path, PATHINFO_EXTENSION)
                    ]);
                }
            });

            return response()->json([
                'success' => true,
                'message' => 'Documentos enviados exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al enviar documentos'
            ], 500);
        }
    }
}