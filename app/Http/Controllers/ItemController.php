<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use App\Models\Lending;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with(['category', 'lendings'])->get();

        return view('admin.items.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'total' => 'required|numeric'
        ]);

        Item::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'total' => $request->total,
            'repair' => 0
        ]);

        return redirect('/admin/items')->with('success', 'Item berhasil ditambahkan');
    }

    public function edit($id)
    {
        $item = Item::findOrFail($id);
        $categories = Category::all();

        return view('admin.items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $item = Item::findOrFail($id);

        $repair = $item->repair + ($request->new_broken ?? 0);

        $item->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'total' => $request->total,
            'repair' => $repair
        ]);

        return redirect('/admin/items')->with('success', 'Item berhasil diupdate');
    }

    public function destroy($id)
    {
        $item = Item::findOrFail($id);

        $item->delete();

        return redirect('/admin/items')->with('success', 'Item berhasil dihapus');
    }

    public function lending($id)
    {
        $item = Item::with('lendings')->findOrFail($id);
        return view('admin.items.lending', compact('item'));
    }

    public function export()
    {
        $items = Item::with('category')->get();

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=items.xls");

        echo "Category\tName\tTotal\tRepair\tLast Updated\n";

        foreach ($items as $item) {
            echo $item->category->name . "\t";
            echo $item->name . "\t";
            echo $item->total . "\t";
            echo ($item->repair == 0 ? '-' : $item->repair) . "\t";
            echo date('d F Y', strtotime($item->updated_at)) . "\n";
        }

        exit;
    }

    public function staffItems()
    {
        $items = Item::with('category')->get();
        return view('staff.items.index', compact('items'));
    }
}