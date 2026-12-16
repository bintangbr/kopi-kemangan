<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminMemberController extends Controller
{
    public function index()
    {
        $members = Member::latest()->get();

        return view('admin.member.index', compact('members'));
    }

    public function create()
    {
        return view('admin.member.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama'     => 'required|min:3',
            'no_wa'    => 'required|regex:/^08[0-9]{8,12}$/|unique:members,no_wa',
            'password' => 'required|min:6',
        ]);

        Member::create([
            'nama'     => $request->nama,
            'no_wa'    => $request->no_wa,
            'password' => $request->password,
        ]);

        return redirect()->route('admin-members.index')->with(['success' => 'Data Berhasil Dibuat']);
    }

    public function edit(Member $admin_member)
    {
        return view('admin.member.edit', ['member' => $admin_member]);
    }

    public function update(Request $request, Member $admin_member): RedirectResponse
    {
        $request->validate([
            'nama'     => 'required|min:3',
            'no_wa'    => 'required|regex:/^08[0-9]{8,12}$/|unique:members,no_wa,' . $admin_member->id,
            'password' => 'nullable|min:6',
        ]);

        $data = [
            'nama'  => $request->nama,
            'no_wa' => $request->no_wa,
        ];

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        $admin_member->update($data);

        return redirect()->route('admin-members.index')->with(['success' => 'Data Berhasil Diubah']);
    }

    public function destroy(Member $admin_member): RedirectResponse
    {
        $admin_member->delete();

        return redirect()->route('admin-members.index')->with(['success' => 'Data Berhasil Dihapus']);
    }
}
