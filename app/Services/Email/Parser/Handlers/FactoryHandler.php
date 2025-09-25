<?php

namespace App\Services\Email\Parser\Handlers;

use App\Models\User;
use App\Services\Email\Parser\Pattern;

class FactoryHandler
{
    const handlers = [
        'studio' => StudioHandler::class,
        'reservation' => ReservationHandler::class,
        'event' => EventHandler::class,
        'payment' => PaymentHandler::class,
        'user' => User::class,
        'admin' => AdminHandler::class,
        'system' => SystemHandler::class,
    ];

    private $patternType;

    /**
     * FactoryHandler constructor.
     * @param Pattern $patternType
     */
    public function __construct(Pattern $patternType)
    {
        $this->patternType = $patternType;
    }

    /**
     * @param string $pattern
     * @return \Illuminate\Foundation\Application|mixed
     */
    public function getHandler(string $pattern)
    {
        $listOfPatterns = $this->patternType->getPattern($pattern);

        throw_if(
            !array_key_exists(key($listOfPatterns), self::handlers),
            new \Exception('Email handler doesn\'t exist for ' . key($listOfPatterns))
        );

        return app(self::handlers[key($listOfPatterns)]);
    }
}