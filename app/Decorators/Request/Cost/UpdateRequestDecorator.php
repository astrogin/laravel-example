<?php

namespace App\Decorators\Request\Cost;

use App\Http\Requests\Admin\Cost\CostUpdateRequest;
use Illuminate\Support\Arr;

class UpdateRequestDecorator
{

    private $request;

    /**
     * UpdateRequestDecorator constructor.
     * @param CostUpdateRequest $request
     */
    public function __construct(CostUpdateRequest $request)
    {
        $this->request = $request;

        $this->parse();
    }

    /**
     * @return CostUpdateRequest
     */
    public function getRequest(): CostUpdateRequest
    {
        return $this->request;
    }

    protected function parse()
    {
        $regionalCosts = $this->parseData($this->request->regional);
        $finalCosts = $this->parseData($this->request->final);

        $this->request->costs = array_merge($regionalCosts, $finalCosts);

        return $this->request;
    }

    /**
     * @param array $data
     * @return array
     */
    private function parseData(array $data)
    {
        $toParse = array_merge($data['divisions'], Arr::except($data, 'divisions'));

        $costs = [];

        foreach ($toParse as $costType) {
            foreach ($costType as $cost) {
                $costs[] = $cost;
            }
        }

        return $costs;
    }
}