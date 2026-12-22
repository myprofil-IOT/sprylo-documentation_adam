<?php

namespace App\Http\Controllers;

use App\Models\Documentation;
use Illuminate\View\View;

class DocumentationController extends Controller
{
    public function index(): View
    {
        $documentations = Documentation::where('status', 'tersedia')
            ->orderBy('code')
            ->get();

        return view('documentation.index', compact('documentations'));
    }
}