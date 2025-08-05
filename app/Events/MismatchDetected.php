<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\FaceLog;

class MismatchDetected implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $faceLog;

    /**
     * Create a new event instance.
     */
    public function __construct(FaceLog $faceLog)
    {
        $this->faceLog = $faceLog;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('admin-face-verification'),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->faceLog->id,
            'peserta_id' => $this->faceLog->peserta_id,
            'peserta_name' => $this->faceLog->peserta->name ?? 'Unknown',
            'match' => $this->faceLog->match,
            'distance' => $this->faceLog->distance,
            'capture_path' => $this->faceLog->capture_path,
            'created_at' => $this->faceLog->created_at->format('Y-m-d H:i:s'),
            'message' => 'Face verification mismatch detected!'
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'mismatch.detected';
    }
}
