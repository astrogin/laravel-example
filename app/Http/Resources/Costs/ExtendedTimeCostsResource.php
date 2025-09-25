<?php

namespace App\Http\Resources\Costs;

use App\Models\CostName;
use Illuminate\Http\Resources\Json\JsonResource;

class ExtendedTimeCostsResource extends JsonResource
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

        return $this->getTime();
    }

    /**
     * @return array
     */
    private function getTime()
    {
        $time = [];

        foreach ($this->resource as $value) {

            if (in_array($value->name->name, CostName::TIME)) {

                $time[$value->name->name]['amount'] = $value->amount;
                $time[$value->name->name]['id'] = $value->id;
            }

        }

        return $time;
    }
}
