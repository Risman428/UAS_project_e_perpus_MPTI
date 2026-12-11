<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->string('q'));

        $members = User::where('role', Role::Student)
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$search}%")->orWhere('username', 'like', "%{$search}%")))
            ->orderBy('username')->paginate(10)->withQueryString();

        return view('admin.members', compact('members', 'search'));
    }

    public function create()
    {
        return view('admin.member-form', ['member' => new User]);
    }

    public function store(Request $request)
    {
        User::create($this->data($request, new User) + ['role' => Role::Student]);

        return redirect()->route('admin.members.index')->with('success', 'Anggota ditambahkan.');
    }

    public function show(User $member)
    {
        $this->studentOnly($member);
        $loans = $member->loans()->with('details.book')->latest('id')->paginate(10);

        return view('admin.member', compact('member', 'loans'));
    }

    public function edit(User $member)
    {
        $this->studentOnly($member);

        return view('admin.member-form', compact('member'));
    }

    public function update(Request $request, User $member)
    {
        $this->studentOnly($member);
        $member->update($this->data($request, $member));

        return redirect()->route('admin.members.index')->with('success', 'Anggota diperbarui.');
    }

    public function toggle(User $member)
    {
        $this->studentOnly($member);
        $member->update(['is_active' => ! $member->is_active]);

        return back()->with('success', $member->is_active ? 'Akun diaktifkan.' : 'Akun dinonaktifkan.');
    }

    private function studentOnly(User $member): void
    {
        abort_unless($member->role === Role::Student, 404);
    }

    private function data(Request $request, User $member): array
    {
        $data = $request->validate([
            'username' => ['required', 'alpha_num', 'max:30', Rule::unique('users')->ignore($member->id)],
            'name' => ['required', 'string', 'max:255'],
            'study_program' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', Rule::unique('users')->ignore($member->id)],
            'password' => [$member->exists ? 'nullable' : 'required', 'string', 'min:8'],
        ]);

        // Saat edit, password kosong berarti tidak diganti.
        if (empty($data['password'])) {
            unset($data['password']);
        }

        return $data;
    }
}
