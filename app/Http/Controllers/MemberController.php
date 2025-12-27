<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Notification;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::query();

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('member_code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $members = $query->withCount('activeBorrowings')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.form', ['member' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'required|max:20',
            'address' => 'nullable',
            'status' => 'required|in:active,inactive',
        ]);

        $validated['member_code'] = Member::generateMemberCode();
        $validated['join_date'] = Carbon::today();

        Member::create($validated);

        // Create notification
        Notification::create([
            'title' => 'Anggota Baru Terdaftar',
            'message' => "Anggota baru '{$validated['name']}' telah terdaftar",
            'type' => 'info',
            'data' => ['member_code' => $validated['member_code']]
        ]);

        return redirect()->route('members.index')->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function edit(Member $member)
    {
        return view('members.form', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:members,email,' . $member->id,
            'phone' => 'required|max:20',
            'address' => 'nullable',
            'status' => 'required|in:active,inactive',
        ]);

        $member->update($validated);

        // Create notification
        Notification::create([
            'title' => 'Data Anggota Diperbarui',
            'message' => "Data anggota '{$member->name}' telah diperbarui",
            'type' => 'info',
            'data' => ['member_id' => $member->id]
        ]);

        return redirect()->route('members.index')->with('success', 'Anggota berhasil diperbarui!');
    }

    public function destroy(Member $member)
    {
        // Check if member has active borrowings
        if ($member->activeBorrowings()->count() > 0) {
            return redirect()->route('members.index')->with('error', 'Anggota tidak dapat dihapus karena masih memiliki peminjaman aktif!');
        }

        $member->delete();

        return redirect()->route('members.index')->with('success', 'Anggota berhasil dihapus!');
    }

    public function show(Member $member)
    {
        $member->load(['borrowings' => function($query) {
            $query->with('book')->orderBy('created_at', 'desc');
        }]);

        $activeBorrowings = $member->borrowings->whereIn('status', ['borrowed', 'overdue']);
        $borrowingHistory = $member->borrowings->where('status', 'returned');

        return view('members.show', compact('member', 'activeBorrowings', 'borrowingHistory'));
    }
}
