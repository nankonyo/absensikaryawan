<?php

use App\Http\Controllers\ModuleController;
use App\Http\Controllers\Erp\AnalyticsController;
use App\Http\Controllers\Erp\ApprovalController;
use App\Http\Controllers\Erp\AssetController;
use App\Http\Controllers\Erp\ContractController;
use App\Http\Controllers\Erp\CorrespondenceController;
use App\Http\Controllers\Erp\CrmController;
use App\Http\Controllers\Erp\FinanceController;
use App\Http\Controllers\Erp\HelpdeskController;
use App\Http\Controllers\Erp\LogisticsController;
use App\Http\Controllers\Erp\PayrollController;
use App\Http\Controllers\Erp\ProcurementController;
use App\Http\Controllers\Erp\ResourceController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/locale/{locale}', function (string $locale) {
    abort_unless(in_array($locale, \App\Http\Middleware\SetLocale::SUPPORTED, true), 404);

    session(['locale' => $locale]);

    return back();
})->name('locale.switch');

Route::get('updating-schema', [App\Http\Controllers\SynchController::class, 'index'])
    ->name('updating-schema.index');

Route::middleware(['auth', 'verified'])->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard redirect based on role
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isAtasan()) {
            return redirect()->route('atasan.dashboard');
        } else {
            return redirect()->route('karyawan.dashboard');
        }
    })->name('dashboard');
});

// User management: admin/direksi and Sekretariat level 1-3.
Route::middleware(['auth', 'manage-users'])->name('admin.')->group(function () {
    Route::prefix('general-setting')->group(function () {
        Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    });
});

// Admin routes (General Setting + HRM admin)
Route::middleware(['auth', 'role:direksi,admin'])->name('admin.')->group(function () {
    Route::get('/admin/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/hrm/admin/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'hrm'])->name('hrm.dashboard');

    // ================= HRM =================
    Route::prefix('hrm/admin')->group(function () {
        // Attendance management
        Route::get('/attendances', [App\Http\Controllers\Admin\AttendanceController::class, 'index'])->name('attendances.index');
        Route::post('/attendances', [App\Http\Controllers\Admin\AttendanceController::class, 'store'])->name('attendances.store');
        Route::get('/attendances/{attendance}', [App\Http\Controllers\Admin\AttendanceController::class, 'show'])->name('attendances.show');
        Route::put('/attendances/{attendance}', [App\Http\Controllers\Admin\AttendanceController::class, 'update'])->name('attendances.update');
        Route::put('/attendances/{attendance}/reason', [App\Http\Controllers\Admin\AttendanceController::class, 'updateReason'])->name('attendances.update-reason');
        Route::post('/attendances/bulk', [App\Http\Controllers\Admin\AttendanceController::class, 'bulkStore'])->name('attendances.bulk');
        Route::delete('/attendances/bulk', [App\Http\Controllers\Admin\AttendanceController::class, 'bulkDestroy'])->name('attendances.bulk-destroy');
        Route::delete('/attendances/{attendance}', [App\Http\Controllers\Admin\AttendanceController::class, 'destroy'])->name('attendances.destroy');

        // Forgot-attendance reports from employees, reviewed/edited by HRD/admin.
        Route::get('/attendance-corrections', [App\Http\Controllers\Admin\AttendanceCorrectionController::class, 'index'])->name('attendance-corrections.index');
        Route::post('/attendance-corrections/manual', [App\Http\Controllers\Admin\AttendanceCorrectionController::class, 'manualRangeStore'])->name('attendance-corrections.manual');
        Route::post('/attendance-corrections/{correction}/approve', [App\Http\Controllers\Admin\AttendanceCorrectionController::class, 'approve'])->name('attendance-corrections.approve');
        Route::post('/attendance-corrections/{correction}/reject', [App\Http\Controllers\Admin\AttendanceCorrectionController::class, 'reject'])->name('attendance-corrections.reject');

        // Team attendance: admin and direksi see every employee.
        Route::get('/team-attendance', [App\Http\Controllers\Atasan\TeamAttendanceController::class, 'index'])->name('team-attendance.index');
        Route::get('/team-attendance/{user}', [App\Http\Controllers\Atasan\TeamAttendanceController::class, 'show'])->name('team-attendance.show');

        // Outside-zone attendance verification.
        Route::get('/attendance-verifications', [App\Http\Controllers\AttendanceVerificationController::class, 'index'])->name('attendance-verifications.index');
        Route::post('/attendance-verifications/bulk-verify', [App\Http\Controllers\AttendanceVerificationController::class, 'bulkVerify'])->name('attendance-verifications.bulk-verify');
        Route::post('/attendance-verifications/{attendance}/approve', [App\Http\Controllers\AttendanceVerificationController::class, 'approve'])->name('attendance-verifications.approve');
        Route::post('/attendance-verifications/{attendance}/reject', [App\Http\Controllers\AttendanceVerificationController::class, 'reject'])->name('attendance-verifications.reject');

        // Leave management
        Route::get('/leaves', [App\Http\Controllers\Admin\LeaveController::class, 'index'])->name('leaves.index');
        Route::get('/leaves/{leave}/edit', [App\Http\Controllers\Admin\LeaveController::class, 'edit'])->name('leaves.edit');
        Route::put('/leaves/{leave}', [App\Http\Controllers\Admin\LeaveController::class, 'update'])->name('leaves.update');
        Route::get('/leaves/{leave}', [App\Http\Controllers\Admin\LeaveController::class, 'show'])->name('leaves.show');
        Route::post('/leaves/bulk-approve', [App\Http\Controllers\Admin\LeaveController::class, 'bulkApprove'])->name('leaves.bulk-approve');
        Route::post('/leaves/{leave}/approve', [App\Http\Controllers\Admin\LeaveController::class, 'approve'])->name('leaves.approve');
        Route::post('/leaves/{leave}/reject', [App\Http\Controllers\Admin\LeaveController::class, 'reject'])->name('leaves.reject');

        // Reports
        Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/attendance/preview', [App\Http\Controllers\Admin\ReportController::class, 'preview'])->name('reports.attendance.preview');
        Route::get('/reports/attendance/download', [App\Http\Controllers\Admin\ReportController::class, 'download'])->name('reports.attendance.download');
        Route::post('/reports/attendance', [App\Http\Controllers\Admin\ReportController::class, 'attendance'])->name('reports.attendance');
    });

    // ================= GENERAL SETTING =================
    Route::prefix('general-setting')->group(function () {
        // Master data
        Route::resource('departments', App\Http\Controllers\Admin\DepartmentController::class)
            ->except(['create', 'show', 'edit']);
        Route::resource('units', App\Http\Controllers\Admin\UnitController::class)
            ->except(['create', 'show', 'edit']);
        Route::resource('positions', App\Http\Controllers\Admin\PositionController::class)
            ->except(['create', 'show', 'edit']);
        Route::resource('user-attributes', App\Http\Controllers\Admin\UserAttributeController::class)
            ->except(['show']);
        Route::resource('branches', App\Http\Controllers\Admin\BranchController::class)
            ->except(['show']);
        Route::resource('leave-types', App\Http\Controllers\Admin\LeaveTypeController::class)
            ->only(['index', 'store', 'update', 'destroy']);
        Route::resource('holidays', App\Http\Controllers\Admin\HolidayController::class)
            ->only(['index', 'store', 'update', 'destroy']);
        Route::resource('attendance-reasons', App\Http\Controllers\Admin\AttendanceReasonController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        // Office locations
        Route::resource('office-locations', App\Http\Controllers\Admin\OfficeLocationController::class);

        // Settings
        Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings/run-scheduler', [App\Http\Controllers\Admin\SettingController::class, 'runScheduler'])->name('settings.run-scheduler');
        Route::get('/api-docs', [App\Http\Controllers\Admin\ApiDocumentationController::class, 'index'])->name('api-docs.index');
        Route::post('/settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/test-email', [App\Http\Controllers\Admin\SettingController::class, 'testEmail'])->name('settings.test-email');
        Route::get('/settings/users', [App\Http\Controllers\Admin\SettingController::class, 'users'])->name('settings.users');

        // Audit logs
        Route::get('/audit-logs', [App\Http\Controllers\Admin\AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('/audit-logs/{auditLog}', [App\Http\Controllers\Admin\AuditLogController::class, 'show'])->name('audit-logs.show');
    });
});

// Atasan routes (HRM)
Route::middleware(['auth', 'role:general_manager,sekretaris,manager,supervisor'])->name('atasan.')->group(function () {
    Route::get('/atasan/dashboard', [App\Http\Controllers\Atasan\DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('hrm/atasan')->group(function () {
        // Team attendance
        Route::get('/team-attendance', [App\Http\Controllers\Atasan\TeamAttendanceController::class, 'index'])->name('team-attendance.index');
        Route::get('/team-attendance/{user}', [App\Http\Controllers\Atasan\TeamAttendanceController::class, 'show'])->name('team-attendance.show');

        // Outside-zone attendance verification.
        Route::get('/attendance-verifications', [App\Http\Controllers\AttendanceVerificationController::class, 'index'])->name('attendance-verifications.index');
        Route::post('/attendance-verifications/bulk-verify', [App\Http\Controllers\AttendanceVerificationController::class, 'bulkVerify'])->name('attendance-verifications.bulk-verify');
        Route::post('/attendance-verifications/{attendance}/approve', [App\Http\Controllers\AttendanceVerificationController::class, 'approve'])->name('attendance-verifications.approve');
        Route::post('/attendance-verifications/{attendance}/reject', [App\Http\Controllers\AttendanceVerificationController::class, 'reject'])->name('attendance-verifications.reject');

        // Leave approvals
        Route::get('/approvals', [App\Http\Controllers\Atasan\ApprovalController::class, 'index'])->name('approvals.index');
        Route::get('/approvals/{leave}', [App\Http\Controllers\Atasan\ApprovalController::class, 'show'])->name('approvals.show');
        Route::post('/approvals/{leave}/approve', [App\Http\Controllers\Atasan\ApprovalController::class, 'approve'])->name('approvals.approve');
        Route::post('/approvals/{leave}/reject', [App\Http\Controllers\Atasan\ApprovalController::class, 'reject'])->name('approvals.reject');
    });
});

// Leave verification: Sekretariat department, job level 2 or 3 (HRM)
Route::middleware(['auth', 'leave-verifier'])->prefix('hrm/verifikasi')->name('verifikasi.')->group(function () {
    Route::get('/leaves', [App\Http\Controllers\Verifikasi\LeaveController::class, 'index'])->name('leaves.index');
    Route::get('/leaves/{leave}', [App\Http\Controllers\Verifikasi\LeaveController::class, 'show'])->name('leaves.show');
    Route::post('/leaves/bulk-approve', [App\Http\Controllers\Verifikasi\LeaveController::class, 'bulkApprove'])->name('leaves.bulk-approve');
    Route::post('/leaves/{leave}/approve', [App\Http\Controllers\Verifikasi\LeaveController::class, 'approve'])->name('leaves.approve');
    Route::post('/leaves/{leave}/reject', [App\Http\Controllers\Verifikasi\LeaveController::class, 'reject'])->name('leaves.reject');
});

// Attendance & leave: every role that still has a superior. Direksi has none. (HRM)
Route::middleware(['auth', 'role:general_manager,sekretaris,manager,supervisor,staff'])->name('karyawan.')->group(function () {
    Route::get('/karyawan/dashboard', [App\Http\Controllers\Karyawan\DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('hrm/karyawan')->group(function () {
        // Attendance
        Route::get('/attendance', [App\Http\Controllers\Karyawan\AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/attendance/check-in', [App\Http\Controllers\Karyawan\AttendanceController::class, 'checkInForm'])->name('attendance.check-in');
        Route::post('/attendance/check-in', [App\Http\Controllers\Karyawan\AttendanceController::class, 'checkIn'])->name('attendance.check-in.submit');
        Route::get('/attendance/check-out', [App\Http\Controllers\Karyawan\AttendanceController::class, 'checkOutForm'])->name('attendance.check-out');
        Route::post('/attendance/check-out', [App\Http\Controllers\Karyawan\AttendanceController::class, 'checkOut'])->name('attendance.check-out.submit');
        Route::get('/attendance/history', [App\Http\Controllers\Karyawan\AttendanceController::class, 'history'])->name('attendance.history');
        Route::get('/attendance/history/{attendance}', [App\Http\Controllers\Karyawan\AttendanceController::class, 'show'])->name('attendance.show');

        // Forgot-attendance report to HRD/admin.
        Route::get('/attendance/corrections', [App\Http\Controllers\Karyawan\AttendanceCorrectionController::class, 'index'])->name('attendance.corrections.index');
        Route::get('/attendance/corrections/create', [App\Http\Controllers\Karyawan\AttendanceCorrectionController::class, 'create'])->name('attendance.corrections.create');
        Route::post('/attendance/corrections', [App\Http\Controllers\Karyawan\AttendanceCorrectionController::class, 'store'])->name('attendance.corrections.store');
        Route::delete('/attendance/corrections/{correction}', [App\Http\Controllers\Karyawan\AttendanceCorrectionController::class, 'destroy'])->name('attendance.corrections.destroy');

        // Leave
        Route::resource('leaves', App\Http\Controllers\Karyawan\LeaveController::class)
            ->parameters(['leaves' => 'leave']);
    });
});

// Face capture screen embedded in the mobile app (signed, short-lived URL).
Route::get('/mobile/face-capture/{user}', [App\Http\Controllers\MobileFaceCaptureController::class, 'show'])
    ->middleware('signed')
    ->name('mobile.face-capture');

require __DIR__.'/internal-app.php';
require __DIR__.'/auth.php';

// ================= MODULE LANDINGS =================
Route::middleware(['auth'])->group(function () {
    Route::get('/hrm', [ModuleController::class, 'hrm'])->name('modules.hrm');
    Route::get('/general-setting', [ModuleController::class, 'generalSetting'])->name('modules.general-setting');

    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('recent', [\App\Http\Controllers\AppNotificationController::class, 'recent'])->name('recent');
        Route::post('read-all', [\App\Http\Controllers\AppNotificationController::class, 'readAll'])->name('read-all');
        Route::post('{notification}/read', [\App\Http\Controllers\AppNotificationController::class, 'read'])->name('read');
    });
});


// ================= APPLICATION GUIDE =================
Route::middleware(['auth'])->prefix('guide')->name('guide.')->group(function () {
    Route::get('/', [\App\Http\Controllers\ApplicationGuideController::class, 'index'])->name('index');
    Route::get('steps', [\App\Http\Controllers\ApplicationGuideController::class, 'steps'])->name('steps');
    Route::get('mobile', [\App\Http\Controllers\ApplicationGuideController::class, 'mobile'])->name('mobile');
});

// ================= ERP MODULES (real CRUD) =================
$erpControllers = [
    'asset' => AssetController::class,
    'logistics' => LogisticsController::class,
    'correspondence' => CorrespondenceController::class,
    'procurement' => ProcurementController::class,
    'finance' => FinanceController::class,
    'crm' => CrmController::class,
    'contract' => ContractController::class,
    'helpdesk' => HelpdeskController::class,
    'payroll' => PayrollController::class,
    'resource' => ResourceController::class,
    'approval' => ApprovalController::class,
];

foreach ($erpControllers as $moduleKey => $controller) {
    Route::middleware(['auth'])->prefix($moduleKey)->name('erp.'.$moduleKey.'.')->group(function () use ($controller) {
        Route::get('/', [$controller, 'dashboard'])->name('dashboard');
        Route::get('{page}/create', [$controller, 'create'])->name('create');
        Route::get('{page}/export', [$controller, 'export'])->name('export');
        Route::get('{page}/{id}/edit', [$controller, 'edit'])->whereNumber('id')->name('edit');
        Route::put('{page}/{id}', [$controller, 'update'])->whereNumber('id')->name('update');
        Route::delete('{page}/{id}', [$controller, 'destroy'])->whereNumber('id')->name('destroy');
        Route::get('{page}/{id}', [$controller, 'show'])->whereNumber('id')->name('show');
        Route::post('{page}', [$controller, 'store'])->name('store');
        Route::get('{page}', [$controller, 'index'])->name('index');
    });
}

// ================= ASSET MASTER ACTIONS =================
Route::middleware(['auth'])->prefix('asset')->name('erp.asset.')->group(function () {
    Route::post('master/category', [AssetController::class, 'storeCategory'])->name('master.category.store');
    Route::post('master/location', [AssetController::class, 'storeLocation'])->name('master.location.store');
    Route::delete('master/category/{id}', [AssetController::class, 'destroyCategory'])->whereNumber('id')->name('master.category.destroy');
    Route::delete('master/location/{id}', [AssetController::class, 'destroyLocation'])->whereNumber('id')->name('master.location.destroy');
});

// ================= ANALYTICS =================
Route::middleware(['auth'])->prefix('analytics')->name('erp.analytics.')->group(function () {
    Route::get('/', [AnalyticsController::class, 'dashboard'])->name('dashboard');
    Route::get('{page}', [AnalyticsController::class, 'page'])->name('page');
});
