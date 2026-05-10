<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserService;
use Illuminate\Http\Request;

class DiscardedController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = UserService::with('user', 'service')
            ->where('service_status', 'descartado');

        if (!empty($search)) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('document_number', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(16);

        return view('admin.discarded.index', compact('users', 'search'));
    }
}