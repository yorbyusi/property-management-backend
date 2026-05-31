<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return response()->json(ActivityHistory::with('user')->latest()->get());
        }
        return response()->json(ActivityHistory::where('user_id', $user->id)->latest()->get());
    }
}
