<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserManagementController extends Controller
{
    /**
     * Display list of users with their roles
     */
    public function index()
    {
        // Query users dengan role menggunakan join
        $users = DB::table('users as u')
            ->select(
                'u.id',
                'u.username',
                'u.email',
                'u.name',
                'u.avatar',
                'u.created_at',
                'r.name as role_name',
                'r.id as role_id'
            )
            ->leftJoin('model_has_roles as mhr', function($join) {
                $join->on('u.id', '=', 'mhr.model_id')
                     ->where('mhr.model_type', '=', 'App\\Models\\User');
            })
            ->leftJoin('roles as r', 'mhr.role_id', '=', 'r.id')
            ->whereNull('u.deleted_at')
            ->orderBy('u.id')
            ->get();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Get user data as JSON (for API or AJAX)
     */
    public function getUsersJson()
    {
        $users = DB::table('users as u')
            ->select(
                'u.id',
                'u.username',
                'u.email',
                'u.name',
                'r.name as role_name'
            )
            ->leftJoin('model_has_roles as mhr', function($join) {
                $join->on('u.id', '=', 'mhr.model_id')
                     ->where('mhr.model_type', '=', 'App\\Models\\User');
            })
            ->leftJoin('roles as r', 'mhr.role_id', '=', 'r.id')
            ->whereNull('u.deleted_at')
            ->get();

        return response()->json($users);
    }
}
