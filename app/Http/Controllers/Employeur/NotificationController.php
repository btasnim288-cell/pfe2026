<?php

namespace App\Http\Controllers\Employeur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function marquerLu(Request $request)
    {
        $employeur = Auth::guard('employeur')->user();
        $employeur->unreadNotifications->markAsRead();
        
        return back();
    }
}
