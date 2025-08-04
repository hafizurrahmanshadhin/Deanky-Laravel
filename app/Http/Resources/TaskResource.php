<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array<string, mixed>
     */
    public function toArray($request) {
        return [
            'id'            => $this->id,
            'draft_post_id' => $this->draft_post_id,
            'task_name'     => $this->task_name,
            'task_status'   => $this->task_status,
            'start_date'    => $this->start_date,
            'end_date'      => $this->end_date,
            'priority'      => $this->priority,
        ];
    }
}
