<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

use App\Models\User;
use App\Models\Varian;
use App\Models\Promo;
use App\Models\Menu;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    //
    
    // ADMIN USER ----------------------------------------------------------------
    public function akuadmin()
    {
        return view('admin.adminpage');  
    }
    
    public function getDataCounts()
    {
        $menuCount = Menu::count();
        $varianCount = Varian::count();
        $promoCount = Promo::count();

        return response()->json([
            'menu' => $menuCount,
            'varian' => $varianCount,
            'promo' => $promoCount
        ]);
    }

    public function adminuser()
    {
        $data = User::get();
        
        return view('admin.adminuser', compact('data')); 
    }
    
    public function create()
    {
        return view('admin.create');  
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'email'     => 'required|email',
            'nama'      => 'required',
            'password'  => 'required',
        ]);

        if($validator->fails()) return redirect()->back()->withErrors($validator);

        $data['email']      = $request->email;
        $data['name']       = $request->nama;
        $data['password']   = Hash::make($request->password);

        User::create($data);

        return redirect()->route('admin.adminuser')->with('success', 'Data User Berhasil Ditambahkan');
    }
    
    public function edit(Request $request,$id){
        $data = User::find($id);

        return view('admin.edit', compact('data'));
    }

    public function update(Request $request,$id){
        $validator = Validator::make($request->all(),[
            'email'     => 'required|email',
            'nama'      => 'required',
            'password'  => 'nullable',
        ]);

        if($validator->fails()) return redirect()->back()->withErrors($validator);

        $data['email']      = $request->email;
        $data['name']       = $request->nama;
        
        if($request->password){
            $data['password']   = Hash::make($request->password);
        }

        User::whereId($id)->update($data);

        return redirect()->route('admin.adminuser')->with('success', 'Data User Berhasil Diedit');
    }

    public function delete(Request $request, $id){
        $data = User::find($id);

        if($data){
            $data->delete();
        }
        
        return redirect()->route('admin.adminuser')->with('success', 'Data User Berhasil Dihapus');
    }

    // ADMIN VARIAN ----------------------------------------------------------------
    public function varian()
    {
        $data = Varian::all();
        return view('admin.varian', compact('data'));  
    }
    
    public function createvarian()
    {
        return view('admin.createvarian');  
    }

    public function add_varian(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'varian'      => 'required',
        ]);

        if($validator->fails()) return redirect()->back()->withErrors($validator);

        $varian = new Varian;

        $varian->nama_varian = $request->varian;
        $varian->save();

        return redirect()->route('admin.varian')->with('success', 'Data Varian Berhasil Ditambahkan');
    }

    public function deletevarian(Request $request, $id){
        $data = Varian::find($id);

        if($data){
            $data->delete();
        }
        
        return redirect()->route('admin.varian')->with('success', 'Data Varian Berhasil Dihapus');
    }

    // ADMIN PROMO ----------------------------------------------------------------
    public function promo()
    {
        $data = Promo::get();
        return view('admin.promo', compact('data'));  
    }
    
    public function createpromo()
    {
        return view('admin.createpromo');  
    }

    public function add_promo(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'gambar'        => 'required|mimes:png,jpg,jpeg|max:5120',
            'promo'         => 'required',
        ]);

        if($validator->fails()) return redirect()->back()->withErrors($validator);

        // $gambar = $request->file('gambar');
        // $filename = date('Y-m-d').$gambar->getClientOriginalName();
        // $path = 'img-promo/'.$filename;

        // Storage::disk('public')->put($path,file_get_contents($gambar));

        $gambar = $request->file('gambar');
        $filename = date('Y-m-d') . $gambar->getClientOriginalName();
        $path = '/home/img-promo/' . $filename; 

        $gambar->move(public_path('home/img-promo'), $filename); 

        $data['nama_promo'] = $request->promo;
        $data['gambar'] = $filename;
        
        Promo::create($data);

        return redirect()->route('admin.promo')->with('success', 'Data Promo Berhasil Ditambahkan');
    }

    public function editpromo(Request $request,$id){
        $data = Promo::find($id);

        return view('admin.editpromo', compact('data'));
    }

    public function updatepromo(Request $request,$id){
        $validator = Validator::make($request->all(),[
            'gambar'        => 'required|mimes:png,jpg,jpeg|max:5120',
            'promo'         => 'required',
        ]);

        if($validator->fails()) return redirect()->back()->withErrors($validator);

        // $gambar = $request->file('gambar');
        // $filename = date('Y-m-d').$gambar->getClientOriginalName();
        // $path = 'img-promo/'.$filename;

        // Storage::disk('public')->put($path,file_get_contents($gambar));

        $gambar = $request->file('gambar');
        $filename = date('Y-m-d') . $gambar->getClientOriginalName();
        $path = '/home/img-promo/' . $filename; 

        $gambar->move(public_path('home/img-promo'), $filename); 

        $data['nama_promo'] = $request->promo;
        $data['gambar'] = $filename;

        Promo::whereId($id)->update($data);

        return redirect()->route('admin.promo')->with('success', 'Data Promo Berhasil Diedit');
    }

    public function deletepromo(Request $request, $id){
        $data = Promo::find($id);

        if($data){
            $data->delete();
        }
        
        return redirect()->route('admin.promo')->with('success', 'Data Promo Berhasil Dihapus');
    }

    // ADMIN MENU ----------------------------------------------------------------
    public function menuu()
    {
        $data = Menu::get();
        return view('admin.menu', compact('data'));  
    }

    public function createmenu()
    {

        $varian = Varian::all();
        return view('admin.createmenu', compact('varian'));  
    }

    public function add_menu(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'gambar'        => 'required|mimes:png,jpg,jpeg|max:5120',
            'menu'          => 'required',
            'deskripsi'     => 'required',
            'harga'         => 'required',
            'kategori'      => 'required',
        ]);

        if($validator->fails()) return redirect()->back()->withErrors($validator);

        // $gambar = $request->file('gambar');
        // $filename = date('Y-m-d').$gambar->getClientOriginalName();
        // $path = 'img-menu/'.$filename;

        // Storage::disk('public')->put($path,file_get_contents($gambar));

        $gambar = $request->file('gambar');
        $filename = date('Y-m-d') . $gambar->getClientOriginalName();
        $path = '/home/img-menu/' . $filename; 

        $gambar->move(public_path('home/img-menu'), $filename); 

        $data['nama'] = $request->menu;
        $data['deskripsi'] = $request->deskripsi;
        $data['harga'] = $request->harga;
        $data['kategori'] = $request->kategori;
        $data['gambar'] = $filename;
        
        Menu::create($data);

        return redirect()->route('admin.menuu')->with('success', 'Data Menu Berhasil Ditambahkan');
    }

    public function editmenu(Request $request,$id){
        $data = Menu::find($id);
        $varian = Varian::all();

        return view('admin.editmenu', compact('data', 'varian'));
    }

    public function updatemenu(Request $request,$id){
        $validator = Validator::make($request->all(),[
            'gambar'        => 'required|mimes:png,jpg,jpeg|max:5120',
            'menu'          => 'required',
            'deskripsi'     => 'required',
            'harga'         => 'required',
            'kategori'      => 'required',
        ]);

        if($validator->fails()) return redirect()->back()->withErrors($validator);

        // $gambar = $request->file('gambar');
        // $filename = date('Y-m-d').$gambar->getClientOriginalName();
        // $path = 'img-menu/'.$filename;

        // Storage::disk('public')->put($path,file_get_contents($gambar));

        $gambar = $request->file('gambar');
        $filename = date('Y-m-d') . $gambar->getClientOriginalName();
        $path = '/home/img-menu/' . $filename; 

        $gambar->move(public_path('home/img-menu'), $filename); 

        $data['nama'] = $request->menu;
        $data['deskripsi'] = $request->deskripsi;
        $data['harga'] = $request->harga;
        $data['kategori'] = $request->kategori;
        $data['gambar'] = $filename;
        
        Menu::whereId($id)->update($data);

        return redirect()->route('admin.menuu')->with('success', 'Data Menu Berhasil Diedit');
    }

    public function deletemenu(Request $request, $id){
        $data = Menu::find($id);

        if($data){
            $data->delete();
        }
        
        return redirect()->route('admin.menuu')->with('success', 'Data Menu Berhasil Dihapus');
    }
}
