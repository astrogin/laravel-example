<?php

namespace App\Http\Resources\Costs;

use App\Models\CostName;
use Illuminate\Http\Resources\Json\JsonResource;

class TitleCostsResource extends JsonResource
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

        return $this->getTitles();
    }

    /**
     * @return array
     */
    private function getTitles()
    {
        $titles = [];

        foreach ($this->resource as $value) {

            if (in_array($value->name->name, CostName::TITLE)) {

                $titles[$value->name->name]['amount'] = $value->amount;
                $titles[$value->name->name]['id'] = $value->id;
            }

        }

        return $titles;
    }
}
