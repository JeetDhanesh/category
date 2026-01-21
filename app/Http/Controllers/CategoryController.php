<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Category::with('parent');

            // END-LEVEL FILTER: Show children of ANY selected category (Main or Sub)
            if ($request->filled('filter_parent')) {
                $query->where('parent_id', $request->filter_parent);
            }

            // SEARCH: Jeet Logic
            if ($request->has('search') && !empty($request->search['value'])) {
                $searchValue = $request->search['value'];
                $query->where(function($q) use ($searchValue) {
                    $q->where('name', 'like', "%$searchValue%")
                      ->orWhereHas('parent', function($sub) use ($searchValue) {
                          $sub->where('name', 'like', "%$searchValue%");
                      });
                });
            }

            return DataTables::of($query->orderBy('position', 'asc'))
                ->addIndexColumn()
                ->addColumn('parent_name', function($row) {
                    return $row->parent ? $row->parent->name : 'Main';
                })
                ->addColumn('action', function($row) {
                    return '<button class="btn btn-sm btn-danger">Delete</button>';
                })
                ->rawColumns(['parent_name', 'action'])
                ->make(true);
        }

        // Get ALL categories for the dropdowns to allow end-level filtering
        $allCategories = Category::all(); 
        return view('categories', compact('allCategories'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required']);

        $category = Category::create([
            'name' => $request->name,
            'parent_id' => $request->parent_id,
            'position' => Category::max('position') + 1
        ]);

        return response()->json([
            'success' => 'Category added successfully!',
            'category' => $category
        ]);
    }

    public function updateOrder(Request $request)
    {
        if ($request->has('order')) {
            foreach ($request->order as $item) {
                Category::where('id', $item['id'])->update(['position' => $item['position']]);
            }
        }
        return response()->json(['status' => 'success']);
    }
}