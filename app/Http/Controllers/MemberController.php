<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = Member::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->input('q');

                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'ilike', "%{$search}%")
                        ->orWhere('member_code', 'ilike', "%{$search}%");
                });
            })
            ->orderBy('registration_date', 'desc')
            ->paginate(10)
            ->withQueryString();

        $totalMembers = Member::count();

        return view('members.index', compact(
            'members',
            'totalMembers'
        ));
    }
}
