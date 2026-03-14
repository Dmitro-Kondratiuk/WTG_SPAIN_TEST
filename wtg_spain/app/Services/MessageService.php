<?php

namespace App\Services;

use App\Data\Request\StoreMessageRequestData;
use App\Data\Response\MessagesData;
use App\Events\MessageSent;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Spatie\LaravelData\DataCollection;
use Spatie\LaravelData\PaginatedDataCollection;

class MessageService
{
    public function getMessageFromUserForAuthUser(User $user, User $authUser): DataCollection
    {
        $messages = Message::where(function (Builder $query) use ($authUser, $user) {
            $query->where('sender_id', $authUser->id)
                ->where('recipient_id', $user->id);
        })->orWhere(function (Builder $query) use ($authUser, $user) {
            $query->where('sender_id', $user->id)
                ->where('recipient_id', $authUser->id);
        })->with(['sender', 'recipient'])
            ->orderBy('created_at')
            ->get();
        $this->markAsRead($messages, $user);
        return MessagesData::collect($messages, DataCollection::class);
    }

    public function getAllMessage(User $user): DataCollection
    {
        $messages = $user
            ->unreadMessages()
            ->with('sender')
            ->get();

        return MessagesData::collect($messages, DataCollection::class);
    }

    private function markAsRead(Collection $messages, User $user): void
    {
        Message::whereIn('id', $messages->pluck('id'))
            ->where('sender_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    public function createMessage(StoreMessageRequestData $data): MessagesData
    {
        $message = Message::create($data->toArray());
        broadcast(new MessageSent($message))->toOthers();
        return MessagesData::from($message->load(['sender', 'recipient']));
    }

}
