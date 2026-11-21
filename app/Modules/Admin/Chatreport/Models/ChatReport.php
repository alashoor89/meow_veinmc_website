<?php

namespace App\Modules\Admin\Chatreport\Models;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Collection;

readonly class ChatReport
{
    public int $total;
    public int $warning;

    public ChatSubject $subject;
    public DateTime $createdDate;
    /**
     * @var Collection<ChatMessage>
     */
    public Collection $messages;

    public function __construct(public string $id, $json)
    {
        $this->total = $json['total'];
        $this->createdDate = Carbon::createFromTimestampMs($json['createdDate']);
        $this->warning = $json['warning'];
        $this->subject = new ChatSubject($json["player"]["name"], $json["player"]["prefix"]);
        $this->messages = collect($json['messages'])->map(fn($message) => new ChatMessage($message['message'], $message['swear'],$message['server'], Carbon::parse($message['date'])));
    }


}
