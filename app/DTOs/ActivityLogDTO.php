<?php

namespace App\DTOs;

use Spatie\Activitylog\Models\Activity;

class ActivityLogDTO extends BaseDTO
{
    public $id;
    public $description;
    public $event;
    public $subject_type;
    public $subject_id;
    public $causer_id;
    public $causer_name;
    public $properties;
    public $created_at;

    protected function fill(array $data): void
    {
        $this->id = $data['id'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->event = $data['event'] ?? null;
        $this->subject_type = $data['subject_type'] ?? null;
        $this->subject_id = $data['subject_id'] ?? null;
        $this->causer_id = $data['causer_id'] ?? null;
        $this->causer_name = $data['causer_name'] ?? null;
        $this->properties = $data['properties'] ?? null;
        $this->created_at = $data['created_at'] ?? null;
    }

    public static function fromModel($model): static
    {
        /** @var Activity $activity */
        $activity = $model;
        $causerName = $activity->causer ? ($activity->causer->name ?? 'N/A') : null;

        return new self([
            'id' => $activity->id,
            'description' => $activity->description,
            'event' => $activity->event,
            'subject_type' => $activity->subject_type,
            'subject_id' => $activity->subject_id,
            'causer_id' => $activity->causer_id,
            'causer_name' => $causerName,
            'properties' => $activity->properties,
            'created_at' => $activity->created_at,
        ]);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'description' => $this->description,
            'event' => $this->event,
            'subject_type' => $this->subject_type,
            'subject_id' => $this->subject_id,
            'causer_id' => $this->causer_id,
            'causer_name' => $this->causer_name,
            'properties' => $this->properties,
            'created_at' => $this->created_at,
        ];
    }

    public function toIndexArray(): array
    {
        return [
            'id' => $this->id,
            'description' => $this->description,
            'event' => $this->event,
            'subject_type' => $this->subject_type,
            'subject_id' => $this->subject_id,
            'causer_name' => $this->causer_name,
            'created_at' => $this->created_at,
        ];
    }
}
