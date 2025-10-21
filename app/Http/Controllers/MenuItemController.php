<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\repositories\MenuItemRepository;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MenuItemController extends Controller
{
    private $menuItemRepository;

    public function __construct(MenuItemRepository $menuItemRepository)
    {
        $this->menuItemRepository = $menuItemRepository;
    }

    public function index()
    {
        $jsonTree = $this->menuItemRepository->getTree();

        return Inertia::render('MenuBar/Index', [
            'menuItems' => $jsonTree,
        ]);
    }

    public function update(Request $request, MenuItem $menuItem)
    {
        $data = $request->validate([
            'label' => ['required'],
            'first_child_id' => ['required'],
            'left_neighbour_id' => ['required'],
            'web_page_id' => ['required', 'exists:web_pages'],
        ]);

        $menuItem->update($data);

        return $menuItem;
    }

    public function destroy(MenuItem $menuItem)
    {
        $menuItem->delete();

        return response()->json();
    }
}
