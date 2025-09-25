<?php

namespace App\Services;

use GuzzleHttp\Client;

/**
 * Class Algolia
 * @package App\Services
 */
class Algolia
{
    /**
     * @var Client
     */
    private $client;

    /**
     * Algolia constructor.
     */
    public function __construct()
    {
        $this->client = new Client();
    }

    /**
     * @param float $lat
     * @param float $lng
     * @return mixed
     */
    public function search(float $lat, float $lng)
    {
        $reversUrl = 'https://places-dsn.algolia.net/1/places/reverse?';

        $params = "aroundLatLng=$lat,$lng&hitsPerPage=1&language=en";

        $result = json_decode($this->client->get($reversUrl . $params)->getBody()->getContents());

        return $result;
    }

    /**
     * @param $obj
     * @return null|string
     */
    public function formatToString($obj)
    {
        if ($obj && count($obj->hits)) {

            $obj = $obj->hits[0];

            $answer = '';

            if (count($obj->locale_names)) {

                $answer .= $obj->locale_names[0] . ', ';
            }

            if (count($obj->city)) {

                $answer .= $obj->city[0] . ', ';
            }

            if (count($obj->administrative)) {

                $answer .= $obj->administrative[0] . ', ';
            }

            $answer .= $obj->country;

            return $answer;
        }

        return null;
    }
}