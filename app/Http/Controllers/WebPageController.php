<?php

namespace App\Http\Controllers;

use App\Models\WebPage;
use App\repositories\WebPageRepository;
use Illuminate\Http\Request;
use Inertia\Inertia;

class WebPageController extends Controller
{
    private WebPageRepository $webPageRepository;
    public function __construct(WebPageRepository $webPageRepository)
    {
        $this->webPageRepository = $webPageRepository;
    }

    public function index()
    {
        $webPages = $this->webPageRepository->all();
        return Inertia::render('Books/Index', [
            'webPages' => $webPages
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required'],
            'slug' => ['required'],
            'content' => ['required'],
            'slug_is_editable' => ['boolean'],
            'deletable' => ['boolean'],
        ]);

        return WebPage::create($data);
    }

    public function show(WebPage $webPage)
    {
        return $webPage;
    }

    public function update(Request $request, WebPage $webPage)
    {
        $data = $request->validate([
            'title' => ['required'],
            'slug' => ['required'],
            'content' => ['required'],
            'slug_is_editable' => ['boolean'],
            'deletable' => ['boolean'],
        ]);

        $webPage->update($data);

        return $webPage;
    }

    public function destroy(WebPage $webPage)
    {
        $webPage->delete();

        return response()->json();
    }

    public function exportWebPages()
    {
        return WebPage::all();
    }
}
