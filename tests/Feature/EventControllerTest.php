<?php

use App\Models\Event;

test('example', function () {

	$event = Event::factory()->create();

	$response = $this->get(route('events.index'));

	$response
		->assertStatus(200)
		->assertViewHas('events')
		->assertSee($event->name);
});
