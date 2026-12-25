<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Line;
use App\Models\Group;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['line', 'group', 'positions'])->latest()->get();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $lines = Line::where('is_active', true)->orderBy('name')->get();
        $groups = Group::where('is_active', true)->orderBy('name')->get();
        $positions = Position::where('is_active', true)->orderBy('line_id')->orderBy('name')->get();

        return view('admin.users.create', compact('lines', 'groups', 'positions'));
    }

    public function store(Request $request)
    {
        if ($request->role === 'admin') {
            $validated = $request->validate([
                'employee_code' => 'required|string|max:50|unique:users,employee_code',
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:6',
                'role' => 'required|in:admin,user',
                'category' => 'nullable|in:kt,pkwt,mg80,prakerin',
                'gender' => 'nullable|in:male,female',
                'is_active' => 'required|boolean',
            ]);
        } else {
            $validated = $request->validate([
                'employee_code' => 'required|string|max:50|unique:users,employee_code',
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|unique:users,email',
                'password' => 'nullable|string|min:6',
                'role' => 'required|in:admin,user',
                'category' => 'required|in:kt,pkwt,mg80,prakerin',
                'gender' => 'required|in:male,female',
                'line_id' => 'required|exists:lines,id',
                'group_id' => 'required|exists:groups,id',
                'position_ids' => 'required|array|min:1',
                'position_ids.*' => 'exists:positions,id',
                'primary_position_id' => 'required|exists:positions,id',
                'is_active' => 'required|boolean',
            ]);

            if (!in_array((int) $validated['primary_position_id'], array_map('intval', $validated['position_ids']))) {
                return back()
                    ->withErrors(['primary_position_id' => 'Primary position harus termasuk dalam positions yang dipilih.'])
                    ->withInput();
            }

            $validPositionsCount = Position::whereIn('id', $validated['position_ids'])
                ->where('line_id', $validated['line_id'])
                ->count();

            if ($validPositionsCount !== count($validated['position_ids'])) {
                return back()
                    ->withErrors(['position_ids' => 'Semua position harus sesuai dengan line yang dipilih.'])
                    ->withInput();
            }
        }

        $user = User::create([
            'employee_code' => $validated['employee_code'],
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'password' => !empty($validated['password']) ? Hash::make($validated['password']) : null,
            'role' => $validated['role'],
            'category' => $validated['category'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'line_id' => $validated['role'] === 'admin' ? null : $validated['line_id'],
            'group_id' => $validated['role'] === 'admin' ? null : $validated['group_id'],
            'is_active' => $validated['is_active'],
        ]);

        if ($validated['role'] !== 'admin') {
            $syncData = [];
            foreach ($validated['position_ids'] as $positionId) {
                $syncData[$positionId] = [
                    'is_primary' => ((int) $positionId === (int) $validated['primary_position_id']),
                    'is_active' => true,
                ];
            }

            $user->positions()->sync($syncData);
        }

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        $user->load(['line', 'group', 'positions']);

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $lines = Line::where('is_active', true)->orderBy('name')->get();
        $groups = Group::where('is_active', true)->orderBy('name')->get();
        $positions = Position::where('is_active', true)->orderBy('line_id')->orderBy('name')->get();

        $user->load('positions');

        return view('admin.users.edit', compact('user', 'lines', 'groups', 'positions'));
    }

    public function update(Request $request, User $user)
    {
        if ($request->role === 'admin') {
            $validated = $request->validate([
                'employee_code' => 'required|string|max:50|unique:users,employee_code,' . $user->id,
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|unique:users,email,' . $user->id,
                'password' => 'nullable|string|min:6',
                'role' => 'required|in:admin,user',
                'category' => 'nullable|in:kt,pkwt,mg80,prakerin',
                'gender' => 'nullable|in:male,female',
                'is_active' => 'required|boolean',
            ]);
        } else {
            $validated = $request->validate([
                'employee_code' => 'required|string|max:50|unique:users,employee_code,' . $user->id,
                'name' => 'required|string|max:255',
                'email' => 'nullable|email|unique:users,email,' . $user->id,
                'password' => 'nullable|string|min:6',
                'role' => 'required|in:admin,user',
                'category' => 'required|in:kt,pkwt,mg80,prakerin',
                'gender' => 'required|in:male,female',
                'line_id' => 'required|exists:lines,id',
                'group_id' => 'required|exists:groups,id',
                'position_ids' => 'required|array|min:1',
                'position_ids.*' => 'exists:positions,id',
                'primary_position_id' => 'required|exists:positions,id',
                'is_active' => 'required|boolean',
            ]);

            // validasi tambahan (sama seperti store)
            if (!in_array((int) $validated['primary_position_id'], array_map('intval', $validated['position_ids']))) {
                return back()
                    ->withErrors(['primary_position_id' => 'Primary position harus termasuk dalam positions yang dipilih.'])
                    ->withInput();
            }

            $validPositionsCount = Position::whereIn('id', $validated['position_ids'])
                ->where('line_id', $validated['line_id'])
                ->count();

            if ($validPositionsCount !== count($validated['position_ids'])) {
                return back()
                    ->withErrors(['position_ids' => 'Semua position harus sesuai dengan line yang dipilih.'])
                    ->withInput();
            }
        }

        // update data
        $user->employee_code = $validated['employee_code'];
        $user->name = $validated['name'];
        $user->email = $validated['email'] ?? null;
        $user->role = $validated['role'];
        $user->category = $validated['category'] ?? null;
        $user->gender = $validated['gender'] ?? null;
        $user->line_id = $validated['role'] === 'admin' ? null : $validated['line_id'];
        $user->group_id = $validated['role'] === 'admin' ? null : $validated['group_id'];
        $user->is_active = $validated['is_active'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        // sync position hanya untuk user
        if ($validated['role'] !== 'admin') {
            $syncData = [];

            foreach ($validated['position_ids'] as $positionId) {
                $syncData[$positionId] = [
                    'is_primary' => ((int) $positionId === (int) $validated['primary_position_id']),
                    'is_active' => true,
                ];
            }

            $user->positions()->sync($syncData);
        } else {
            // ❗ admin tidak punya posisi
            $user->positions()->detach();
        }

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diupdate.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}