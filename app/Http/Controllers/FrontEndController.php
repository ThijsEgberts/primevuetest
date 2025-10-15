<?php

namespace App\Http\Controllers;

use App\Models\WebPage;
use App\repositories\WebPageRepository;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FrontEndController extends Controller
{
    private $webPageRepository;

    public function __construct(WebPageRepository $webPageRepository)
    {
        $this->webPageRepository = $webPageRepository;
    }

    public function showPage(Request $request, $slug)
    {
        $webPage = $this->webPageRepository->findOneBy('slug', $slug);

        if  ($webPage === null) {
            abort(404);
        }

        //TODO public view guard?

        return Inertia::render('PageTemplate', [
            'webPage' => $webPage
        ]);
    }
}
