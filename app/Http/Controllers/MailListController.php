<?php

namespace App\Http\Controllers;

use App\Services\MailmanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

class MailListController extends Controller
{

    private MailmanService $mailmanService;

    public function __construct(MailmanService $mailmanService)
    {
        $this->mailmanService = $mailmanService;
    }

    public function index()
    {
        $mailLists = $this->mailmanService->fetchAllMailLists();

        return Inertia::render('MailLists/Index', [
            'mailLists' => $mailLists,
        ]);
    }

    public function create()
    {
        return Inertia::render('MailLists/Create');
    }

    public function store(Request $request)
    {
    }

    public function show($id)
    {
        $mailList = $this->mailmanService->fetchMailList($id);

        return Inertia::render('MailLists/Show', [
            'mailList' => $mailList,
        ]);
    }

//    public function edit($id)
//    {
//    }

//    public function update(Request $request, $id)
//    {
//    }

    public function destroy($id)
    {
        $this->mailmanService->deleteMailList($id);
        return redirect()->route('mail-list.index');
    }

    public function removeMember($listId, $memberEmail)
    {
        //potential errors are flashed to the session
        $this->mailmanService->removeMemberFromMailList($listId, $memberEmail);
        return \Redirect::back();
    }
}
