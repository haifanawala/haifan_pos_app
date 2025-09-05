<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Menu;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('orderItems.menu')->get();
        return view('pesanan.index', compact('orders'));
    }

    public function create()
    {
        $menus = Menu::all();
        return view('pesanan.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'table_number' => 'required|integer|min:1',
            'menus' => 'required|array',
        ]);

        // Check if at least one menu is selected with quantity > 0 and exists
        $hasValidMenu = false;
        foreach ($request->menus as $menu_id => $qty) {
            if ($qty > 0 && Menu::find($menu_id)) {
                $hasValidMenu = true;
                break;
            }
        }

        if (!$hasValidMenu) {
            return back()->withErrors(['menus' => 'Pilih minimal 1 menu dengan jumlah > 0.'])->withInput();
        }

        // Additional check for customer data
        if (empty(trim($request->customer_name)) || !$request->table_number) {
            return back()->withErrors(['error' => 'Nama pelanggan dan nomor meja wajib diisi.'])->withInput();
        }

        $total = 0;
        foreach ($request->menus as $menu_id => $qty) {
            if ($qty > 0) {
                $menu = Menu::find($menu_id);
                if ($menu) {
                    $total += $menu->price * $qty;
                }
            }
        }

        $order = Order::create([
            'customer_name' => $request->customer_name,
            'table_number' => $request->table_number,
            'total_price' => $total
        ]);

        foreach ($request->menus as $menu_id => $qty) {
            if ($qty > 0) {
                $menu = Menu::find($menu_id);
                if ($menu) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id' => $menu->id,
                        'quantity' => $qty,
                        'subtotal' => $menu->price * $qty
                    ]);
                }
            }
        }

        return redirect()->route('pesanan.show', $order);
    }

    public function show(Order $order)
    {
        $order->load('orderItems.menu');
        return view('pesanan.show', compact('order'));
    }


}
