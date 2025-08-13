<?php

declare(strict_types=1);

namespace Rn\OrderComment\Enum;

enum QueueTopic: string
{
    public const string ORDER_COMMENT_TOPIC = 'rn.order.comment';
}
