<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'customer')
            ->withCount('orders')
            ->when(request('search'), fn($q) => $q->where('name','like','%'.request('search').'%')->orWhere('email','like','%'.request('search').'%'))
            ->latest()->paginate(20);
        return view('admin.user.index', compact('users'));
    }
}
