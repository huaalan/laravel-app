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
		Schema::create('event_categories', function (Blueprint $table) {
			$table->id();
			$table->string('name');
		});

		Schema::create('event_subcategories', function (Blueprint $table) {
			$table->id();
			$table->string('name');
		});

		Schema::create('events', function (Blueprint $table) {
			$table->id();
			$table->timestamps();
			$table->softDeletes();
			$table->string('name');
			$table->string('street_address')->nullable();
			$table->string('location_name')->nullable();
			$table->timestamp('start')->nullable();
			$table->timestamp('end')->nullable();
		});

		Schema::create('attends', function (Blueprint $table) {
			$table->id();
			$table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('events');
		Schema::dropIfExists('event_categories');
		Schema::dropIfExists('event_subcategories');
		Schema::dropIfExists('attends');
	}
};
