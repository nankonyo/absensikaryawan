<?php

namespace App\Support;

use App\Models\User;

class Module
{
    public const GROUPS = [
        'core' => 'Modul Inti',
        'operations' => 'Operasional & Proyek',
        'commercial' => 'Komersial',
        'people' => 'SDM & Keuangan',
        'insight' => 'Insight',
    ];

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return config('modules', []);
    }

    /**
     * @return array<int, string>
     */
    public static function keys(): array
    {
        return array_keys(self::all());
    }

    /**
     * Modul yang sudah tersedia (bukan roadmap).
     *
     * @return array<int, string>
     */
    public static function availableKeys(): array
    {
        return array_keys(array_filter(self::all(), fn (array $module): bool => (bool) ($module['available'] ?? false)));
    }

    /**
     * Key modul yang sedang aktif berdasarkan segmen pertama URL.
     */
    public static function active(): ?string
    {
        $segment = explode('/', trim(request()->path(), '/'))[0] ?? '';

        if ($segment !== '' && array_key_exists($segment, self::all())) {
            return $segment;
        }

        return null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function module(string $key): ?array
    {
        return self::all()[$key] ?? null;
    }

    public static function url(string $key, string $path = ''): string
    {
        $path = trim($path, '/');

        return url($key.($path !== '' ? '/'.$path : ''));
    }

    /**
     * Modul dikelompokkan untuk drawer.
     *
     * @return array<string, array{label: string, modules: array<string, array<string, mixed>>}>
     */
    public static function grouped(): array
    {
        $groups = [];

        foreach (self::all() as $key => $module) {
            $groupKey = $module['group'] ?? 'core';

            $groups[$groupKey] ??= [
                'label' => self::GROUPS[$groupKey] ?? ucfirst($groupKey),
                'modules' => [],
            ];

            $groups[$groupKey]['modules'][$key] = $module + ['key' => $key];
        }

        return $groups;
    }

    /**
     * Menu modul yang sudah difilter sesuai role/guard pengguna.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function menu(string $key, ?User $user): array
    {
        $items = self::all()[$key]['menu'] ?? [];
        $out = [];
        $pendingSection = null;

        foreach ($items as $item) {
            if (($item['type'] ?? 'link') === 'section') {
                $pendingSection = $item;

                continue;
            }

            if (! self::allowed($item, $user)) {
                continue;
            }

            if ($pendingSection !== null) {
                $out[] = $pendingSection;
                $pendingSection = null;
            }

            $out[] = $item;
        }

        return $out;
    }

    /**
     * @param  array<string, mixed>  $item
     */
    protected static function allowed(array $item, ?User $user): bool
    {
        if (! $user) {
            return false;
        }

        $roles = $item['roles'] ?? null;

        if (is_array($roles) && $roles !== []) {
            $roleName = $user->role?->name;
            $matched = false;

            foreach ($roles as $role) {
                $matched = $matched
                    || ($role === '@admin' && $user->isAdmin())
                    || ($role === '@atasan' && $user->isAtasan())
                    || ($role === '@karyawan' && $user->isKaryawan())
                    || ($role === $roleName);
            }

            if (! $matched) {
                return false;
            }
        }

        return match ($item['guard'] ?? null) {
            'manage_users' => $user->isAdmin() || $user->canManageUsers(),
            'can_manage_users' => (bool) $user->canManageUsers(),
            'can_verify_leaves' => (bool) $user->canVerifyLeaves(),
            'cannot_verify_leaves' => ! $user->canVerifyLeaves(),
            'is_admin' => (bool) $user->isAdmin(),
            'is_atasan' => (bool) $user->isAtasan(),
            'is_karyawan' => (bool) $user->isKaryawan(),
            default => true,
        };
    }
}
