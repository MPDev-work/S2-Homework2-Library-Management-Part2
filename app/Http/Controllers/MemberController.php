<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberRequest;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MemberController extends Controller
{
    /**
     * Display a listing of the members.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $members = Member::query()
            ->when($search !== '', function ($query) use ($search): void {
                $pattern = '%'.mb_strtolower($search).'%';
                $query->where(function ($subQuery) use ($pattern): void {
                    $subQuery->whereRaw('LOWER(first_name) LIKE ?', [$pattern])
                        ->orWhereRaw('LOWER(last_name) LIKE ?', [$pattern])
                        ->orWhereRaw("LOWER(first_name || ' ' || last_name) LIKE ?", [$pattern])
                        ->orWhereRaw("LOWER(COALESCE(member_code, '')) LIKE ?", [$pattern]);
                });
            })
            ->orderBy('member_id')
            ->paginate(10)
            ->withQueryString();

        return view('members.index', [
            'members' => $members,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new member.
     */
    public function create(): View
    {
        return view('members.create');
    }

    /**
     * Store a newly created member in storage.
     */
    public function store(StoreMemberRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['join_date'] = $data['join_date'] ?? now()->toDateString();

        $member = DB::transaction(function () use ($data): Member {
            $member = Member::query()->create($data);

            if (empty($member->member_code)) {
                $member->update([
                    'member_code' => sprintf('MEM-%04d', $member->member_id),
                ]);
            }

            return $member;
        });

        return redirect()
            ->route('members.index')
            ->with('success', "Member \"{$member->full_name}\" created");
    }
}
