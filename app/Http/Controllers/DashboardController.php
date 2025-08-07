<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ticket;
use App\Models\Chat;
use Illuminate\Http\Request;
class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index');
    }
}
