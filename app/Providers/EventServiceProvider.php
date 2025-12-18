<?php

namespace App\Providers;

use App\Events\CommentApproved;
use App\Events\CommentCreated;
use App\Events\PostPublished;
use App\Listeners\NotifyAdminAboutNewComment;
use App\Listeners\NotifyUserAboutCommentApproval;
use App\Listeners\SendPostPublishedNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        PostPublished::class => [
            SendPostPublishedNotification::class,
        ],
        CommentCreated::class => [
            NotifyAdminAboutNewComment::class,
        ],
        CommentApproved::class => [
            NotifyUserAboutCommentApproval::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}
