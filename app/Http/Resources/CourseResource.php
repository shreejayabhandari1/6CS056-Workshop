<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'user_id'        => $this->user_id,
            'description'    => $this->description,
            'duration'       => $this->duration,
            'difficulty'     => $this->difficulty,
            'is_active'      => $this->is_active,
            'fee'            => $this->fee,
        ];
    }
}