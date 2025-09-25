<?php

namespace App\Http\Resources\Costs;

use App\Models\Performance\Division;
use Illuminate\Http\Resources\Json\JsonResource;

class DivisionsCostsResource extends JsonResource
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

        return $this->getDivisions();
    }

    /**
     * @return array
     */
    private function getDivisions()
    {
        $divisions = [];

        foreach ($this->resource as $division) {

            $divisions[str_replace('/', '', snake_case($division->name))] = $this->getCosts($division);
        }

        return $divisions;
    }

    /**
     * @param Division $division
     * @return array
     */
    private function getCosts(Division $division)
    {
        $costs = [];

        foreach ($division->costs as $cost) {

            $costs[$cost->name->name]['amount'] = $cost->amount;
            $costs[$cost->name->name]['id'] = $cost->id;
        }

        return $costs;
    }
}
