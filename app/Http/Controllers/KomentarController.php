<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KomentarController extends Controller
{

    function simpan(Request $r){

        DB::table('komentar')->insert([
            'user_id'=>session('id'),
            'produk_id'=>$r->produk_id,
            'komentar'=>$r->komentar
        ]);

        return back();
    }

    function hapus($id){

        DB::table('komentar')->where('id',$id)->delete();

        return back();
    }

}