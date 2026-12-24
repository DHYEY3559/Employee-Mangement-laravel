<?php

namespace App\Http\Controllers;

use App\Http\Enums\UserRole;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        $employees = $user->role === UserRole::Admin
            ? DB::table('employees')
                ->join('users', 'employees.user_id', '=', 'users.id')
                ->select(
                    'employees.*',
                    'users.name',
                    'users.email'
                )
                ->get()
            : DB::table('employees')
                ->join('users', 'employees.user_id', '=', 'users.id')
                ->where('employees.user_id', $user->id)
                ->select(
                    'employees.*',
                    'users.name',
                    'users.email'
                )
                ->get();

        if ($user->role === UserRole::Admin) {
            return view('components.dashboard.admin', compact('employees'));
        }

        return view('components.dashboard.emp', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'Fullname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'position' => ['nullable', 'string', 'max:100'],
            'joining_date' => ['nullable', 'date'],
            'employment_status' => ['required', 'string'],
        ]);

        $user = User::create([
            'name' => $validated['Fullname'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        Employee::create([
            'user_id' => $user->id,
            'employee_code' => 'EMP'.str_pad(Employee::count() + 1, 4, '0', STR_PAD_LEFT),
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'position' => $validated['position'] ?? $validated['role'],
            'joining_date' => $validated['joining_date'] ?? null,
            'employment_status' => $validated['employment_status'],
        ]);

        return redirect()->route('dashboard')->with('success', 'Employee registered successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        $user = Auth::user();

        if ($user->role !== UserRole::Admin && $employee->user_id !== $user->id) {
            abort(403);
        }

        $employee->load('user');

        return view('components.employee-profile', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        //
    }
}
