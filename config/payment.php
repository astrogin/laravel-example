<?php


return [
    'methods' => [
        'credit_card' => \App\Services\Payment\Handlers\UsaepayHandler::class,
        'e_check' => \App\Services\Payment\Handlers\GreenMoneyHandler::class,
    ],
];