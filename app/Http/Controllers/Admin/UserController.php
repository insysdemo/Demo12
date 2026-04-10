<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;



class UserController extends Controller implements HasMiddleware
{

    public static function middleware(): array
    {
        return [
            'auth',

            new Middleware('permission:view_user', only: ['index']),
            new Middleware('permission:create_user', only: ['create', 'store']),
            new Middleware('permission:edit_user', only: ['edit', 'update']),
            new Middleware('permission:delete_user', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $users = User::with('roles')->select(['id', 'name']);
            return datatables()->of($users)
                ->addIndexColumn()
                ->addColumn('role', function ($row) {
                    return $row->roles->pluck('name')->implode(', ') ?: 'No Role';
                })

                ->addColumn('action', function ($row) {

                    $buttons = '';
                    if (auth()->user()->hasPermission('edit_user')) {
                        $buttons .= '
                        <a href="' . route('users.edit', $row->id) . '" class="btn btn-sm btn-primary">
                            Edit
                        </a>
                    ';
                    }

                    if (auth()->id() == $row->id) {
                        $buttons .= ' <span class="badge bg-secondary">You</span>';
                    } else {

                        if (auth()->user()->hasPermission('delete_user')) {
                            $buttons .= '
                            <button class="btn btn-sm btn-danger delete-user" data-id="' . $row->id . '">
                                Delete
                            </button>
                        ';
                        } else {
                            $buttons .= ' <span class="badge bg-warning">No Access</span>';
                        }
                    }

                    return $buttons;
                })

                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.users.index');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        if ($request->roles) {
            $user->roles()->sync($request->roles);
        }

        return redirect()->route('users.index')->with('success', 'User created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $user = User::with('roles')->findOrFail($id);
        $roles = Role::all();

        $userRoles = $user->roles->pluck('id')->toArray();

        return view('admin.users.edit', compact('user', 'roles', 'userRoles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6',
            'roles' => 'nullable|array',
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        if ($request->password) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        if ($request->roles) {
            $user->roles()->sync($request->roles);
        } else {
            $user->roles()->detach();
        }

        return redirect()->route('users.index')->with('success', 'User updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }
}
