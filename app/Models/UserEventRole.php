<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserEventRole extends Model
{
    /** @use HasFactory<\Database\Factories\UserEventRoleFactory> */
    use HasFactory;

		public function permission(): BelongsTo
		{
			return $this->belongsTo(RolePermission::class);
		}

		public function user(): BelongsTo
		{
			return $this->belongsTo(User::class);
		}
}
