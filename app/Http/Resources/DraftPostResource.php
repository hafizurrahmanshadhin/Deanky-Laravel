<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DraftPostResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array<string, mixed>
     */
    public function toArray($request) {
        return [
            'id'                  => $this->id,
            'platform'            => $this->platform,
            'scheduling_date'     => $this->scheduling_date,
            'title'               => $this->title,
            'place'               => $this->place,
            'link_to_chain_store' => $this->link_to_chain_store,
            'post_type'           => $this->post_type,
            'bulk_media'          => BulkMediaResource::collection($this->whenLoaded('bulkMedia')),
        ];
    }
}
