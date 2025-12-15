<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

use App\Models\User;
use App\Models\Promo;
use App\Models\Menu;

class HomeController extends Controller
{
    // USER----------------------------------------------------------------
    public function index()
    {
        $data = Promo::all();
        return view('home.userpage', ['data' => $data]);
    }

    public function contact()
    {

        $menu = Menu::all();
        return view('home.contact', compact('menu'));
    
    }

    public function team()
    {
        return view('home.team');
    }
    
    public function outlet()
    {
        return view('home.outlet');
    }
    
    public function downloadapk()
    {
        return view('home.downloadapk');
    }

    public function menu()
    {
        $originalMenus = Menu::where('kategori', 'original')->get();
        $susuMenus = Menu::where('kategori', 'susu')->get();
        $sodaMenus = Menu::where('kategori', 'soda')->get();
        $lemonMenus = Menu::where('kategori', 'lemon')->get();
        $spesialMenus = Menu::where('kategori', 'spesial')->get();
        $botolMenus = Menu::where('kategori', 'botol')->get();

        return view('home.menu', compact('originalMenus', 'susuMenus', 'sodaMenus', 'lemonMenus', 'spesialMenus', 'botolMenus'));
    }
    
    public function manfaat()
    {
        return view('home.benefit');
    }
    
    public function kirimWA(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|numeric',
            'address' => 'required|string|max:255',
            'menu' => 'required|array',
            'message' => 'required|string',
        ]);
    
        // Jika validasi berhasil, lanjutkan dengan proses pengiriman pesan WhatsApp
        // ...
    
        // Contoh mengirimkan pesan WhatsApp
        // ...
    
        return redirect()->back()->with('success', 'Pesanan berhasil dikirim!');
    }
    
    



}
