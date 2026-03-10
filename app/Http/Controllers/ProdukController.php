<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{

   function home(){

    $produk = DB::table('produk')->get();

    $komentar = DB::table('komentar')
    ->join('users','komentar.user_id','=','users.id')
    ->select('komentar.*','users.name')
    ->get();

    return view('home', compact('produk','komentar'));
}


    function index(){

        $produk = DB::table('produk')->get();

        $komentar = DB::table('komentar')
        ->join('users','komentar.user_id','=','users.id')
        ->select('komentar.*','users.name')
        ->get();

        return view('galeri',compact('produk','komentar'));
    }


    function admin(){

        $produk = DB::table('produk')->get();

        $komentar = DB::table('komentar')
        ->join('users','komentar.user_id','=','users.id')
        ->join('produk','komentar.produk_id','=','produk.id')
        ->select('komentar.id','users.name','produk.nama_produk','komentar.komentar')
        ->get();

        return view('admin',compact('produk','komentar'));
    }


    function upload(){
        return view('upload');
    }


    function uploadSimpan(Request $r){

        if($r->hasFile('foto')){

            $foto = $r->file('foto');
            $namaFoto = time().".".$foto->extension();
            $foto->move(public_path('foto'),$namaFoto);

            DB::table('produk')->insert([
                'nama_produk'=>$r->nama_produk,
                'foto'=>$namaFoto
            ]);
        }

        return redirect('/galeri');
    }


    function tambah(){
        return view('tambah_admin');
    }


    function simpan(Request $r){

        if($r->hasFile('foto')){

            $foto = $r->file('foto');
            $namaFoto = time().".".$foto->extension();
            $foto->move(public_path('foto'),$namaFoto);

            DB::table('produk')->insert([
                'nama_produk'=>$r->nama_produk,
                'foto'=>$namaFoto
            ]);
        }

        return redirect('/admin');
    }


    function edit($id){

        $produk = DB::table('produk')->where('id',$id)->first();

        return view('edit',compact('produk'));
    }


    function update(Request $r,$id){

        $data = [
            'nama_produk'=>$r->nama_produk
        ];

        if($r->hasFile('foto')){

            $foto = $r->file('foto');
            $namaFoto = time().".".$foto->extension();
            $foto->move(public_path('foto'),$namaFoto);

            $data['foto'] = $namaFoto;
        }

        DB::table('produk')->where('id',$id)->update($data);

        return redirect('/admin');
    }


    function hapus($id){

        DB::table('produk')->where('id',$id)->delete();

        return redirect('/admin');
    }

}