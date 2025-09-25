<?php

namespace App\Http\Resources\Costs;

use App\Models\CostName;
use Illuminate\Http\Resources\Json\JsonResource;

class PhotoCostsResource extends JsonResource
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

        return $this->getPhoto();
    }

    /**
     * @return array
     */
    private function getPhoto()
    {
        $photo = [];

        foreach ($this->resource as $value) {

            if (in_array($value->name->name, CostName::PHOTO)) {

                $photo[$value->name->name]['amount'] = $value->amount;
                $photo[$value->name->name]['id'] = $value->id;
            }

        }

        return $photo;
    }
}
