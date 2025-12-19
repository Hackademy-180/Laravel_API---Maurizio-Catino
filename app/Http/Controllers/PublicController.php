<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home() {
        return view('welcome');
    }
    public function about_us(){
        
        $users = Http::withOptions(["verify" => false])->get('https://jsonplaceholder.typicode.com/users')->json();
            return view('aboutus.about-us', ["users" => $users]);
    }
        
    public function user_detail($id){
            $user = Http::withOptions(["verify" => false])->get('https://jsonplaceholder.typicode.com/users/' . $id)->json();
            
            return view('aboutus.detail', ["user" => $user]);
    }
}
        