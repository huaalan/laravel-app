<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	/**
	 * Run the migrations.
	 */
	public function up(): void
	{
		Schema::create('roles', function (Blueprint $table) {
			$table->id();
			$table->string('name');
		});

		Schema::create('role_permissions', function (Blueprint $table) {
			$table->id();
			$table->timestamps();
		});

		Schema::create('user_event_roles', function (Blueprint $table) {
			$table->id();
			$table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('roles');
		Schema::dropIfExists('role_permissions');
		Schema::dropIfExists('user_event_roles');
	}
};
