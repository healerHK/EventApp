<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::all();
        return view('items.item_list', compact('items'));
    }

    public function show($id)
    {
        $item = Item::findOrFail($id);
        return view('items.item_detail', compact('item'));
    }
}