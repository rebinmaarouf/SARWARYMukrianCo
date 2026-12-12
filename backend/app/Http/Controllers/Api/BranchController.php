<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->hasRole('Super Admin') || $user->email === 'rebin.maaruf@gmail.com') {
            return response()->json(Branch::all());
        }
        return response()->json($user->branches);
    }

    public function switch(Request $request)
    {
        $request->validate([
            'branch_id' => 'nullable|exists:branches,id'
        ]);

        $user = $request->user();
        $isSuperAdmin = $user->hasRole('Super Admin') || $user->email === 'rebin.maaruf@gmail.com';

        // Security: Strictly enforce branch authorization for non-Super-Admins
        if (!$isSuperAdmin) {
            $allowedBranchIds = $user->branches()->pluck('branches.id')->map(fn ($id) => (int) $id)->toArray();

            if ($request->branch_id === null) {
                if (count($allowedBranchIds) <= 1) {
                    return response()->json(['error' => 'دەسەڵاتی بینینی هەموو لقەکانت نییە'], 403);
                }
            } elseif (!in_array((int) $request->branch_id, $allowedBranchIds, true)) {
                return response()->json(['error' => 'دەسەڵاتی چوونە ناو ئەم لقەت نییە'], 403);
            }
        }

        $user->branch_id = $request->branch_id;
        $user->save();

        return response()->json([
            'message' => 'Branch switched successfully',
            'branch' => Branch::find($request->branch_id)
        ]);
    }
}
