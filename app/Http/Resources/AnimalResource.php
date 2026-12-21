<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AnimalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if (isset($this->notice) || isset($this->pictures)) {
            return [
                'name' => [
                    'common' => $this->name,
                    'scientific' => $this->scientific_name,
                ],
                'description' => $this->description,
                'measures' => [
                    'size' => $this->size,
                    'weight' => $this->weight,
                ],
                'feed_class' => $this->feed_name,
                'extinction_risk' => [
                    'description' => $this->risk_name,
                    'acronym' => $this->risk_acronym,
                ],
                'notice' => $this->when(isset($this->notice), fn () => $this->notice),
                'pictures' => $this->pictures,
            ];
        }

        return [
            'name' => [
                'common' => $this->name,
                'scientific' => $this->scientific_name,
            ],
            'description' => $this->description,
            'measures' => [
                'size' => $this->size,
                'weight' => $this->weight,
            ],
            'feed_class' => $this->feed_name,
            'extinction_risk' => [
                'description' => $this->risk_name,
                'acronym' => $this->risk_acronym,
            ],
        ];
    }
}
