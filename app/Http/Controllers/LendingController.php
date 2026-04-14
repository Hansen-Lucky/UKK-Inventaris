<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lending;
use App\Models\Item;

class LendingController extends Controller
{
    public function index()
    {
        $lendings = Lending::with('item')->latest()->get();
        return view('staff.lending.index', compact('lendings'));
    }

    public function create()
    {
        $items = Item::all();
        return view('staff.lending.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'borrow_signature' => 'required',
            'items' => 'required|array',
            'items.*' => 'required',
            'totals' => 'required|array',
            'totals.*' => 'required|numeric|min:1',
            'note' => 'required'
        ]);

        $errors = [];

        foreach ($request->items as $index => $itemId) {
            if (!$itemId || !$request->totals[$index]) continue;

            $item = Item::find($itemId);
            if (!$item) continue;

            $borrowed = $item->lendings()->whereNull('returned_at')->sum('total');
            $available = $item->total - $item->repair - $borrowed;

            if ($request->totals[$index] > $available) {
                $errors[] = $item->name;
            }
        }

        if ($errors) {
            return back()->withInput()->with('error', 'Stock tidak cukup: ' . implode(', ', $errors));
        }

        foreach ($request->items as $index => $itemId) {
            if (!$itemId || !$request->totals[$index]) continue;

            Lending::create([
                'item_id' => $itemId,
                'total' => $request->totals[$index],
                'name' => $request->name,
                'note' => $request->note,
                'date' => now(),
                'edited_by' => session('name') ?? 'Staff',
                'borrow_signature' => $request->borrow_signature
            ]);
        }

        return redirect('/staff/lending')->with('success', 'Lending successfully added');
    }

    public function returned(Request $request, $id)
    {
        $request->validate([
            'returner_name' => 'required',
            'returned_total' => 'required|numeric|min:1',
            'return_note' => 'required',
            'return_signature' => 'required'
        ]);

        $lending = Lending::findOrFail($id);

        if ($lending->returned_at) {
            return back()->with('error', 'Item already returned!');
        }

        if ($request->returned_total > $lending->total) {
            return back()->with('error', 'Return total exceeds borrowed total!');
        }

        $remaining = $lending->total - $request->returned_total;

        $lending->update([
            'total' => $remaining,
            'returned_total' => $request->returned_total,
            'returner_name' => $request->returner_name,
            'return_note' => $request->return_note,
            'return_signature' => $request->return_signature,
            'edited_by' => session('name') ?? 'Staff'
        ]);

        if ($remaining == 0) {
            $lending->update([
                'returned_at' => now()
            ]);
        }

        return redirect('/staff/lending')->with('success', 'Return berhasil diproses');
    }

    public function destroy($id)
    {
        Lending::findOrFail($id)->delete();
        return back()->with('success', 'Success deleted one data lending!');
    }

    public function export()
    {
        $lendings = Lending::with('item')->get();

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=lendings.xls");

        echo "Item\tTotal Pinjam\tNama Peminjam\tCatatan Pinjam\tTgl Pinjam\tTanda Tangan Peminjam\tNama Pengembali\tTotal Dikembalikan\tCatatan Kembali\tTgl Kembali\tTanda Tangan Pengembali\tDiubah Oleh\n";

        foreach ($lendings as $l) {
            echo ($l->item->name ?? 'Item Dihapus') . "\t";
            echo $l->total . "\t";
            echo $l->name . "\t";
            echo ($l->note ?: '-') . "\t";
            echo date('d F Y', strtotime($l->date)) . "\t";

            echo ($l->borrow_signature ? 'Tersedia' : '-') . "\t";

            echo ($l->returner_name ?: '-') . "\t";
            echo ($l->returned_total ?: '0') . "\t";
            echo ($l->return_note ?: '-') . "\t";
            echo ($l->returned_at ? date('d F Y', strtotime($l->returned_at)) : '-') . "\t";
            echo ($l->return_signature ? 'Tersedia' : '-') . "\t";

            echo ($l->edited_by ?: '-') . "\n";
        }

        exit;
    }
}
