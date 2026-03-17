<?php

namespace App\Listeners;

use App\Events\ContractApprovedEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendContractApprovedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ContractApprovedEvent $event): void
    {
        $contract = $event->contract;
        $user = $contract->user;

        // In a real application, we would send an email here using a Mailable
        // Mail::to($user->email)->send(new ContractApprovedMail($contract));

        // For demonstration, we just log it
        \Log::info("Contract #{$contract->id} for user {$user->name} has been approved.");
    }
}
