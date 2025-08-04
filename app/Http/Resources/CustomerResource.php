<?php

namespace App\Http\Resources;

use App\Http\Resources\BusinessInformationResource;
use App\Http\Resources\SocialMediaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array {
        return [
            'id'                   => $this->id,
            'user_id'              => $this->user_id,
            'first_name'           => $this->first_name,
            'last_name'            => $this->last_name,
            'email'                => $this->email,
            'phone'                => $this->phone,
            'join_date'            => $this->join_date,
            'business_type'        => $this->business_type,
            'address'              => $this->address,
            'social_media'         => SocialMediaResource::collection($this->whenLoaded('socialMediaInformation')),
            'business_information' => BusinessInformationResource::collection($this->whenLoaded('businessInformation')),
        ];
    }
}
