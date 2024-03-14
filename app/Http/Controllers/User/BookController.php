<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Admin\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('User.Books.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return view('User.Books.view', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        //
    }

    public function samplePDF(Book $book)
    {
        $pages = $book->pages * 0.1;
        $mpdf = new Mpdf();
        $mpdf->SetSourceFile(public_path('storage/' . $book->pdf));
        for ($pageNum = 1; $pageNum <= $pages; $pageNum++) {
            $template = $mpdf->ImportPage($pageNum);
            $mpdf->UseTemplate($template);
            if ($pageNum != 1 && $pageNum != $pages) {
                $mpdf->AddPage();
            }
        }
        $mpdf->Output();
    }

    public function downloadPdf(Book $book)
    {
        if (Storage::disk('public')->exists($book->pdf)) {
            $pdfPath = str_replace('/','\\',$book->pdf);
            $filePath = public_path()."\\storage\\".$pdfPath;
            return response()->download($filePath,$book->name.".pdf");
        } else {
            abort(404);
        }
    }
}
