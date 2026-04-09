<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Servicios;
use App\Models\Promociones;
use App\Models\Galeria;

class FrontController extends Controller{

    public function index(){
        $servicios = Servicios::orderBy('posicion','asc')->get();
        return view('welcome', compact('servicios'));
    }

    public function servicios(){
        $servicios = Servicios::orderBy('posicion','asc')->get();
        return view('front.servicios', compact('servicios'));
    }

    public function nosotros(){
        return view('front.nosotros');
    }

    public function contacto(){
        return view('front.contacto');
    }

    public function galeria(){
        $imagenes = Galeria::orderBy('posicion','asc')->get();
        return view('front.galeria', compact('imagenes'));
    }
}