<?php

namespace App\Http\Controllers;

use App\Models\Branches;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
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
        return view('user_management', compact(['branches', 'positions']));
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
                if ($status == 'Active') {
                    return '
                    <div class="d-flex justify-content-center align-items-center">
                        <span class="custom-badge badge-success">Active</span>
                    </div>
                ';
                } else if ($status == 'Inactive') {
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
