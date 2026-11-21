<?php

namespace App\Modules\Admin\Chatreport\Models;

use DateTime;

readonly class ChatMessage
{
    public function __construct(public string $content, public bool $isSwear, public string $server, public DateTime $date)
    {
    }
}
