<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** @property array<int, string> $permissions */
class PermissionGroup extends Model
{
    public const LABELS = [
        'manage_users' => 'Quản lý người dùng',
        'manage_system' => 'Quản lý hệ thống',
        'manage_catalog' => 'Quản lý danh mục',
        'view_activity' => 'Xem nhật ký thao tác',
    ];

    protected $fillable = ['name', 'permissions'];

    protected function casts(): array
    {
        return ['permissions' => 'array'];
    }
}
