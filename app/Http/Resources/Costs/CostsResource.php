<?php

namespace App\Http\Resources\Costs;

use App\Models\Cost;
use App\Models\Performance\Division;
use Illuminate\Http\Resources\Json\JsonResource;

class CostsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'regional' => [
                'divisions' => new DivisionsCostsResource($this->getRegionalDivisions()),
                'media' => new MediaCostsResource($this->getRegionalCosts()),
                'time' => new ExtendedTimeCostsResource($this->getRegionalCosts()),
                'photo' => new PhotoCostsResource($this->getRegionalCosts()),
                'title' => new TitleCostsResource($this->getRegionalCosts())
            ],
            'final' => [
                'divisions' => new DivisionsCostsResource($this->getFinalDivisions()),
                'media' => new MediaCostsResource($this->getFinalCosts()),
                'time' => new ExtendedTimeCostsResource($this->getFinalCosts()),
                'photo' => new PhotoCostsResource($this->getFinalCosts()),
                'title' => new TitleCostsResource($this->getFinalCosts())
            ]
        ];
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection|static[]
     */
    private function getRegionalDivisions()
    {
        return Division::with(['costs' => function ($query) {
            $query->with('name')->where('costs.type', Cost::REGIONAL_TYPE);
        }])->get();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection|static[]
     */
    private function getFinalDivisions()
    {
        return Division::with(['costs' => function ($query) {
            $query->with('name')->where('costs.type', Cost::FINAL_TYPE);
        }])->get();
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    private function getRegionalCosts()
    {
        $regional = collect();

        foreach ($this->resource as $cost) {

            if ($cost->type === Cost::REGIONAL_TYPE) {

                $regional->push($cost);
            }
        }

        return $regional;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    private function getFinalCosts()
    {
        $final = collect();

        foreach ($this->resource as $cost) {

            if ($cost->type === Cost::FINAL_TYPE) {

                $final->push($cost);
            }
        }

        return $final;
    }
}
