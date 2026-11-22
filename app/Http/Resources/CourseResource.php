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
            'title'          => $this->title,
            'code'           => $this->code,
            'description'    => $this->description,
            'duration_weeks' => $this->duration_weeks,
            'fee'            => $this->fee,
        ];
    }
}