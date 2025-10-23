<?php

namespace Modules\Expenses\App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Modules\Expenses\App\Models\Expense;

class ExpenseCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(public Expense $expense) {}

    public function via($notifiable): array
    {
        return ['mail']; // ممكن تضيف 'database'
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Expense Created')
            ->line('Title: '.$this->expense->title)
            ->line('Amount: '.$this->expense->amount)
            ->line('Date: '.$this->expense->expense_date->toDateString());
    }
}
