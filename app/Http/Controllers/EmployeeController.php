<?php

namespace App\Http\Controllers;

use App\Http\Enums\UserRole;
use App\Models\Employee;
use App\Models\User;
use App\Http\Requests\StoreEmployeeRequest;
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
                ->when(
                    $user->role === UserRole::Admin,
                    fn ($query) => $query->where('users.role', '!=' , UserRole::Admin->value),
                    fn ($query) => $query->where('employees.user_id', $user->id)
                )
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
    public function store(StoreEmployeeRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['Fullname'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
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
        $employee = DB::table('employees')
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->where('employees.id', $employee->id)
            ->select(
                'employees.*',
                'users.name',
                'users.email'
            )
            ->first();
        
        return view('components.edit-employee', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$employee->user_id],
        'employee_code' => ['required', 'string', 'max:50', 'unique:employees,employee_code,'.$employee->id],
        'phone' => ['nullable', 'string', 'max:20'],
        'address' => ['nullable', 'string'],
        'position' => ['nullable', 'string', 'max:100'],
        'joining_date' => ['nullable', 'date'],
        'employment_status' => ['required', 'in:active,inactive,on_leave,terminated,probation'],
    ]);

    $user = User::findOrFail($employee->user_id);
    $user->update([
        'name' => $validated['name'],
        'email' => $validated['email'],
    ]);

    $employee->update([
        'employee_code' => $validated['employee_code'],
        'phone' => $validated['phone'] ?? null,
        'address' => $validated['address'] ?? null,
        'position' => $validated['position'] ?? null,
        'joining_date' => $validated['joining_date'] ?? null,
        'employment_status' => $validated['employment_status'],
    ]);

        return redirect()
            ->route('employees.show', $employee->id)
            ->with('success', 'Employee updated successfully.');
            }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        //
    }
}
