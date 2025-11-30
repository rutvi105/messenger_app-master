<?php

namespace App\Livewire;

use App\Events\MessageSendEvent;
use App\Models\Message;
use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Component;

class ChatComponent extends Component
{
    public $user_id;

    public $sender_id;

    public $receiver_id;

    public $message = '';

    public $messages = [];

    public function render()
    {
        return view('livewire.chat-component');
    }

    public function mount($user_id)
    {
        $this->sender_id = auth()->user()->id;
        $this->receiver_id = $user_id;

        $messages = Message::where(function ($query) {
            $query->where('sender_id', $this->sender_id)
                ->where('receiver_id', $this->receiver_id);
        })->orWhere(function ($query) {
            $query->where('sender_id', $this->receiver_id)
                ->where('receiver_id', $this->sender_id);
        })->with('sender:id,name', 'receiver:id,name')->orderBy('created_at', 'asc')->get();

        foreach ($messages as $message) {
            $this->appendChatMessage($message);

        }

        $this->user_id = User::whereId($user_id)->first();
    }

    public function sendMessage()
    {
        $this->validate([
            'message' => 'required|string',
        ]);

        $ChatMessage = new Message;
        $ChatMessage->sender_id = $this->sender_id;
        $ChatMessage->receiver_id = $this->receiver_id;
        $ChatMessage->message = $this->message;
        $ChatMessage->save();
        broadcast(new MessageSendEvent($ChatMessage))->toOthers();

        $this->appendChatMessage($ChatMessage);

        $this->message = '';
    }

    #[On('echo-private:chat-channel.{sender_id},MessageSendEvent')]
    public function listenForMessage($event)
    {
        $ChatMessage = Message::whereId($event['message']['id'])->with('sender:id,name', 'receiver:id,name')->first();
        $this->appendChatMessage($ChatMessage);
    }

    public function appendChatMessage($message)
    {
        $this->messages[] = [
            'id' => $message['id'],
            'message' => $message['message'],
            'sender' => $message['sender']['name'],
            'receiver' => $message['receiver']['name'],
        ];

    }
}
