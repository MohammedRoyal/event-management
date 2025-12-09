<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class EventHistoryController extends Controller
{
    public function index()
    {
        $history=Activity::where('log_name','event')->get();
    
        return view('admin.history.index', compact('history'));
    }
}
