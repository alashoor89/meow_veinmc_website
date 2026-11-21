<?php

namespace App\Modules\Admin\Chatreport\Models;

readonly class ChatSubject
{
    public function __construct(public string $name, public string $prefix)
    {

    }
}
