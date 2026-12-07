<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ModuleController extends Controller
{
    public function hrm(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.attendances.index');
        }

        if ($user->isAtasan()) {
            return redirect()->route($user->canVerifyLeaves()
                ? 'verifikasi.leaves.index'
                : 'atasan.approvals.index');
        }

        if ($user->isKaryawan()) {
            return redirect()->route('karyawan.attendance.index');
        }

        return redirect()->route('dashboard');
    }

    public function generalSetting(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin() || $user->canManageUsers()) {
            return redirect()->route('admin.users.index');
        }

        return redirect()->route('dashboard')
            ->with('error', 'Anda tidak memiliki akses ke modul General Setting.');
    }
}
