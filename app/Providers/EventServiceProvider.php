<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        'App\Events\StudioCreate' => [
            'App\Listeners\Studio\Create\Bill',
            'App\Listeners\Studio\Create\StudioAddress',
            'App\Listeners\Studio\Create\TeacherAddress',
            'App\Listeners\Studio\Create\Voucher',
            'App\Listeners\Studio\Create\Rebate',
            'App\Listeners\Studio\Create\FreeEntry',
            'App\Listeners\Studio\Create\MediaFee',
            'App\Listeners\Studio\Create\Staff',
            'App\Listeners\Studio\Create\Certificate',
        ],
        'App\Events\StudioUpdate' => [
            'App\Listeners\Studio\Update\StudioAddress',
            'App\Listeners\Studio\Update\TeacherAddress',
            'App\Listeners\Studio\Update\Voucher',
            'App\Listeners\Studio\Update\Rebate',
            'App\Listeners\Studio\Update\FreeEntry',
            'App\Listeners\Studio\Update\MediaFee',
            'App\Listeners\Studio\Update\Staff',
            'App\Listeners\Studio\Update\Certificate',
        ],
        'App\Events\UserCreate' => [
            'App\Listeners\User\Create\SetRole',
            'App\Listeners\User\Create\AttachEmail',
            'App\Listeners\User\Create\SendEmail',
        ],
        'App\Events\EventUpdate' => [
            'App\Listeners\Event\Update\Address',
            'App\Listeners\Event\Update\Manager',
        ],
        'App\Events\EventCreate' => [
            'App\Listeners\Event\Create\Address',
        ],
        'App\Events\PaymentCreate' => [
            'App\Listeners\Payment\CreateTransaction',
        ],
        'App\Events\SuccessTransaction' => [
            'App\Listeners\Payment\PaymentSetSuccessStatus',
            'App\Listeners\Payment\HandleSuccessTransactionResponse',
        ],
        'App\Events\FailedTransaction' => [
            'App\Listeners\Payment\PaymentSetFailedStatus',
            'App\Listeners\Payment\HandleErrorTransactionResponse',
        ],
        'App\Events\ReservationPerformances' => [
            'App\Listeners\Payment\ReservePerformances'
        ],
        'App\Events\PerformanceCreate' => [
            'App\Listeners\Performance\User\Create\AddStudents',
            'App\Listeners\Performance\User\Create\AddAccommodations',
            'App\Listeners\Performance\User\Create\AddProps',
            'App\Listeners\Performance\User\Create\AddTitle'
        ],
        'App\Events\PerformanceUpdate' => [
            'App\Listeners\Performance\User\Update\UpdateStudents',
            'App\Listeners\Performance\User\Update\UpdateAccommodations',
            'App\Listeners\Performance\User\Update\UpdateProps',
            'App\Listeners\Performance\User\Update\UpdateTitle'
        ],
        'App\Events\FamilyCreate' => [
            'App\Listeners\Family\Create\AddStudents',
        ],
        'App\Events\FamilyUpdate' => [
            'App\Listeners\Family\Update\AddStudents',
        ],
        'App\Events\CartPayment' => [
            'App\Listeners\Cart\ClearCart',
        ],
        'App\Events\User\StudioCreate' => [
            'App\Listeners\Studio\User\Create\StudioAddress',
            'App\Listeners\Studio\User\Create\TeacherAddress',
            'App\Listeners\Studio\User\Create\Staff',
        ],
        'App\Events\User\StudioUpdate' => [
            'App\Listeners\Studio\User\Update\StudioAddress',
            'App\Listeners\Studio\User\Update\TeacherAddress',
            'App\Listeners\Studio\User\Update\Staff',
        ],
    ];

    /**
     * Register any events for your application.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();
    }
}
