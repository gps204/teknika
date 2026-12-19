<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Menu;
use App\Services\Admin\MenuService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class MenuController extends Controller
{
    protected $menuService;

    public function __construct(MenuService $menuService)
    {
        $this->menuService = $menuService;
    }

    public function index(Request $request)
    {
        return view('admin.menus.index');
    }

    public function getData(Request $request)
    {
        $data = Menu::latest()->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                $editUrl = route('admin.menus.edit', $row->id);
                $deleteUrl = route('admin.menus.destroy', '___id___'); // Placeholder
                $btn = '<a href="' . $editUrl . '" class="btn btn-primary btn-sm me-1">Edit</a>';
                $btn .= '<button class="btn btn-danger btn-sm delete-btn" data-id="' . $row->id . '">Delete</button>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        $languages = Language::all();
        $menus = $this->menuService->getAllMenus();

        return view('admin.menus.create', compact('languages', 'menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $menu = $this->menuService->createMenu([
            'title' => $request->input('title'),
            'date' => now(),
        ]);

        return redirect()->route('admin.menus.items.create', ['menu' => $menu->id])
            ->with('success', 'Menu created successfully. You can now add items to it.');

    }

    public function edit($id)
    {
        $menu = $this->menuService->getMenuById($id);

        return view('admin.menus.edit', compact('menu'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $this->menuService->updateMenu($id, [
            'title' => $request->input('title'),
        ]);

        return redirect()->route('admin.menus.index')->with('success', 'Menu updated successfully.');
    }

    public function destroy($id)
    {
        try {
            $menu = Menu::findOrFail($id);
            $menu->delete();

            return response()->json([
                'success' => true,
                'message' => 'Menu deleted successfully.',
            ]);
        } catch (\Exception $e) {
            \Log::error('Error deleting menu: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error deleting menu. Please try again.',
            ]);
        }
    }
}