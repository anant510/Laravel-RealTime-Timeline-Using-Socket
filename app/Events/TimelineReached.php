<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TimelineReached implements ShouldBroadcast
{
use Dispatchable, InteractsWithSockets, SerializesModels;


public $message;
public $eventId;
public $userId;


public function __construct($message, $eventId, $userId)
{
$this->message = $message;
$this->eventId = $eventId;
$this->userId = $userId;
}


public function broadcastOn()
{
return new PrivateChannel('timeline.' . $this->userId);
}


public function broadcastWith()
{
return [
'message' => $this->message,
'eventId' => $this->eventId,
];
}
}
