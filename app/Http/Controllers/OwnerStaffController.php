<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStaffRequest;
use App\Http\Requests\UpdateStaffRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OwnerStaffController extends Controller
{
    public function index(): View
    {
        $staffList = User::where('role', 'staff')
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();

        return view('owner.staff.index', [
            'staffList' => $staffList,
        ]);
    }

    public function create(): View
    {
        return view('owner.staff.create');
    }

    public function store(StoreStaffRequest $request): RedirectResponse
    {
        $staff = User::create([
            ...$request->validated(),
            'role' => 'staff',
            'is_active' => true,
        ]);

        return redirect()->route('owner.staff.index')
            ->with('success', "Akaun staff '{$staff->name}' berjaya dicipta.");
    }

    public function edit(User $staff): View
    {
        $this->ensureIsStaff($staff);

        return view('owner.staff.edit', [
            'staff' => $staff,
        ]);
    }

        public function update(UpdateStaffRequest $request, User $staff): RedirectResponse
    {
        $this->ensureIsStaff($staff);

        $data = $request->validated();
        $passwordChanged = ! empty($data['password']);

        // Password kosong = jangan tukar password
        if (! $passwordChanged) {
            unset($data['password']);
        }

        $staff->update($data);

        // Password direset ATAU akaun dinyahaktifkan → log keluar staff dari SEMUA peranti
        if ($passwordChanged || ! $staff->is_active) {
            $staff->logoutFromAllDevices();
        }

        $message = "Akaun staff '{$staff->name}' berjaya dikemas kini.";

        if ($passwordChanged) {
            $message .= ' Staff telah dilog keluar dari semua peranti.';
        }

        return redirect()->route('owner.staff.index')->with('success', $message);
    }

    /**
     * Pastikan page ni hanya untuk akaun STAFF, bukan Owner.
     */
    private function ensureIsStaff(User $user): void
    {
        abort_unless($user->role === 'staff', 404);
    }
}