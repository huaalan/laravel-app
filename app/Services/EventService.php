<?php

namespace App\Services;

use App\Models\Event;

class EventService
{
    public function getAllEvents()
    {
			return Event::all();
    }

		public function getEventById(string $id)
		{
			return Event::find($id);
		}

		public function createEvent(array $data)
		{
			$event = Event::create($data);
			return $event;
		}

		public function updateEvent(Event $event, array $data)
		{
			$event->update($data);
		}

		public function deleteEvent(Event $event)
		{
			$event->delete();
		}
}
