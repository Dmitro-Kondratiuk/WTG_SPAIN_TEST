<?php
/** @var App\Data\Response\DashboardData  $response */
?>
@extends('layouts.app')
@section('title', 'Дашборд')
@section('content')
    <div class="grid grid-cols-4 gap-6" id="app">
        <div class="bg-white rounded-lg shadow-md p-4 max-h-screen overflow-y-auto">
            <h2 class="text-xl font-bold mb-4">Користувачі</h2>
            <div id="usersList" class="space-y-2">
                @foreach($response->users as $user)
                    <?php /** @var \App\Data\Response\UserResponseData $user */  ?>
                    <div class="p-3 bg-gray-100 rounded-lg cursor-pointer hover:bg-gray-200 transition user-item"
                         data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}">
                        <p class="font-semibold">{{ $user->name }}</p>
                        <p class="text-sm text-gray-600">{{ $user->email }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-span-3 bg-white rounded-lg shadow-md p-4 flex flex-col max-h-screen">
            <div id="chatHeader" class="border-b pb-4 mb-4">
                <h2 id="chatTitle" class="text-xl font-bold">Виберіть користувача</h2>
            </div>

            <div id="messagesContainer" class="flex-1 overflow-y-auto mb-4 space-y-2">
            </div>

            <form id="messageForm" class="flex gap-2">
                <input type="hidden" id="recipientId">
                <input type="text" id="messageInput" placeholder="Напишіть повідомлення..."
                       class="flex-1 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    Відправити
                </button>
            </form>

            <div id="noUserSelected" class="flex items-center justify-center h-full text-gray-500">
                Виберіть користувача для початку чату
            </div>
        </div>

        <meta name="csrf-token" content="{{ csrf_token() }}">
    </div>

    <style>
        #messagesContainer {
            display: none;
            height: 400px;
            overflow-y: auto;
            padding: 1rem;
            background: #f9f9f9;
            flex-direction: column;
        }

        #messageForm {
            display: none;
            padding: 10px;
            border-top: 1px solid #ddd;
        }

        .message-wrapper {
            display: flex;
            width: 100%;
            margin-bottom: 15px;
            clear: both;
        }

        .message-wrapper.sent {
            justify-content: flex-end;
        }

        .message-wrapper.received {
            justify-content: flex-start;
        }

        .message-bubble {
            max-width: 70%;
            padding: 10px 14px;
            position: relative;
            font-family: sans-serif;
            font-size: 0.95rem;
            line-height: 1.4;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        .sent .message-bubble {
            background-color: #0084ff;
            color: white;
            border-radius: 18px 18px 4px 18px;
        }

        .received .message-bubble {
            background-color: #e4e6eb;
            color: #050505;
            border-radius: 18px 18px 18px 4px;
        }

        .message-content {
            word-wrap: break-word;
        }

        .message-time {
            font-size: 0.7rem;
            margin-top: 4px;
            opacity: 0.7;
            text-align: right;
        }

        .sent .message-time {
            color: #e0e0e0;
        }
    </style>@endsection
