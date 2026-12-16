@extends('agent.layout')
@section('title','Dashboard')
<meta name="csrf-token" content="{{ csrf_token() }}"></meta>
@vite(['resources/js/Message/sendMessage.js','resources/js/Message/GetBroadCast.js','resources/js/Message/handleFailures.js','resources/js/Message/Chats.js'])
@section('content')

<?php
function getName($partId,$cons,$send_name){
        foreach ($cons as $con) {
           if ($con['contact_id']==$partId) {
                
                    return $con['name'];
                
           }  else{
            return $send_name;
           }

           
        }
}

function HandleReply($chats,$replyId){
        foreach ($chats as $ct) {
           if ($ct['message_id']==$replyId) {
             return '
              <div class="bg-orange-700/70 border-l-4 cursor-pointer border-orange-300 rounded-lg px-3 py-2 mb-2 replyMess" originalId="'.$replyId.'">
            <div class="text-xs font-semibold text-orange-200 mb-1">
                '.$ct['sender_name'].'
            </div>

            <div class="text-sm text-orange-50/90 break-words">
               '.$ct['body'].'...
            </div>
        </div>
             ';
           }
        }
}


?>


<div class="h-full overflow-hidden bg-slate-100">

    <div class="flex h-screen w-full">

      <php @include('agent.Chats.Aside')?></php>
        <!-- ================= MAIN CHAT WORKSPACE ================= -->
        <main class="flex-1 flex flex-col h-full bg-white">
            
            <!-- Chat Header -->
            <header class="px-6 py-3.5 border-b border-slate-200 flex items-center justify-between bg-white shadow-xs z-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">{{ $activeGroup->subject ?? 'Unnamed group' }}</h2>
                        <p class="text-xs text-slate-500">{{ $activeGroup->size ?? 0 }} participants &bull; Gateway Connected</p>
                    </div>
                </div>

                <!-- Quick Actions / Group Info Drawer toggle -->
                <div class="flex items-center gap-2">
                    <button class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition-all flex items-center gap-1.5">
                        <i class="fa-solid fa-shield-halved text-orange-600"></i>
                        <span>Supervisor Assist</span>
                    </button>
                    <button class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition-all">
                        <i class="fa-solid fa-ellipsis-vertical text-xs"></i>
                    </button>
                </div>
            </header>


<p class=" hidden topErr text-red-500 text-sm font-medium bg-red-50 border border-red-200 rounded-lg px-3 py-2">
    <i class="fa-solid fa-circle-exclamation mr-1"></i>
   <span class="pageError"></span>
</p>


            <!-- Messages Stream Area -->
 

                <div id="MessageHolder"
                    class="flex-1 min-h-0 overflow-y-auto px-3 sm:px-6 py-5 bg-[#f7f5f2] scroll-smooth">

                    <!-- Date Divider -->
                    <div class="flex justify-center mb-6">
                        <span class="px-3 py-1 bg-white border border-slate-200/80 text-slate-400 text-[9px] font-bold rounded-full tracking-widest uppercase shadow-sm">
                            Today
                        </span>
                    </div>

                    @foreach ($ftChats as $chat)

                    
              
@if ($chat['is_from_me'])

    <!-- OUTGOING -->
    <div class="flex justify-end mit{{ $chat['message_id'] }} chatM mb-4"
        id="{{ $chat['message_id'] }}"
        data-chatId="{{ $chat['uuid'] }}"
        name="{{ $chat['sender_name'] }}"
        body="{{ $chat['body'] }}"
        participantId="{{ $chat['participant_contact_id'] }}">

        <div class="w-fit max-w-[90%] sm:max-w-[75%] lg:max-w-[65%] min-w-0">

            <div class="w-fit relative max-w-full min-w-0 bg-white border border-slate-200 text-slate-800 rounded-2xl rounded-br-[5px] px-3.5 py-3 shadow-sm">

                <!-- Sender --> 
                <div class="flex justify-between">
                    <div class="text-[10px] font-bold text-orange-600 mb-2">
                        <?php echo getName($chat['participant_contact_id'], $contacts, $chat['sender_name']) ?>
                    </div>
                    <div>
                        <span class="text-[9px] font-medium text-slate-400">
                            {{ \Carbon\Carbon::parse($chat['message_timestamp'])->format('H:i') }}
                        </span>
                    </div>
                </div>

                <!-- Quoted Reply -->
                @if ($chat['quoted_message_id'] !== NULL)
                    <div class="mb-3 pl-3 pr-2.5 py-2.5 border-l-[3px] border-orange-500 bg-orange-50 rounded-r-lg text-[11px] text-slate-600 leading-relaxed break-words">
                        <?php echo HandleReply($ftChats, $chat['quoted_message_id']) ?>
                    </div>
                @endif

                <!-- IMAGE -->
                @if($chat['message_type'] === "imageMessage")
                    <div class="flex flex-col gap-2 mb-2 w-full">
                        @foreach($chat['media'] as $med)
                            <div class="relative w-full max-w-[320px] overflow-hidden rounded-xl bg-slate-100 border border-slate-200">

                                <img width="280"
                                    height="280"
                                    id="thugIMG{{$chat['message_id']}}"
                                    MessId="{{ $chat['message_id'] }}"
                                    src="{{ strlen($med['url'])===0 ? $med['thumbnailBase64'] : $med['url'] }}"
                                    alt=""
                                    class="ChatImage block w-full max-h-[320px] object-contain rounded-xl">

                                @if (strlen($med['url']) === 0)
                                    <p id="load{{$chat['message_id']}}"
                                        onclick="GetImage('{{$chat['message_id']}}','{{$chat['message_type']}}')"
                                        class="ImageDownload{{$chat['message_id']}} absolute top-2 left-2 w-9 h-9 flex items-center justify-center rounded-full bg-white/90 backdrop-blur-sm border border-slate-200 shadow-md text-orange-600"
                                        title="Loading image">
                                        <i class="fa-solid fa-download text-xs"></i>
                                    </p>
                                @endif

                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- AUDIO -->
                @if ($chat['message_type'] == 'audioMessage')

                    <div class="flex items-center gap-3 w-64 max-w-full rounded-2xl bg-slate-50 border border-slate-200 p-3 text-slate-700 shadow-sm">

                        <button
                            data-audio="{{ $chat['media'][0]['url'] }}"
                            onclick="VoiceNote(this)"
                            class="playVN w-10 h-10 shrink-0 rounded-full bg-orange-600 hover:bg-orange-500 active:scale-95 transition flex items-center justify-center text-white shadow-sm">

                            <i class="fa-solid fa-play text-sm"></i>
                        </button>

                        <div class="flex-1 min-w-0">

                            <div class="flex items-center gap-[3px] h-7 freqHolder overflow-hidden">
                                <span class="w-1 h-3 bg-orange-300 rounded-full"></span>
                                <span class="w-1 h-5 bg-orange-400 rounded-full"></span>
                                <span class="w-1 h-4 bg-slate-300 rounded-full"></span>
                                <span class="w-1 h-6 bg-orange-400 rounded-full"></span>
                                <span class="w-1 h-3 bg-slate-300 rounded-full"></span>
                                <span class="w-1 h-5 bg-orange-300 rounded-full"></span>
                                <span class="w-1 h-4 bg-slate-300 rounded-full"></span>
                                <span class="w-1 h-6 bg-orange-400 rounded-full"></span>
                                <span class="w-1 h-3 bg-slate-300 rounded-full"></span>
                                <span class="w-1 h-5 bg-orange-300 rounded-full"></span>
                                <span class="w-1 h-4 bg-slate-300 rounded-full"></span>
                                <span class="w-1 h-6 bg-orange-400 rounded-full"></span>
                                <span class="w-1 h-3 bg-slate-300 rounded-full"></span>
                                <span class="w-1 h-5 bg-orange-300 rounded-full"></span>
                                <span class="w-1 h-4 bg-slate-300 rounded-full"></span>
                            </div>

                            <div class="flex justify-between items-center text-[10px] text-slate-400 mt-1.5">
                                <span class="timer tabular-nums">0:00</span>
                                <span>{{ $chat['media'][0]['seconds'] }}s</span>
                            </div>

                        </div>

                        <p class="VnSpeaker shrink-0">
                            <i class="fa-solid fa-volume-xmark text-slate-400 text-sm"></i>
                        </p>

                    </div>

                <!-- VIDEO -->
                @elseif ($chat['message_type'] == 'videoMessage')

                    <div id="{{ $chat['message_id'] }}"
                        class="videoMessage realVidDis{{ $chat['message_id'] }} group relative w-[min(75vw,420px)] max-w-full overflow-hidden rounded-xl bg-slate-100 border border-slate-200 shadow-sm cursor-pointer mb-2"
                        data-video="{{ $chat['media'][0]['url'] }}"
                        onclick="PlayVideo(this)">

                        <div class="videoSurface absolute inset-0"></div>

                        <div class="thumbnailOverlay relative aspect-video w-full overflow-hidden bg-slate-100">

                            <img
                                src="{{ $chat['media'][0]['thumbnailBase64'] }}"
                                alt="Video preview"
                                class="absolute inset-0 w-full h-full object-cover">

                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/10"></div>

                            @if(strlen($chat['media'][0]['url']) === 0)
                                <div class="loadingDiv{{ $chat['message_id'] }} absolute inset-0 flex items-center justify-center">
                                    <div class="w-10 h-10 downlVidBtn{{$chat['message_id']}} rounded-full bg-white/90 border border-white flex items-center justify-center shadow-md">
                                        <span><i class="fa-solid fa-download text-orange-600"></i></span>
                                    </div>
                                </div>
                            @endif

                            @if (strlen($chat['media'][0]['url']) > 0)
                                <div class="playDiv{{$chat['message_id']}} flex absolute inset-0 items-center justify-center">
                                    <div class="w-14 h-14 rounded-full bg-white/90 backdrop-blur-sm border border-white flex items-center justify-center shadow-xl group-hover:scale-110 group-hover:bg-orange-600 transition-all duration-200">
                                        <span><i class="fa-solid fa-play text-orange-600 group-hover:text-white text-xl ml-1"></i></span>
                                    </div>
                                </div>
                            @endif

                            <div class="absolute top-3 left-3 flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-md border border-white/70">
                                <i class="fa-solid fa-video text-orange-600 text-[10px]"></i>
                                <span class="text-[9px] font-bold tracking-wide text-slate-700 uppercase">Video</span>
                            </div>

                            <div class="absolute bottom-3 right-3 px-2 py-1 rounded-md bg-black/65 text-white text-[10px] font-semibold tabular-nums">
                                {{$chat['media'][0]['seconds']}}s
                            </div>

                        </div>

                        <div class="flex items-center justify-between gap-3 px-3.5 py-3 bg-white border-t border-slate-200">

                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-orange-50 border border-orange-100 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-film text-orange-600 text-xs"></i>
                                </div>

                                <div class="min-w-0">
                                    <p class="text-[11px] font-semibold text-slate-700 truncate">Video message</p>
                                    <p class="text-[9px] text-slate-400">Tap to play</p>
                                </div>
                            </div>

                            <i class="fa-solid fa-arrow-up-right-from-square text-slate-400 text-xs group-hover:text-orange-600 transition shrink-0"></i>

                        </div>

                    </div>

                <!-- DOCUMENT -->
                @elseif($chat['message_type'] == 'documentMessage')

                    @foreach ($chat['media'] as $med)

                        <div class="fileMessage group w-[min(75vw,420px)] max-w-full mb-2 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                            <div class="flex items-center gap-3 p-3.5">

                                <div class="w-12 h-12 shrink-0 flex items-center justify-center rounded-xl bg-orange-50 border border-orange-100">
                                    <i class="fa-solid fa-file-lines text-orange-600 text-xl"></i>
                                </div>

                                <div class="min-w-0 flex-1">

                                    <p class="text-sm font-semibold text-slate-700 truncate" title="{{ $med['documentName'] }}">
                                        {{ $med['documentName'] }}
                                    </p>

                                    <div class="flex items-center flex-wrap gap-2 mt-1 text-[10px] text-slate-400">
                                        <span>{{ $med['mimetype'] }}</span>
                                        <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                        <span>{{ $med['fileLength'] }} MB</span>
                                        <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                        <span>{{ $med['pageCount'] }} Pages</span>
                                    </div>

                                </div>

                                <div class="holdTHG{{$chat['message_id']}}">

                                    @if (strlen($med['url']) === 0)

                                        <button onclick="DownloadDocument(this,'{{$chat['message_id']}}','{{$chat['message_type']}}')"
                                            class="w-9 h-9 shrink-0 flex items-center justify-center rounded-full bg-orange-50 border border-orange-100 text-orange-600 hover:bg-orange-600 hover:text-white transition downlVidBtn{{$chat['message_id']}}">
                                            <i class="fa-solid fa-download text-sm"></i>
                                        </button>

                                    @else

                                        <button class="w-9 h-9 shrink-0 flex items-center justify-center rounded-full bg-orange-50 border border-orange-100 text-orange-600 hover:bg-orange-600 hover:text-white transition downlVidBtn{{$chat['message_id']}}">
                                            <a href="{{ $med['url'] }}" target="_blank" rel="noopener noreferrer">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                        </button>

                                    @endif

                                </div>

                            </div>

                            <div class="flex items-center justify-between px-3.5 py-2.5 bg-slate-50 border-t border-slate-100">
                                <div class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-paperclip text-slate-400 text-[10px]"></i>
                                    <span class="text-[10px] text-slate-500">File attachment</span>
                                </div>
                            </div>

                        </div>

                    @endforeach

                @endif

                <!-- MESSAGE BODY -->
                <p class="text-[13px] leading-[1.65] text-slate-700 whitespace-pre-wrap break-words [overflow-wrap:anywhere]">
                    {{ $chat['body'] }}
                </p>

            </div>

            <!-- REACTIONS -->
            @if (count($chat['reaction']) !== 0)
                <div class="flex justify-end -mt-2 pr-2 relative z-10">
                    <div class="inline-flex items-center gap-1.5 bg-white border border-slate-200 rounded-full px-2.5 py-1 shadow-sm text-xs react{{ $chat['message_id'] }}">

                        @foreach ($chat['reaction'] as $react)
                            <span class="cursor-pointer hover:scale-125 transition-transform"
                                id="reaction{{ $react['participant_contact_id'] }}">
                                {{ $react['body'] }}
                            </span>
                        @endforeach

                        <span class="text-[9px] font-bold text-slate-500 pl-1.5 border-l border-slate-200">
                            {{ count($chat['reaction']) }}
                        </span>

                    </div>
                </div>
            @endif

        </div>
    </div>

@else

    <!-- INCOMING -->
    <div class="flex items-end gap-2.5 w-full max-w-[95%] sm:max-w-[85%] mb-4 mit{{ $chat['message_id'] }} chatM"
        id="{{ $chat['message_id'] }}"
        data-chatId="{{ $chat['uuid'] }}"
        name="{{ $chat['sender_name'] }}"
        body="{{ $chat['body'] }}"
        participantId="{{ $chat['participant_contact_id'] }}">

        <!-- AVATAR -->
        <div class="w-8 h-8 mb-4 rounded-full bg-orange-50 text-orange-600 border border-orange-100 text-[10px] font-bold shrink-0 flex items-center justify-center uppercase shadow-sm">
            {{ strtoupper(substr($chat['sender_name'] ?? 'U', 0, 2)) }}
        </div>

        <div class="min-w-0 w-full">

            <div class="w-fit max-w-full min-w-0 bg-white border border-slate-200 text-slate-800 rounded-2xl rounded-bl-[5px] px-3.5 py-3 shadow-sm">

                <!-- SENDER -->
                <div class="flex justify-between">
                    <div class="text-[10px] font-bold text-orange-600 mb-2">
                     <?php echo getName($chat['participant_contact_id'], $contacts, $chat['sender_name']) ?>
                    </div>
                    <div>
                        <span class="text-[9px] font-medium text-slate-400">
                            {{ \Carbon\Carbon::parse($chat['message_timestamp'])->format('H:i') }}
                        </span>
                    </div>
                </div>

                <!-- QUOTED REPLY -->
                @if ($chat['quoted_message_id'] !== NULL)
                    <div class="mb-3 pl-3 pr-2.5 py-2.5 border-l-[3px] border-orange-500 bg-orange-50 rounded-r-lg text-[11px] text-slate-600 leading-relaxed break-words">
                        <?php echo HandleReply($ftChats, $chat['quoted_message_id']) ?>
                    </div>
                @endif

                <!-- IMAGE -->
                @if($chat['message_type'] === "imageMessage")
                    <div class="flex flex-col gap-2 mb-2 w-full">
                        @foreach($chat['media'] as $med)
                            <img
                                id="{{ $chat['message_id'] }}"
                                class="ChatImage w-full max-w-[320px] max-h-[380px] min-h-[120px] object-contain rounded-xl border border-slate-100 cursor-pointer"
                                src="{{ $med['url'] }}"
                                alt="">
                        @endforeach
                    </div>
                @endif

                <!-- AUDIO -->
                @if ($chat['message_type'] == 'audioMessage')

                    <div class="flex items-center gap-3 w-64 max-w-full rounded-2xl bg-slate-50 border border-slate-200 p-3 text-slate-700 shadow-sm">

                        <button
                            data-audio="{{ $chat['media'][0]['url'] }}"
                            onclick="VoiceNote(this)"
                            class="playVN w-10 h-10 shrink-0 rounded-full bg-orange-600 hover:bg-orange-500 active:scale-95 transition flex items-center justify-center text-white shadow-sm">

                            <i class="fa-solid fa-play text-sm"></i>
                        </button>

                        <div class="flex-1 min-w-0">

                            <div class="flex items-center gap-[3px] h-7 freqHolder overflow-hidden">
                                <span class="w-1 h-3 bg-orange-300 rounded-full"></span>
                                <span class="w-1 h-5 bg-orange-400 rounded-full"></span>
                                <span class="w-1 h-4 bg-slate-300 rounded-full"></span>
                                <span class="w-1 h-6 bg-orange-400 rounded-full"></span>
                                <span class="w-1 h-3 bg-slate-300 rounded-full"></span>
                                <span class="w-1 h-5 bg-orange-300 rounded-full"></span>
                                <span class="w-1 h-4 bg-slate-300 rounded-full"></span>
                                <span class="w-1 h-6 bg-orange-400 rounded-full"></span>
                                <span class="w-1 h-3 bg-slate-300 rounded-full"></span>
                                <span class="w-1 h-5 bg-orange-300 rounded-full"></span>
                                <span class="w-1 h-4 bg-slate-300 rounded-full"></span>
                                <span class="w-1 h-6 bg-orange-400 rounded-full"></span>
                                <span class="w-1 h-3 bg-slate-300 rounded-full"></span>
                                <span class="w-1 h-5 bg-orange-300 rounded-full"></span>
                                <span class="w-1 h-4 bg-slate-300 rounded-full"></span>
                            </div>

                            <div class="flex justify-between items-center text-[10px] text-slate-400 mt-1.5">
                                <span class="timer tabular-nums">0:00</span>
                                <span>{{ $chat['media'][0]['seconds'] }}s</span>
                            </div>

                        </div>

                        <p class="VnSpeaker shrink-0">
                            <i class="fa-solid fa-volume-xmark text-slate-400 text-sm"></i>
                        </p>

                    </div>

                <!-- VIDEO -->
                @elseif ($chat['message_type'] == 'videoMessage')

                    <div id="{{ $chat['message_id'] }}"
                        class="videoMessage realVidDis{{ $chat['message_id'] }} group relative w-[min(75vw,420px)] max-w-full overflow-hidden rounded-xl bg-slate-100 border border-slate-200 shadow-sm cursor-pointer mb-2"
                        data-video="{{ $chat['media'][0]['url'] }}"
                        onclick="PlayVideo(this)">

                        <div class="videoSurface absolute inset-0"></div>

                        <div class="thumbnailOverlay relative aspect-video w-full overflow-hidden bg-slate-100">

                            <img
                                src="{{ $chat['media'][0]['thumbnailBase64'] }}"
                                alt="Video preview"
                                class="absolute inset-0 w-full h-full object-cover">

                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/10"></div>

                            @if(strlen($chat['media'][0]['url']) === 0)
                                <div class="loadingDiv{{ $chat['message_id'] }} absolute inset-0 flex items-center justify-center">
                                    <div class="w-10 h-10 downlVidBtn{{$chat['message_id']}} rounded-full bg-white/90 border border-white flex items-center justify-center shadow-md">
                                        <span><i class="fa-solid fa-download text-orange-600"></i></span>
                                    </div>
                                </div>
                            @endif

                            @if (strlen($chat['media'][0]['url']) > 0)
                                <div class="playDiv{{$chat['message_id']}} flex absolute inset-0 items-center justify-center">
                                    <div class="w-14 h-14 rounded-full bg-white/90 backdrop-blur-sm border border-white flex items-center justify-center shadow-xl group-hover:scale-110 group-hover:bg-orange-600 transition-all duration-200">
                                       <span> <i class="fa-solid fa-play text-orange-600 group-hover:text-white text-xl ml-1"></i></span>
                                    </div>
                                </div>
                            @endif

                            <div class="absolute top-3 left-3 flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-md border border-white/70">
                                <i class="fa-solid fa-video text-orange-600 text-[10px]"></i>
                                <span class="text-[9px] font-bold tracking-wide text-slate-700 uppercase">Video</span>
                            </div>

                            <div class="absolute bottom-3 right-3 px-2 py-1 rounded-md bg-black/65 text-white text-[10px] font-semibold tabular-nums">
                                {{$chat['media'][0]['seconds']}}s
                            </div>

                        </div>

                        <div class="flex items-center justify-between gap-3 px-3.5 py-3 bg-white border-t border-slate-200">

                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-orange-50 border border-orange-100 flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-film text-orange-600 text-xs"></i>
                                </div>

                                <div class="min-w-0">
                                    <p class="text-[11px] font-semibold text-slate-700 truncate">Video message</p>
                                    <p class="text-[9px] text-slate-400">Tap to play</p>
                                </div>
                            </div>

                            <i class="fa-solid fa-arrow-up-right-from-square text-slate-400 text-xs group-hover:text-orange-600 transition shrink-0"></i>

                        </div>

                    </div>

                <!-- DOCUMENT -->
                @elseif($chat['message_type'] == 'documentMessage')

                    <div class="fileMessage group w-[min(75vw,420px)] max-w-full mb-2 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                        <div class="flex items-center gap-3 p-3.5">

                            <div class="w-12 h-12 shrink-0 flex items-center justify-center rounded-xl bg-orange-50 border border-orange-100">
                                <i class="fa-solid fa-file-lines text-orange-600 text-xl"></i>
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-700 truncate" title="{{ $chat['media'][0]['documentName'] }}">
                                    {{ $chat['media'][0]['documentName'] }}
                                </p>

                                <div class="flex items-center flex-wrap gap-2 mt-1 text-[10px] text-slate-400">
                                    <span>{{ $chat['media'][0]['mimetype'] }}</span>
                                    <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                    <span>{{ $chat['media'][0]['fileLength'] }} MB</span>
                                    <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                    <span>{{ $chat['media'][0]['pageCount'] }} Pages</span>
                                </div>
                            </div>

                            <div class="holdTHG{{$chat['message_id']}}">
                                @if (strlen($chat['media'][0]['url']) === 0)
                                    <button onclick="DownloadDocument(this,'{{$chat['message_id']}}','{{$chat['message_type']}}')"
                                        class="w-9 h-9 shrink-0 flex items-center justify-center rounded-full bg-orange-50 border border-orange-100 text-orange-600 hover:bg-orange-600 hover:text-white transition downlVidBtn{{$chat['message_id']}}">
                                        <i class="fa-solid fa-download text-sm"></i>
                                    </button>
                                @else
                                    <button class="w-9 h-9 shrink-0 flex items-center justify-center rounded-full bg-orange-50 border border-orange-100 text-orange-600 hover:bg-orange-600 hover:text-white transition downlVidBtn{{$chat['message_id']}}">
                                        <a href="{{ $chat['media'][0]['url'] }}" target="_blank" rel="noopener noreferrer">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </button>
                                @endif
                            </div>

                        </div>

                        <div class="flex items-center justify-between px-3.5 py-2.5 bg-slate-50 border-t border-slate-100">
                            <div class="flex items-center gap-1.5">
                                <i class="fa-solid fa-paperclip text-slate-400 text-[10px]"></i>
                                <span class="text-[10px] text-slate-500">File attachment</span>
                            </div>
                        </div>

                    </div>

                @endif

                <!-- MESSAGE -->
                <p class="text-[13px] leading-[1.65] text-slate-700 whitespace-pre-wrap break-words [overflow-wrap:anywhere]">
                    {{ $chat['body'] }}
                </p>


            </div>

            <!-- REACTIONS -->
            @if (count($chat['reaction']) !== 0)
                <div class="flex justify-start -mt-2 pl-2 relative z-10">
                    <div class="inline-flex items-center gap-1.5 bg-white border border-slate-200 rounded-full px-2.5 py-1 shadow-sm text-xs react{{ $chat['message_id'] }}">

                        @foreach ($chat['reaction'] as $react)
                            <span class="cursor-pointer hover:scale-125 transition-transform"
                                id="reaction{{ $react['participant_contact_id'] }}">
                                {{ $react['body'] }}
                            </span>
                        @endforeach

                        <span class="text-[9px] font-bold text-slate-500 pl-1.5 border-l border-slate-200">
                            {{ count($chat['reaction']) }}
                        </span>

                    </div>
                </div>
            @endif

        </div>
    </div>

                @endif


                    @endforeach

                    <div class="h-3"></div>
                </div>






            <div class="p-4 bg-white border-t border-slate-200">
                            <div id="compose-error-message" class="hidden rounded-lg border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-400"></div>

                <form id="message_form" class="space-y-2">
                   
                    
                    <div class="flex items-center gap-2">
                        <!-- Attachment / Canned Response Buttons -->
                        <button type="button" id="attachDocument" class="shrink-0 w-9 h-9 flex items-center justify-center text-slate-400 hover:text-orange-600 hover:bg-slate-50 rounded-xl transition-all" title="Attach Document" aria-label="Attach Document">
                            <i class="fa-solid fa-paperclip text-sm"></i>
                        </button>
                        <input type="file" id="attachDocumentFile" class="hidden" multiple>
                        <button type="button" id="cannedResponses" class="shrink-0 w-9 h-9 flex items-center justify-center text-slate-400 hover:text-orange-600 hover:bg-slate-50 rounded-xl transition-all" title="Canned Responses" aria-label="Canned Responses">
                            <i class="fa-solid fa-bolt text-sm"></i>
                        </button>
                        
                      <!-- Reply Preview (Hidden by default) -->
                      <div class="flex-1 relative">
                        <div id="ReplyPreview" class="hidden mb-2 bg-slate-100 border-l-4 border-orange-500 rounded-lg p-3 relative">

                            <div class="flex items-start justify-between gap-3">

                                <div class="min-w-0 flex-1">
                                    <p class="text-[11px] font-bold text-orange-600 mb-1 reply-name"></p>

                                    <p id="ReplyPreviewText" class="text-xs text-slate-600 truncate reply-body"></p>
                                </div>

                                <p id="CancelReply"
                                    class="w-7 h-7 flex items-center justify-center rounded-full hover:bg-slate-200 text-slate-500 hover:text-red-500 transition">
                                    &times;
                                </p>

                            </div>
                        </div>


                            <!-- WhatsApp Style Image Preview -->
                        <div id="ImagePreview" class="hidden mb-2 p-2 bg-slate-50 border border-slate-200 rounded-xl">

                            <div class="flex items-center gap-3">

                                <!-- Image Thumbnail -->
                                <div class="PrevHolder flex">
                                
                                </div>
                                <!-- Image Icon -->
                                <div class="w-8 h-8 flex items-center justify-end rounded-lg bg-orange-50 text-orange-500">
                                    <i class="fa-solid fa-image text-sm"></i>
                                </div>

                            </div>
                        </div>





<!-- Message Input Field -->
<div class="flex-1 relative">
    <textarea id="input_Mess" name="message_text"rows="1"
        placeholder="Type group message as agent..."
        class="block w-full max-h-32 resize-none overflow-y-auto px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 placeholder-slate-400 leading-5 focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all"></textarea>
</div>

</div>
                            <input type="hidden" id="GID" name="groupId" value="{{ $group_Id }}">
                            <input type="hidden" id="AID" name="user_id" value="{{ auth('agent')->user()['id']}}">
                           <input type="hidden" id="mediaType" value="conversation"/>
                            <!-- Send Button -->
                        <button type="submit" class="shrink-0 px-4 sm:px-5 py-2.5 bg-orange-600 hover:bg-orange-700 text-white font-semibold rounded-xl shadow-lg shadow-orange-600/20 active:scale-[0.99] transition-all flex items-center gap-2 text-xs" aria-label="Send message">
                            <span class="hidden sm:inline">Send</span>
                            <i class="fa-solid fa-paper-plane text-sm"></i>
                            <div id="MessSpin" class="hidden h-3 w-3 animate-spin rounded-full border-2 border-gray-300 border-t-orange-600"></div>
                        </button>
                    </div>

                    <!-- Safety Indicator Footnote -->
                   {{--  <div class="flex items-center justify-between px-1">
                        <p class="text-[10px] text-slate-400">
                            Anti-ban safeguards active &bull; Queue delay enabled (2-6s jitter)
                        </p>
                        <span class="text-[10px] text-slate-400 font-mono">UTF-8 Supported</span>
                    </div> --}}
                </form>
            </div>






<svg id="scrollToBottom" class="fixed bottom-24 right-6 z-50 flex items-center justify-center
       w-12 h-12 rounded-full
       bg-gradient-to-br from-orange-400 via-orange-500 to-amber-600
       text-white shadow-xl shadow-orange-500/40
       ring-1 ring-white/20 backdrop-blur-md
       hover:scale-110 hover:shadow-orange-400/60
       active:scale-95 transition-all duration-300
       animate-bounce" 
     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m-7-7 7 7 7-7"/>
</svg>



<div id="imageModal" class="fixed hidden inset-0 z-50  items-center justify-center bg-orange-950/80 backdrop-blur-sm p-4">

    <div class="relative w-full max-w-4xl overflow-hidden rounded-2xl bg-white border border-orange-200 shadow-2xl shadow-orange-950/30">

        <!-- Header -->
        <div class="flex items-center justify-between px-5 py-4 border-b border-orange-100 bg-orange-50">
            <div>
                <h3 class="text-sm font-bold text-orange-950">Image Preview</h3>
                <p class="text-xs text-orange-600 mt-1">Preview attachment</p>
            </div>

            <button  class="closeImageModal flex items-center justify-center w-9 h-9 rounded-full bg-orange-100 hover:bg-orange-200 text-orange-700 hover:text-orange-950 transition">
                &times;
            </button>
        </div>

        <!-- Image -->
        <div class="flex items-center justify-center bg-orange-50/50 p-4 sm:p-8 min-h-[300px] max-h-[75vh]">
            <img
                src="your-image.jpg"
                alt="Preview"
                class="preview max-w-full max-h-[65vh] object-contain rounded-xl shadow-lg"
            >
        </div>

        <!-- Footer -->
        <div class="flex items-center justify-between px-5 py-3 border-t border-orange-100 bg-white">
            <span class="text-xs font-medium text-orange-700">Image attachment</span>

            <button class="px-4 py-2 rounded-lg bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold shadow-md shadow-orange-600/20 transition">
                Download Image
            </button>
        </div>

    </div>
</div>


        </main>

    </div>

</div>





{{-- <div class="w-16 h-16 rounded-full bg-black/40 backdrop-blur-md border border-white/50 flex items-center justify-center shadow-xl">
                <i class="fa-solid fa-play text-white text-xl ml-1"></i>
            </div>
            
            <i class="fa-solid fa-spinner fa-spin text-orange-400 text-sm"></i>
            --}}

<script type="module">
    //handle Image view
    const chats=@json($ftChats);

    function HandleImageView(){
        const ChatImage=document.querySelectorAll(".ChatImage");

        ChatImage.forEach(img => {
            img.addEventListener('click',()=>{
                const message_id=img.getAttribute("MessId");
                console.log(message_id);
               const [chatDetails]=chats.filter((val)=>val['message_id']==message_id);

               const imageModal=document.querySelector("#imageModal");
               imageModal.classList.remove('hidden');
               const mediaDetails=chatDetails['media'][0]
               imageModal.querySelector(".preview").src=mediaDetails['url']

               
            })
        });

    }

    HandleImageView()

    const closeImageModal=document.querySelector(".closeImageModal")
    closeImageModal.addEventListener('click',()=>{
         const imageModal=document.querySelector("#imageModal");
               imageModal.classList.add('hidden');
    })
   
    


document.getElementById('sidebarGroupSearch')?.addEventListener('input', function () {
    const search = this.value.toLowerCase().trim();

    document.querySelectorAll('.group-sidebar-item').forEach(function (item) {
        item.classList.toggle('hidden', !item.dataset.groupName.includes(search));
    });
});

</script>
 
@endsection