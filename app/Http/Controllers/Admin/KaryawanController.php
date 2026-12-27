<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class KaryawanController extends Controller
{
    public function index(): View
    {
        return view('admin.karyawan.index');
    }
}