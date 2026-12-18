<?php

namespace App\Http\Controllers;

use App\Models\Branches;
use App\Models\ApproverLookup;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    //

    public function show_users_page()
    {
        $branches = Branches::where('status', 'Open')->get();
        $positions = Position::where('status', '1')->get();
        $users = User::orderBy('name')->get(['id', 'name', 'email']);
        return view('user_management', compact(['branches', 'positions', 'users']));
    }

    public function display_user_approvers()
    {
        $approvers = ApproverLookup::query()
            ->leftJoin('users as requestors', 'requestors.id', '=', 'approver_lookups.requestor_id')
            ->leftJoin('users as approvers', 'approvers.id', '=', 'approver_lookups.approver_id')
            ->select([
                'approver_lookups.id',
                'approver_lookups.requestor_id',
                'approver_lookups.approver_id',
                'approver_lookups.approver_sequence',
                'approver_lookups.status',
                'requestors.name as requestor_name',
                'approvers.name as approver_name',
            ])
            ->orderBy('requestors.name')
            ->orderByRaw('CAST(approver_lookups.approver_sequence AS UNSIGNED)')
            ->get();

        return DataTables::of($approvers)
            ->addIndexColumn()
            ->editColumn('status', fn ($row) => $row->status == '1' ? 'Active' : 'Inactive')
            ->addColumn('action', function ($row) {
                return '<button type="button" class="btn btn-dark btn-sm edit-user-approver"'
                    . ' data-id="' . e($row->id) . '"'
                    . ' data-requestor="' . e($row->requestor_id) . '"'
                    . ' data-approver="' . e($row->approver_id) . '"'
                    . ' data-sequence="' . e($row->approver_sequence) . '"'
                    . ' data-status="' . e($row->status) . '">'
                    . '<i class="bi bi-pencil-square"></i> Edit</button>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function save_user_approver(Request $request)
    {
        $validated = $request->validate([
            'lookup_id' => 'nullable|integer|exists:approver_lookups,id',
            'requestor_id' => 'required|integer|exists:users,id',
            'approvers' => 'required|array|min:1|max:99',
            'approvers.*.approver_id' => 'required|integer|distinct|exists:users,id',
            'approver_sequence' => 'required_with:lookup_id|nullable|integer|min:1|max:99',
            'status' => 'required|in:0,1',
        ]);

        $approverIds = collect($validated['approvers'])->pluck('approver_id');
        if ($approverIds->contains(fn ($id) => (int) $id === (int) $validated['requestor_id'])) {
            return response()->json([
                'message' => 'A user cannot be their own approver.',
                'errors' => ['approvers' => ['Choose a different user as the approver.']],
            ], 422);
        }

        if (isset($validated['lookup_id']) && ApproverLookup::where('requestor_id', $validated['requestor_id'])
            ->where('approver_sequence', $validated['approver_sequence'])
            ->where('id', '!=', $validated['lookup_id'])
            ->exists()) {
            return response()->json([
                'message' => 'That user already has an approver assigned to this sequence.',
                'errors' => ['approver_sequence' => ['Choose a sequence that is not already assigned for this user.']],
            ], 422);
        }

        DB::transaction(function () use ($validated) {
            if (isset($validated['lookup_id'])) {
                $lookup = ApproverLookup::whereKey($validated['lookup_id'])
                    ->where('requestor_id', $validated['requestor_id'])
                    ->firstOrFail();
                $lookup->approver_id = $validated['approvers'][0]['approver_id'];
                $lookup->approver_sequence = $validated['approver_sequence'];
                $lookup->status = $validated['status'];
                $lookup->save();
                return;
            }

            ApproverLookup::where('requestor_id', $validated['requestor_id'])->delete();
            $now = now();
            $rows = collect($validated['approvers'])->values()->map(fn ($approver, $index) => [
                'requestor_id' => $validated['requestor_id'],
                'approver_id' => $approver['approver_id'],
                'approver_sequence' => $index + 1,
                'status' => $validated['status'],
                'created_at' => $now,
                'updated_at' => $now,
            ])->all();
            ApproverLookup::insert($rows);
        });

        $message = isset($validated['lookup_id'])
            ? 'Approver assignment updated.'
            : 'Approval chain saved with ' . count($validated['approvers']) . ' approver(s).';
        return response()->json(['status' => 'success', 'text' => $message]);
    }

    public function display_users()
    {
        $users = User::with('positionName');
        // dd($users);
        return DataTables::of($users)
            ->addColumn('id', function ($row) {
                return $row->id;
            })
            ->addColumn('name', function ($row) {
                return $row->name;
            })
            ->addColumn('email', function ($row) {
                // return $row->type;
                return $row->email;
            })
            ->addColumn('actual_pass', function ($row) {
                return $row->actual_pass;
            })
            ->addColumn('branch', function ($row) {
                return $row->branch;
            })
            ->addColumn('position', function ($row) {
                return $row->positionName?->position_name;
            })
            ->addColumn('status', function ($row) {
                $status =  $row->status;
                if ($status == '1') {
                    return '
                    <div class="d-flex justify-content-center align-items-center">
                        <span class="custom-badge badge-success">Active</span>
                    </div>
                ';
                } else if ($status == '0') {
                    return '
                    <div class="d-flex justify-content-center align-items-center">
                        <span class="custom-badge badge-danger">Inactive</span>
                    </div>
                ';
                }
            })

            ->addColumn('action', function ($row) {

                try {
                    $password = Crypt::decrypt($row->actual_pass);
                } catch (\Exception $e) {
                    $password = '';
                }

                return '
                    <button
                        type="button"
                        class="btn btn-dark btn_update btn-sm"
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Update user"
                        data-id="' . $row->id . '"
                        data-name="' . e($row->name) . '"
                        data-email="' . e($row->email) . '"
                        data-password="' . e($password) . '"
                        data-branch="' . e($row->branch) . '"
                        data-position="' . e($row->position) . '"
                        data-status="' . e($row->status) . '"
                    >
                        <i class="bi bi-pencil-square"></i>
                    </button>

                    <button
                        type="button"
                        class="btn btn-dark btn_delete btn-sm"
                        data-id="' . $row->id . '"
                        data-toggle="tooltip"
                        data-placement="top"
                        title="Delete user"
                    >
                        <i class="bi bi-trash3-fill"></i>
                    </button>
                ';
            })
            ->rawColumns(['action', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function addUserFormdata(Request $request)
    {
        // dd($request->all());
        $insert = User::create([
            'name' => $request->userName,
            'email' => $request->userEmail,
            'actual_pass' => Crypt::encrypt($request->userPassword),
            'password' => Hash::make($request->userPassword),
            'branch' => $request->userBranch,
            'position' => $request->userPosition,
            'status' => $request->userStatus
        ]);

        // Mail::raw("wassup", function ($mail) use ($request) {
        //     $mail->to($request->userEmail)
        //         ->subject("Account Registration");
        // });

        Mail::send('emails.account-registration', [
            'name' => $request->userName,
            'email' => $request->userEmail,
            'password' => $request->userPassword
        ], function ($mail) use ($request) {

            $mail->to($request->userEmail)
                ->subject('Account Registration');
        });

        if ($insert) {
            return response()->json([
                'status' => 'success',
                'text' => 'Successfully inserted!',
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'text' => 'Error, Please contact IT for solution!',
            ]);
        }
    }

    public function updateUserDetails(Request $request)
    {
        $update = User::where('id', $request->userId)
            ->update([
                'name' => $request->updateUserName,
                'email' => $request->updateUserEmail,
                'actual_pass' => Crypt::encrypt($request->updateUserPassword),
                'password' => Hash::make($request->updateUserPassword),
                'branch' => $request->updateUserBranch,
                'position' => $request->updateUserPosition,
                'status' => $request->updateUserStatus,
            ]);
        if ($update) {
            return response()->json(['status' => 'success', 'text' => 'Successfully update!',]);
        } else {
            return response()->json(['status' => 'error', 'text' => 'Failed to update!',]);
        }
    }
}
