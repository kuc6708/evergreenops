<?php
namespace App\Http\Controllers;

class PublicPageController extends Controller
{
    public function home() { return view('public.home'); }
    public function pricing() { return view('public.pricing'); }
    public function demo() { return view('public.demo'); }
}
