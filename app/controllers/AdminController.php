<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;

final class AdminController extends Controller
{
    public function dashboard()
    {
        Auth::requireRole('admin');
        $this->view('admin/dashboard', array());
    }
}
