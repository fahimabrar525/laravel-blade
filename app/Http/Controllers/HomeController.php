<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller {
    function index(Request $request) {
        // $title = "JD Profile";
        $title = "";
        $contactButton = false;
        $stack = "fullstack";
        return view('home.index', [
            "title" => $title,
            "cb" => $contactButton,
            "stack" => $stack
        ]);
    }
    function about(Request $request) {
        $backendTools = [
            "php", "laravel", "mysql", "debian", "api"
        ];
        $backendTools = [];
        $frontendTools = ["tailwindcss", "javascript", "react", "vue", "svelte"];
        return view('home.about',["ft"=>$frontendTools, "bt"=>$backendTools]);
    }
    function projects(Request $request) {
        return view('home.projects');
    }
    function contact(Request $request) {
        return view('home.contact');
    }
}
