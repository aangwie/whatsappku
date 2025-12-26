<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class ClientPackageController extends Controller
{
    /**
     * Display service pricing/packages
     */
    public function index()
    {
        $packages = Package::orderBy('price', 'asc')->get();
        $userPackage = auth()->user()->package;

        return view('client.packages.index', compact('packages', 'userPackage'));
    }
}
