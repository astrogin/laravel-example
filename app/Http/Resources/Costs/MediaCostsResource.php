<?php

namespace App\Http\Resources\Costs;

use App\Models\CostName;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaCostsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        $this::withoutWrapping();

        return $this->getMedia();
    }

    /**
     * @return array
     */
    private function getMedia()
    {
        $media = [];

        foreach ($this->resource as $value) {

            if (in_array($value->name->name, CostName::MEDIA)) {

                $media[$value->name->name]['amount'] = $value->amount;
                $media[$value->name->name]['id'] = $value->id;
            }

        }

        return $media;
    }
}
