@php
    $section = 'px-3 pt-4 pb-1 text-[11px] font-bold uppercase tracking-wider text-gray-400';
    $icon = 'w-5 h-5';
@endphp

<div class="space-y-1">
    <x-nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
        </svg>
        <span>{{ __('ui.dashboard') }}</span>
    </x-nav-link>

    {{-- ================= DATA MASTER ================= --}}
    <div class="{{ $section }}">Data Master</div>

    <x-nav-link href="{{ route('admin.users.index') }}" :active="request()->routeIs('admin.users.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
        </svg>
        <span>{{ __('ui.users') }}</span>
    </x-nav-link>

    <x-nav-link href="{{ route('admin.departments.index') }}" :active="request()->routeIs('admin.departments.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1"></path>
        </svg>
        <span>{{ __('ui.departments') }}</span>
    </x-nav-link>

    <x-nav-link href="{{ route('admin.units.index') }}" :active="request()->routeIs('admin.units.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h10M4 18h10"></path>
        </svg>
        <span>{{ __('ui.units') }}</span>
    </x-nav-link>

    <x-nav-link href="{{ route('admin.positions.index') }}" :active="request()->routeIs('admin.positions.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
        </svg>
        <span>{{ __('ui.positions') }}</span>
    </x-nav-link>

    <x-nav-link href="{{ route('admin.user-attributes.index') }}" :active="request()->routeIs('admin.user-attributes.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
        </svg>
        <span>{{ __('ui.user_attributes') }}</span>
    </x-nav-link>

    <x-nav-link href="{{ route('admin.branches.index') }}" :active="request()->routeIs('admin.branches.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11M20 10v11M8 14v3M12 14v3M16 14v3"></path>
        </svg>
        <span>{{ __('ui.branches') }}</span>
    </x-nav-link>

    <x-nav-link href="{{ route('admin.leave-types.index') }}" :active="request()->routeIs('admin.leave-types.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
        <span>{{ __('ui.leave_type_master') }}</span>
    </x-nav-link>

    <x-nav-link href="{{ route('admin.holidays.index') }}" :active="request()->routeIs('admin.holidays.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 15l2 2 4-4"></path>
        </svg>
        <span>{{ __('ui.holiday_calendar') }}</span>
    </x-nav-link>

    <x-nav-link href="{{ route('admin.attendance-reasons.index') }}" :active="request()->routeIs('admin.attendance-reasons.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <span>{{ __('ui.attendance_reasons') }}</span>
    </x-nav-link>

    {{-- ================= ADMINISTRASI ================= --}}
    <div class="{{ $section }}">Administrasi</div>

    <x-nav-link href="{{ route('admin.attendances.index') }}" :active="request()->routeIs('admin.attendances.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
        </svg>
        <span>{{ __('ui.attendances') }}</span>
    </x-nav-link>

    <x-nav-link href="{{ route('admin.team-attendance.index') }}" :active="request()->routeIs('admin.team-attendance.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        <span>{{ __('ui.team_attendance') }}</span>
    </x-nav-link>

    <x-nav-link href="{{ route('admin.attendance-verifications.index') }}" :active="request()->routeIs('admin.attendance-verifications.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
        </svg>
        <span>{{ __('ui.attendance_verification') }}</span>
    </x-nav-link>

    <x-nav-link href="{{ route('admin.leaves.index') }}" :active="request()->routeIs('admin.leaves.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
        <span>{{ __('ui.leave_approval') }}</span>
    </x-nav-link>

    <x-nav-link href="{{ route('verifikasi.leaves.index') }}" :active="request()->routeIs('verifikasi.leaves.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span>{{ __('ui.verify_leave') }}</span>
    </x-nav-link>

    <x-nav-link href="{{ route('admin.reports.index') }}" :active="request()->routeIs('admin.reports.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <span>{{ __('ui.reports') }}</span>
    </x-nav-link>

    <x-nav-link href="{{ route('admin.audit-logs.index') }}" :active="request()->routeIs('admin.audit-logs.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span>{{ __('ui.audit_logs') }}</span>
    </x-nav-link>

    {{-- ================= INTERNAL APP ================= --}}
    <div class="{{ $section }}">Internal App</div>

    <x-nav-link href="{{ route('internal.activities.index') }}" :active="request()->routeIs('internal.activities.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
        </svg>
        <span>Aktivitas Karyawan</span>
    </x-nav-link>

    <x-nav-link href="{{ route('internal.activity-report.index') }}" :active="request()->routeIs('internal.activity-report.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <span>Laporan Activity</span>
    </x-nav-link>

    <x-nav-link href="{{ route('internal.projects.index') }}" :active="request()->routeIs('internal.projects.index', 'internal.projects.show', 'internal.projects.create', 'internal.projects.edit')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
        </svg>
        <span>Project</span>
    </x-nav-link>

    <x-nav-link href="{{ route('internal.projects.notes.index') }}" :active="request()->routeIs('internal.projects.notes.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        <span>Catatan</span>
    </x-nav-link>

    <x-nav-link href="{{ route('internal.projects.board') }}" :active="request()->routeIs('internal.projects.board')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h4v12H4V6zm6 0h4v8h-4V6zm6 0h4v10h-4V6z"></path>
        </svg>
        <span>Kanban</span>
    </x-nav-link>

    <x-nav-link href="{{ route('internal.projects.gantt') }}" :active="request()->routeIs('internal.projects.gantt')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3v18h18M7 15l4-4 4 3 4-6"></path>
        </svg>
        <span>Gantt</span>
    </x-nav-link>

    <x-nav-link href="{{ route('internal.projects.guide') }}" :active="request()->routeIs('internal.projects.guide')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span>Panduan Project</span>
    </x-nav-link>

    <x-nav-link href="{{ route('internal.video-tutorials.index') }}" :active="request()->routeIs('internal.video-tutorials.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <span>Video Tutorial</span>
    </x-nav-link>

    <x-nav-link href="{{ route('internal.dokumentasi.index') }}" :active="request()->routeIs('internal.dokumentasi.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"></path>
        </svg>
        <span>Dokumentasi</span>
    </x-nav-link>

    <x-nav-link href="{{ route('internal.pengumuman.index') }}" :active="request()->routeIs('internal.pengumuman.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
        </svg>
        <span>Pengumuman</span>
    </x-nav-link>

    <x-nav-link href="{{ route('internal.organization.index') }}" :active="request()->routeIs('internal.organization.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1"></path>
        </svg>
        <span>Struktur Organisasi</span>
    </x-nav-link>

    <x-nav-link href="{{ route('internal.roles.index') }}" :active="request()->routeIs('internal.roles.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
        </svg>
        <span>Role</span>
    </x-nav-link>

    <x-nav-link href="{{ route('internal.access.index') }}" :active="request()->routeIs('internal.access.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586l6.257-6.257A6 6 0 1121 9z"></path>
        </svg>
        <span>Hak Akses</span>
    </x-nav-link>

    <x-nav-link href="{{ route('internal.servers.index') }}" :active="request()->routeIs('internal.servers.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path>
        </svg>
        <span>Server &amp; Domain</span>
    </x-nav-link>

    <x-nav-link href="{{ route('internal.manage-data.index') }}" :active="request()->routeIs('internal.manage-data.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"></path>
        </svg>
        <span>Manage Data</span>
    </x-nav-link>

    <x-nav-link href="{{ route('internal.email-logs.index') }}" :active="request()->routeIs('internal.email-logs.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-18 8V7a2 2 0 012-2h14a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2z"></path>
        </svg>
        <span>Pengiriman Email</span>
    </x-nav-link>

    {{-- ================= PENGATURAN ================= --}}
    <div class="{{ $section }}">Pengaturan</div>

    <x-nav-link href="{{ route('admin.settings.index') }}" :active="request()->routeIs('admin.settings.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
        <span>Pengaturan</span>
    </x-nav-link>

    <x-nav-link href="{{ route('admin.api-docs.index') }}" :active="request()->routeIs('admin.api-docs.*')">
        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
        </svg>
        <span>Dokumentasi API Mobile</span>
    </x-nav-link>
</div>
