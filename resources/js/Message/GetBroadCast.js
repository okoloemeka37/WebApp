let ChatId=[];
function srt(){
    const allChats=document.querySelectorAll('.chatM');

allChats.forEach(ct => {
    let snip={id:ct['id'],name:ct.getAttribute('name'),'body':ct.getAttribute('body')}
    ChatId.push(snip);
});
}

srt()

function updateSidebarPreview(mess) {
    if (!mess?.group_id) return;

    const item = document.querySelector(`.group-sidebar-item[data-group-id="${CSS.escape(mess.group_id)}"]`);
    if (!item) return;

    const preview = item.querySelector('p');
    const time = item.querySelector('.sidebar-time');
    const sender = mess.is_from_me == 1 ? 'You' : (mess.sender_name || 'Unknown');
    const body = mess.body || '[Media/message]';

    if (preview) preview.innerHTML = `<strong>${sender}:</strong> ${body}`;

    if (time) {
        const timestamp = mess.message_timestamp ? new Date(mess.message_timestamp) : new Date();
        const validTimestamp = Number.isNaN(timestamp.getTime()) ? new Date() : timestamp;
        const today = new Date();
        const yesterday = new Date(today);
        yesterday.setDate(today.getDate() - 1);

        if (validTimestamp.toDateString() === today.toDateString()) {
            time.textContent = validTimestamp.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
        } else if (validTimestamp.toDateString() === yesterday.toDateString()) {
            time.textContent = 'Yesterday';
        } else {
            time.textContent = validTimestamp.toLocaleDateString([], { month: 'short', day: 'numeric' });
        }
        time.title = validTimestamp.toLocaleString([], {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: 'numeric',
            minute: '2-digit'
        });
    }

    item.parentElement?.prepend(item);
}

function HandleReply(replyId) {
    if (replyId === null) return '';

    const item = ChatId.find(item => item['id'] == replyId);

    if (!item){return ''};

 
    return `
        <div class="bg-orange-700/70 border-l-4 cursor-pointer border-orange-300 rounded-lg px-3 py-2 mb-2 replyMess" originalId="${replyId}">
            <div class="text-xs font-semibold text-orange-200 mb-1">
                ${item['name']}
            </div>

            <div class="text-sm text-orange-50/90 break-words">
                ${item['body']}
            </div>
        </div>
    `;
}    


       document.addEventListener('DOMContentLoaded', () => {


            window.Echo.channel('hooks')
                .listen('.hook.updated', (event) => {
                  
                    //document.getElementById('messages').textContent =  event.message;
                    
                     
                    if(event.message.length > 0){

                        const messa=JSON.parse(event.message)
                       
                       updateSidebarPreview(messa)
                        
                        const mess=JSON.parse(event.message)

                       
                        const GID=document.querySelector('#GID').value;
                     console.log(GID)
                     console.log(mess['group_id'])
                     console.log(event.message)
                        if (GID==mess['group_id']) {

                                const dtr=mess['message_type']
                               // 
                               switch (dtr) {
                                case 'reactionMessage':
                                    console.log(mess)
                                ReactHandler(mess)
                                    break;
                               
                                    case 'conversation':
                                    converHandler(mess,'yh');
                                    console.log(mess)
                                 break

                                  case 'imageMessage':
                                     imageHandler(mess); 
                                break; 

                                 case 'audioMessage':
                                     audioHandler(mess); 
                                break; 
                                 case 'videoMessage':
                                     videoHandler(mess); 
                                break; 
                                case 'documentMessage':
                                     handleDocument(mess); 
                                break; 
                                
                                default:
                                    break;
                               }
                                

                               
                            
                        }
                        
                    }else{console.log("molp")}


                    replyMe()
                    
                });
        });

        
    
// Function to handle conversation

function converHandler(mess) {
                          const MessageHolder = document.querySelector("#MessageHolder");

    
                                let snip={id:mess['message_id'],name:mess['send_name'],'body':mess['body']}
                                ChatId.push(snip);
                                 const safeMessage = document.createElement("p");
                                    safeMessage.className = "text-xs leading-relaxed";
                                    safeMessage.textContent = mess['body'];
                                    
                                   

                                    const Message_Temp =mess['is_from_me']==1? 
`
<div class="flex justify-end items-end mit${mess['message_id']} chatM mb-3"
    id="${mess['message_id']}"
    name="${mess['sender_name']}"
    body="${mess['body']}"
    participantId="${mess['participant_contact_id']}">

    <div class="max-w-[85%] sm:max-w-[65%] lg:max-w-[55%] min-w-0">

        <div class="inline-block max-w-full bg-[#ea580c] text-white rounded-2xl rounded-tr-[5px] px-3 py-1.5 shadow-sm relative">

            <!-- Original message being replied to -->
            <div class="reply-content"></div>

            <!-- Sender -->
            <div class="text-[10px] font-bold text-orange-100 mb-0.5">
                You (Zyler)
            </div>

            <!-- Message -->
            <div class="message-content text-[13px] leading-[1.45] whitespace-pre-wrap break-words"></div>

            <!-- Timestamp -->
            <div class="flex justify-end mt-1">
                <span class="text-[9px] text-orange-100/80">
                    ${new Date().toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'})}
                </span>
            </div>

        </div>

        <!-- Reactions -->
        <div class="flex justify-end -mt-2 pr-2 relative z-10">
            <div class="inline-flex items-center gap-1 bg-white border border-slate-200 rounded-full px-2.5 py-0.5 shadow-sm text-xs react${mess['message_id']}">
                <span class="text-[10px] font-bold text-slate-500 pl-0.5 react${mess['message_id']}">0</span>
            </div>
        </div>

    </div>
</div>
`
:
`
<div class="flex items-end gap-2 max-w-[90%] sm:max-w-[75%] mb-3 mit${mess['message_id']} chatM"
    id="${mess['message_id']}"
    name="${mess['sender_name']}"
    body="${mess['body']}"
    participantId="${mess['participant_contact_id']}">

    <!-- Avatar -->
    <div class="w-7 h-7 mb-4 rounded-full bg-orange-100 border border-orange-200/70 flex items-center justify-center text-[10px] font-bold text-orange-600 shrink-0">
        ${(mess['sender_name'] ?? 'U').substring(0, 2).toUpperCase()}
    </div>

    <div class="min-w-0">

        <div class="inline-block max-w-full bg-white border border-slate-200/80 rounded-2xl rounded-bl-[5px] px-3 py-1.5 shadow-sm relative">

            <!-- Original message being replied to -->
            <div class="reply-content"></div>

                                                    <!-- Sender -->
                                                    <div class="text-[10px] font-bold text-orange-600 mb-0.5">
                                                        ${mess['sender_name']}
                                                    </div>

                                                    <!-- Message -->
                                                    <div class="message-content text-[13px] leading-[1.45] text-slate-700 whitespace-pre-wrap break-words"></div>

                                                    <!-- Timestamp -->
                                                    <div class="flex justify-end mt-1">
                                                        <span class="text-[9px] text-slate-400">
                                                            ${new Date().toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'})}
                                                        </span>
                                                    </div>

                                                </div>

                                                <!-- Reactions -->
                                                <div class="flex justify-start -mt-2 pl-2 relative z-10">
                                                    <div class="inline-flex items-center gap-1 bg-white border border-slate-200 rounded-full px-2.5 py-0.5 shadow-sm text-xs react${mess['message_id']}">
                                                        <span class="text-[10px] font-bold text-slate-500 pl-0.5 react${mess['message_id']}">0</span>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        `
                                        ;

                                    MessageHolder.insertAdjacentHTML('beforeend', Message_Temp);

                                    MessageHolder.lastElementChild
                                        .querySelector('.message-content')
                                        .replaceWith(safeMessage);
                                        
                                       
                                         const safereply = document.createElement("div");
                                         safereply.className = "text-xs leading-relaxed";
                                            safereply.innerHTML = HandleReply(mess['quoted_message_id']);
                                        MessageHolder.lastElementChild.querySelector('.reply-content').replaceWith(safereply);
                                
                                    MessageHolder.scrollTop = MessageHolder.scrollHeight;
                            
}

function ReactHandler(mess){
                          const MessageHolder = document.querySelector("#MessageHolder");

    const cla=".react"+mess['reactionTo']
    const holder=document.querySelector(cla);

    if (mess['body']===null) {
      
      document.getElementById("reaction" + mess['participant_contact_id'])?.remove();

      //document.querySelector(".react"+mess['reactionTo']).innerHTML= Number(document.querySelector(".react"+mess['reactionTo']).innerHTML)-1
    }else{
       
    const temp=`<span class="cursor-pointer" id="reaction${mess['participant_contact_id']}">${mess['body']}</span>`

    holder.insertAdjacentHTML('beforeend',temp)

    }
}


function imageHandler(mess) {
    console.log(mess);
    const MessageHolder = document.querySelector("#MessageHolder");

    let snip = {
        id: mess['message_id'],
        name: mess['send_name'],
        body: mess['body']
    };

    ChatId.push(snip);

    const safeMessage = document.createElement("p");
    safeMessage.className = "text-[13px] leading-relaxed whitespace-pre-wrap break-words";
    safeMessage.textContent = mess['body'];

    const Message_Temp = mess['is_from_me'] == 1 ?
`
<div class="flex justify-end items-end mit${mess['message_id']} chatM mb-3"
    id="${mess['message_id']}"
    name="${mess['sender_name']}"
    body="${mess['body']}"
    participantId="${mess['participant_contact_id']}">

    <div class="max-w-[85%] sm:max-w-[65%] lg:max-w-[55%] min-w-0">

        <div class="inline-block max-w-full bg-[#ea580c] text-white rounded-2xl rounded-tr-[5px] p-2 shadow-sm relative">

            <div class="reply-content"></div>

            <div class="text-[10px] font-bold text-orange-100 mb-1 px-1">
                You (Zyler)
            </div>

       
            ${(mess['media'].length !== 0) ? `
            <div class="relative w-full max-w-[280px] overflow-hidden rounded-xl group bg-slate-100">

                <img
                    width="280"
                    height="280"
                    id="thugIMG${mess['message_id']}"
                    src="${mess['media']}"
                    alt=""
                    class="block w-full max-h-[320px] object-cover rounded-xl"
                >

              <p id="load${mess['message_id']}"
    class="ImageDownload${mess['message_id']} absolute top-2 left-2 w-8 h-8 flex items-center justify-center rounded-full bg-black/50 backdrop-blur-sm border border-white/20 shadow-md"
    title="Loading image">
       <i class="fa-solid fa-download text-xs"></i>
</p>
            </div>
            ` : ''
            
            }

            <div class="message-content text-[13px] leading-[1.45] whitespace-pre-wrap break-words mt-1 px-1"></div>

            <div class="flex justify-end mt-1 px-1">
                <span class="text-[9px] text-orange-100/80">
                    ${new Date().toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'})}
                </span>
            </div>

        </div>

        <div class="flex justify-end -mt-2 pr-2 relative z-10">
            <div class="inline-flex items-center gap-1 bg-white border border-slate-200 rounded-full px-2.5 py-0.5 shadow-sm text-xs react${mess['message_id']}">
                <span class="text-[10px] font-bold text-slate-500 pl-0.5 react${mess['message_id']}">0</span>
            </div>
        </div>

    </div>
</div>
`
:
`
<div class="flex items-end gap-2 max-w-[90%] sm:max-w-[75%] mb-3 mit${mess['message_id']} chatM"
    id="${mess['message_id']}"
    name="${mess['sender_name']}"
    body="${mess['body']}"
    participantId="${mess['participant_contact_id']}">

    <div class="w-7 h-7 mb-4 rounded-full bg-orange-100 border border-orange-200/70 flex items-center justify-center text-[10px] font-bold text-orange-600 shrink-0">
                ${(mess['sender_name'] ?? 'U').substring(0, 2).toUpperCase()}

    </div>

    <div class="min-w-0 max-w-full">

        <div class="inline-block max-w-full bg-white border border-slate-200/80 rounded-2xl rounded-bl-[5px] p-2 shadow-sm relative">

            <div class="reply-content"></div>

            <div class="text-[10px] font-bold text-orange-600 mb-1 px-1">
                ${mess['sender_name']}
            </div>

            ${(mess['media'].length !== 0) ? `
            <div class="relative w-full max-w-[280px] overflow-hidden rounded-xl group bg-slate-100">

                <img
                    width="280"
                    height="280"
                    id="thugIMG${mess['message_id']}"
                    src="${mess['media']}"
                    alt=""
                    class="block w-full max-h-[320px] object-cover rounded-xl"
                >

              <p
                id="load${mess['message_id']}"
    class="ImageDownload${mess['message_id']} absolute top-2 left-2 w-8 h-8 flex items-center justify-center rounded-full bg-black/50 backdrop-blur-sm border border-white/20 shadow-md"
    title="Loading image"
>
       <i class="fa-solid fa-download text-xs"></i>
</p>
            </div>
            ` : ''
            
            }

            <div class="message-content text-[13px] leading-[1.45] text-slate-700 whitespace-pre-wrap break-words mt-1 px-1"></div>

            <div class="flex justify-end mt-1 px-1">
                <span class="text-[9px] text-slate-400">
                    ${new Date().toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'})}
                </span>
            </div>

        </div>

        <div class="flex justify-start -mt-2 pl-2 relative z-10">
            <div class="inline-flex items-center gap-1 bg-white border border-slate-200 rounded-full px-2.5 py-0.5 shadow-sm text-xs react${mess['message_id']}">
                <span class="text-[10px] font-bold text-slate-500 pl-0.5 react${mess['message_id']}">0</span>
            </div>
        </div>

    </div>
</div>
`;

    MessageHolder.insertAdjacentHTML('beforeend', Message_Temp);

    MessageHolder.lastElementChild
        .querySelector('.message-content')
        .replaceWith(safeMessage);

    const safereply = document.createElement("div");
    safereply.className = "text-xs leading-relaxed";
    safereply.innerHTML = HandleReply(mess['quoted_message_id']);

    MessageHolder.lastElementChild
        .querySelector('.reply-content')
        .replaceWith(safereply);

    MessageHolder.scrollTop = MessageHolder.scrollHeight;

    GetImage(mess['message_id'], mess['message_type']);
}

function audioHandler(mess){
              const MessageHolder = document.querySelector("#MessageHolder");

                 let snip={id:mess['message_id'],name:mess['send_name'],'body':mess['body']}
                                ChatId.push(snip);
                                 const safeMessage = document.createElement("p");
                                    safeMessage.className = "text-xs leading-relaxed";
                                    safeMessage.textContent = mess['body'];
                                    
                                   

                                    

                                   const Message_Temp = mess['is_from_me'] == 1 ?

`
<div class="flex justify-end items-end mit${mess['message_id']} chatM mb-3"
    id="${mess['message_id']}"
    name="${mess['sender_name']}"
    body="${mess['body']}"
    participantId="${mess['participant_contact_id']}">

    <div class="max-w-[85%] sm:max-w-[65%] lg:max-w-[55%] min-w-0">

        <!-- Message Bubble -->
        <div class="inline-block max-w-full bg-[#ea580c] text-white rounded-2xl rounded-tr-[5px] px-3 py-1.5 shadow-sm relative">

            <!-- Reply Preview -->
            <div class="reply-content"></div>

            <!-- Sender -->
            <div class="text-[10px] font-bold text-orange-100 mb-1">
                You (Zyler)
            </div>

            <!-- Voice Note Player -->
            <div class="flex items-center gap-3 w-64 max-w-full rounded-xl bg-neutral-800 p-2.5 text-white">

                <!-- Play Button -->
                <button data-audio=""
                    onclick="VoiceNote(this)"
                    id="CastVN${mess['message_id']}"
                    class="playVN w-9 h-9 shrink-0 rounded-full bg-orange-600 flex items-center justify-center text-white">

                    <i class="fa-solid fa-play text-sm"></i>
                </button>

                <!-- Download Button -->
                <div id="${mess['message_id']}"
                    class="VoiceDLBtn${mess['message_id']} -ml-2 relative w-9 h-9 shrink-0 rounded-full bg-white/70 backdrop-blur-sm border border-white/50 shadow-sm flex items-center justify-center text-orange-600"
                    title="Downloading voice note">

                    <i class="fa-solid fa-download text-lg"></i>
                </div>

                <!-- Waveform + Timer -->
                <div class="flex-1 min-w-0">

                    <div class="flex items-center gap-[3px] h-6 freqHolder">
                        <span class="w-1 h-3 bg-neutral-500 rounded-full"></span>
                        <span class="w-1 h-5 bg-neutral-500 rounded-full"></span>
                        <span class="w-1 h-4 bg-neutral-500 rounded-full"></span>
                        <span class="w-1 h-6 bg-neutral-500 rounded-full"></span>
                        <span class="w-1 h-3 bg-neutral-500 rounded-full"></span>
                        <span class="w-1 h-5 bg-neutral-500 rounded-full"></span>
                        <span class="w-1 h-4 bg-neutral-500 rounded-full"></span>
                    </div>

                    <div class="flex justify-between text-[10px] text-neutral-400 mt-1">
                        <span class="timer">0:00</span>
                        <span>${mess['media']}secs</span>
                    </div>

                </div>

                <!-- Speaker -->
                <p class="VnSpeaker shrink-0">
                    <i class="fa-solid fa-volume-xmark text-neutral-400"></i>
                </p>

            </div>

            <!-- Timestamp -->
            <div class="flex justify-end mt-1">
                <span class="text-[9px] text-orange-100/80">
                    ${new Date().toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'})}
                </span>
            </div>

        </div>

        <!-- Reactions -->
        <div class="flex justify-end -mt-2 pr-2 relative z-10">
            <div class="inline-flex items-center gap-1 bg-white border border-slate-200 rounded-full px-2.5 py-0.5 shadow-sm text-xs react${mess['message_id']}">
                <span class="text-[10px] font-bold text-slate-500 pl-0.5 react${mess['message_id']}">0</span>
            </div>
        </div>

    </div>
</div>
`

:

`
<div class="flex items-end gap-2 max-w-[90%] sm:max-w-[75%] mb-3 mit${mess['message_id']} chatM"
    id="${mess['message_id']}"
    name="${mess['sender_name']}"
    body="${mess['body']}"
    participantId="${mess['participant_contact_id']}">

    <!-- Avatar -->
    <div class="w-7 h-7 mb-4 rounded-full bg-orange-100 border border-orange-200/70 flex items-center justify-center text-[10px] font-bold text-orange-600 shrink-0">
        ${(mess['sender_name'] ?? 'U').substring(0, 2).toUpperCase()}
    </div>

    <div class="min-w-0">

        <!-- Message Bubble -->
        <div class="inline-block max-w-full bg-white border border-slate-200/80 rounded-2xl rounded-bl-[5px] px-3 py-1.5 shadow-sm relative">

            <!-- Sender -->
            <div class="text-[10px] font-bold text-slate-500 mb-1">
                ${mess['sender_name']}
            </div>

            <!-- Voice Note Player -->
            <div class="flex items-center gap-3 w-64 max-w-full rounded-xl bg-neutral-800 p-2.5 text-white">

                <!-- Play Button -->
                <button data-audio=""
                    onclick="VoiceNote(this)"
                    id="CastVN${mess['message_id']}"
                    class="playVN w-9 h-9 shrink-0 rounded-full bg-orange-600 flex items-center justify-center text-white">

                    <i class="fa-solid fa-play text-sm"></i>
                </button>

                <!-- Download Button -->
                <div id="${mess['message_id']}"
                    class="VoiceDLBtn${mess['message_id']} -ml-2 relative w-9 h-9 shrink-0 rounded-full bg-white/70 backdrop-blur-sm border border-white/50 shadow-sm flex items-center justify-center text-orange-600"
                    title="Downloading voice note">

                    <i class="fa-solid fa-download text-lg"></i>
                </div>

                <!-- Waveform + Timer -->
                <div class="flex-1 min-w-0">

                    <div class="flex items-center gap-[3px] h-6 freqHolder">
                        <span class="w-1 h-3 bg-neutral-500 rounded-full"></span>
                        <span class="w-1 h-5 bg-neutral-500 rounded-full"></span>
                        <span class="w-1 h-4 bg-neutral-500 rounded-full"></span>
                        <span class="w-1 h-6 bg-neutral-500 rounded-full"></span>
                        <span class="w-1 h-3 bg-neutral-500 rounded-full"></span>
                        <span class="w-1 h-5 bg-neutral-500 rounded-full"></span>
                        <span class="w-1 h-4 bg-neutral-500 rounded-full"></span>
                    </div>

                    <div class="flex justify-between text-[10px] text-neutral-400 mt-1">
                        <span class="timer">0:00</span>
                        <span>${mess['media']}secs</span>
                    </div>

                </div>

                <!-- Speaker -->
                <p class="VnSpeaker shrink-0">
                    <i class="fa-solid fa-volume-xmark text-neutral-400"></i>
                </p>

            </div>

            <!-- Timestamp -->
            <div class="flex justify-end mt-1">
                <span class="text-[9px] text-slate-400">
                    ${new Date().toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'})}
                </span>
            </div>

        </div>

        <!-- Reactions -->
        <div class="flex justify-start -mt-2 pl-2 relative z-10">
            <div class="inline-flex items-center gap-1 bg-white border border-slate-200 rounded-full px-2.5 py-0.5 shadow-sm text-xs react${mess['message_id']}">
                <span class="text-[10px] font-bold text-slate-500 pl-0.5 react${mess['message_id']}">0</span>
            </div>
        </div>

    </div>
</div>
`;
                                        ;

                                    MessageHolder.insertAdjacentHTML('beforeend', Message_Temp);

                                  
                                
                                    MessageHolder.scrollTop = MessageHolder.scrollHeight;
    
                                    setTimeout(() => {
                                        GetBase64(mess['message_id'],'audioMessage',mess['is_from_me'],mess['group_id'])   
                                    }, 1000);
}
  

function videoHandler(mess){
    console.log(mess);
     const MessageHolder = document.querySelector("#MessageHolder");

    let snip = {
        id: mess['message_id'],
        name: mess['send_name'],
        body: mess['body']
    };

    ChatId.push(snip);

    const safeMessage = document.createElement("p");
    safeMessage.className = "text-[13px] leading-relaxed whitespace-pre-wrap break-words";
    safeMessage.textContent = mess['body'];


const Message_Temp = mess['is_from_me'] == 1 ?
`
<div class="flex justify-end items-end mit${mess['message_id']} chatM mb-3"
    id="${mess['message_id']}"
    name="${mess['sender_name']}"
    body="${mess['body']}"
    participantId="${mess['participant_contact_id']}">

    <div class="w-fit max-w-[90%] sm:max-w-[75%] lg:max-w-[65%] min-w-0">

        <div class="inline-block max-w-full min-w-0 bg-[#ea580c] text-white rounded-2xl rounded-tr-[5px] p-2 shadow-sm relative">

            <div class="reply-content"></div>

            <div class="text-[10px] font-bold text-orange-100 mb-1 px-1">
                You (Zyler)
            </div>

          <div id="${mess['message_id']}"
        class="videoMessage realVidDis${mess['message_id']}  group relative w-[min(75vw,420px)] max-w-full overflow-hidden rounded-2xl bg-[#171717] border border-white/10 shadow-lg cursor-pointer mb-2"
        data-video="${mess['media']['url']}"  onclick="PlayVideo(this)">
  <!-- Video will be rendered here -->
    <div class="videoSurface absolute inset-0"></div>
    
        <!-- Video Preview Area -->
        <div class="thumbnailOverlay relative aspect-video w-full overflow-hidden bg-neutral-900">

            <!-- Thumbnail / Video Background -->
            <img
                src="${mess['media']['thumbnailBase64']}"
                alt="Video preview"
                class="absolute inset-0 w-full h-full object-cover"
            >

            <!-- Dark Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-black/20"></div>

  
                    <!-- Loading icon -->
                    <div class="loadingDiv${mess['message_id']} absolute inset-0 flex items-center justify-center">
                    
                    <div class="w-8 h-8 downlVidBtn${mess['message_id']}  rounded-full bg-black/60 backdrop-blur-md border border-white/20 flex items-center justify-center">
                    <span><i class="fa-solid fa-download text-lg text-orange-400"></i></span>  
                    </div>
                    </div>  

            <!-- Video Label -->
            <div class="absolute top-3 left-3 flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-black/45 backdrop-blur-md border border-white/10">
                <i class="fa-solid fa-video text-orange-400 text-[10px]"></i>
                <span class="text-[9px] font-semibold tracking-wide text-white uppercase">Video</span>
            </div>

            <!-- Duration -->
            <div class="absolute bottom-3 right-3 px-2 py-1 rounded-md bg-black/70 backdrop-blur-sm text-white text-[10px] font-semibold tabular-nums">
                 ${mess['media']['seconds']}s
            </div>

        </div>

        <!-- Video Footer -->
        <div class="flex items-center justify-between gap-3 px-3.5 py-3 bg-[#202020]">

            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-lg bg-orange-600/15 border border-orange-500/20 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-film text-orange-400 text-xs"></i>
                </div>

                <div class="min-w-0">
                    <p class="text-[11px] font-semibold text-white truncate">
                        Video message
                    </p>
                    <p class="text-[9px] text-neutral-400">
                        Tap to play
                    </p>
                </div>
            </div>

            <i class="fa-solid fa-arrow-up-right-from-square text-neutral-500 text-xs group-hover:text-orange-400 transition shrink-0"></i>

        </div>
   
   
    </div>


            <div class="message-content text-[13px] leading-[1.45] whitespace-pre-wrap break-words mt-1 px-1"></div>

            <div class="flex justify-end mt-1 px-1">
                <span class="text-[9px] text-orange-100/80">
                    ${new Date().toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'})}
                </span>
            </div>

        </div>

        <div class="flex justify-end -mt-2 pr-2 relative z-10">
            <div class="inline-flex items-center gap-1 bg-white border border-slate-200 rounded-full px-2.5 py-0.5 shadow-sm text-xs react${mess['message_id']}">
                <span class="text-[10px] font-bold text-slate-500 pl-0.5">0</span>
            </div>
        </div>

    </div>
</div>
`
:
`
<div class="flex items-end gap-2 max-w-[95%] sm:max-w-[85%] mb-3 mit${mess['message_id']} chatM"
    id="${mess['message_id']}"
    name="${mess['sender_name']}"
    body="${mess['body']}"
    participantId="${mess['participant_contact_id']}">

    <div class="w-7 h-7 mb-4 rounded-full bg-orange-100 border border-orange-200/70 flex items-center justify-center text-[10px] font-bold text-orange-600 shrink-0">
                ${(mess['sender_name'] ?? 'U').substring(0, 2).toUpperCase()}

    </div>

    <div class="min-w-0 flex-1">

        <div class="inline-block max-w-full min-w-0 bg-white border border-slate-200/80 rounded-2xl rounded-bl-[5px] p-2 shadow-sm relative">

            <div class="text-[10px] font-bold text-orange-600 mb-1 px-1">
                ${mess['sender_name']}
            </div>

           
   <div id="${mess['message_id']}"
        class="videoMessage realVidDis${mess['message_id']}  group relative w-[min(75vw,420px)] max-w-full overflow-hidden rounded-2xl bg-[#171717] border border-white/10 shadow-lg cursor-pointer mb-2"
        data-video="${mess['media']['url']}"  onclick="PlayVideo(this)">
  <!-- Video will be rendered here -->
    <div class="videoSurface absolute inset-0"></div>
    
        <!-- Video Preview Area -->
        <div class="thumbnailOverlay relative aspect-video w-full overflow-hidden bg-neutral-900">

            <!-- Thumbnail / Video Background -->
            <img
                src="${mess['media']['thumbnailBase64']}"
                alt="Video preview"
                class="absolute inset-0 w-full h-full object-cover"
            >

            <!-- Dark Overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-black/20"></div>

  
                    <!-- Loading icon -->
                    <div class="loadingDiv${mess['message_id']} absolute inset-0 flex items-center justify-center">
                    
                    <div class="w-8 h-8 downlVidBtn${mess['message_id']}  rounded-full bg-black/60 backdrop-blur-md border border-white/20 flex items-center justify-center">
                    <span><i class="fa-solid fa-download text-lg text-orange-400"></i></span>  
                    </div>
                    </div>  

            <!-- Video Label -->
            <div class="absolute top-3 left-3 flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-black/45 backdrop-blur-md border border-white/10">
                <i class="fa-solid fa-video text-orange-400 text-[10px]"></i>
                <span class="text-[9px] font-semibold tracking-wide text-white uppercase">Video</span>
            </div>

            <!-- Duration -->
            <div class="absolute bottom-3 right-3 px-2 py-1 rounded-md bg-black/70 backdrop-blur-sm text-white text-[10px] font-semibold tabular-nums">
                 ${mess['media']['seconds']}s
            </div>

        </div>

        <!-- Video Footer -->
        <div class="flex items-center justify-between gap-3 px-3.5 py-3 bg-[#202020]">

            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-lg bg-orange-600/15 border border-orange-500/20 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-film text-orange-400 text-xs"></i>
                </div>

                <div class="min-w-0">
                    <p class="text-[11px] font-semibold text-white truncate">
                        Video message
                    </p>
                    <p class="text-[9px] text-neutral-400">
                        Tap to play
                    </p>
                </div>
            </div>

            <i class="fa-solid fa-arrow-up-right-from-square text-neutral-500 text-xs group-hover:text-orange-400 transition shrink-0"></i>

        </div>
   
   
    </div>



            <div class="message-content text-[13px] leading-[1.45] whitespace-pre-wrap break-words mt-1 px-1"></div>

            <div class="flex justify-end mt-1 px-1">
                <span class="text-[9px] text-slate-400">
                    ${new Date().toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'})}
                </span>
            </div>

        </div>

        <div class="flex justify-start -mt-2 pl-2 relative z-10">
            <div class="inline-flex items-center gap-1 bg-white border border-slate-200 rounded-full px-2.5 py-0.5 shadow-sm text-xs react${mess['message_id']}">
                <span class="text-[10px] font-bold text-slate-500 pl-0.5">0</span>
            </div>
        </div>

    </div>
</div>
`;

MessageHolder.insertAdjacentHTML('beforeend', Message_Temp);

const insertedMessage = MessageHolder.lastElementChild;

insertedMessage.querySelector('.message-content').textContent = mess['body'] || '';

MessageHolder.scrollTop = MessageHolder.scrollHeight;


    //GetVideo(mess['message_id'], mess['message_type'],mess['is_from_me'],mess['group_id']);

}


function handleDocument(mess) {
    console.log(mess)

    const MessageHolder = document.querySelector("#MessageHolder");

    let snip = {
        id: mess['message_id'],
        name: mess['send_name'],
        body: mess['body']
    };

    ChatId.push(snip);

    const safeMessage = document.createElement("p");
    safeMessage.className = "text-[13px] leading-relaxed whitespace-pre-wrap break-words";
    safeMessage.textContent = mess['body'];

    const Message_Temp = mess['is_from_me'] == 1 ?

 `
<div class="flex justify-end items-end mit${mess['message_id']} chatM mb-3"
    id="${mess['message_id']}"
    name="${mess['sender_name']}"
    body="${mess['body']}"
    participantId="${mess['participant_contact_id']}">

    <div class="max-w-[85%] sm:max-w-[65%] lg:max-w-[55%] min-w-0">

        <div class="inline-block max-w-full bg-[#ea580c] text-white rounded-2xl rounded-tr-[5px] p-2 shadow-sm relative">

            <div class="reply-content"></div>

            <div class="text-[10px] font-bold text-orange-100 mb-1 px-1">
                You (Zyler)
            </div>


<div class="fileMessage group w-[min(75vw,420px)] max-w-full mb-2 overflow-hidden rounded-2xl border border-white/10 bg-[#202020] shadow-lg">   

                    <!-- File Content -->
                    <div class="flex items-center gap-3 p-3.5">

                        <!-- File Icon -->
                        <div class="w-12 h-12 shrink-0 flex items-center justify-center rounded-xl bg-orange-600/15 border border-orange-500/20">
                            <i class="fa-solid fa-file-lines text-orange-400 text-xl"></i>
                        </div>

                        <!-- File Details -->
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-white truncate" title="${mess['media']['documentName']}" > ${mess['media'][0]['documentName']}</p>

                            <div class="flex items-center gap-2 mt-1 text-[10px] text-neutral-400">
                                <span>${mess['media'][0]['mimetype']}</span>
                                <span class="w-1 h-1 rounded-full bg-neutral-600"></span>
                                <span>${mess['media'][0]['fileLength']}MB</span>
                                <span class="w-1 h-1 rounded-full bg-neutral-600"></span>
                                <span>${mess['media'][0]['pageCount']} Pages</span>
                            </div>
                        </div>

                        <!-- Download Button -->
                         <div class="holdTHG${mess['message_id']}">
                           <button  onclick="DownloadDocument(this,'${mess['message_id']}','${mess['message_type']}')" class="w-9 h-9 shrink-0 flex items-center justify-center rounded-full bg-white/5 border border-white/10 text-orange-400 hover:bg-orange-600 hover:text-white transition downlVidBtn${mess['message_id']}">
                            <i class="fa-solid fa-download text-sm"></i>
                        </button>
                        </div>

                    </div>

                    <!-- Footer -->
                    <div class="flex items-center justify-between px-3.5 py-2.5 bg-black/20 border-t border-white/5">
                        <div class="flex items-center gap-1.5">
                            <i class="fa-solid fa-paperclip text-neutral-500 text-[10px]"></i>
                            <span class="text-[10px] text-neutral-400">File attachment</span>
                        </div>

                      
                    </div>

                </div>
            

            <div class="message-content text-[13px] leading-[1.45] whitespace-pre-wrap break-words mt-1 px-1"></div>

            <div class="flex justify-end mt-1 px-1">
                <span class="text-[9px] text-orange-100/80">
                    ${new Date().toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'})}
                </span>
            </div>

        </div>

        <div class="flex justify-end -mt-2 pr-2 relative z-10">
            <div class="inline-flex items-center gap-1 bg-white border border-slate-200 rounded-full px-2.5 py-0.5 shadow-sm text-xs react${mess['message_id']}">
                <span class="text-[10px] font-bold text-slate-500 pl-0.5 react${mess['message_id']}">0</span>
            </div>
        </div>

    </div>
</div>
`
:
`
<div class="flex items-end gap-2 max-w-[90%] sm:max-w-[75%] mb-3 mit${mess['message_id']} chatM"
    id="${mess['message_id']}"
    name="${mess['sender_name']}"
    body="${mess['body']}"
    participantId="${mess['participant_contact_id']}">

    <div class="w-7 h-7 mb-4 rounded-full bg-orange-100 border border-orange-200/70 flex items-center justify-center text-[10px] font-bold text-orange-600 shrink-0">
                ${(mess['sender_name'] ?? 'U').substring(0, 2).toUpperCase()}

    </div>

    <div class="min-w-0 max-w-full">

        <div class="inline-block max-w-full bg-white border border-slate-200/80 rounded-2xl rounded-bl-[5px] p-2 shadow-sm relative">

            <div class="reply-content"></div>

            <div class="text-[10px] font-bold text-orange-600 mb-1 px-1">
                ${mess['sender_name']}
            </div>

           <div class="fileMessage group w-[min(75vw,420px)] max-w-full mb-2 overflow-hidden rounded-2xl border border-white/10 bg-[#202020] shadow-lg">   

                    <!-- File Content -->
                    <div class="flex items-center gap-3 p-3.5">

                        <!-- File Icon -->
                        <div class="w-12 h-12 shrink-0 flex items-center justify-center rounded-xl bg-orange-600/15 border border-orange-500/20">
                            <i class="fa-solid fa-file-lines text-orange-400 text-xl"></i>
                        </div>

                        <!-- File Details -->
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-white truncate" title="${mess['media']['documentName']}" > ${mess['media'][0]['documentName']}</p>

                            <div class="flex items-center gap-2 mt-1 text-[10px] text-neutral-400">
                                <span>${mess['media'][0]['mimetype']}</span>
                                <span class="w-1 h-1 rounded-full bg-neutral-600"></span>
                                <span>${mess['media'][0]['fileLength']}MB</span>
                                <span class="w-1 h-1 rounded-full bg-neutral-600"></span>
                                <span>${mess['media'][0]['pageCount']} Pages</span>
                            </div>
                        </div>

                        <!-- Download Button -->
                         <div class="holdTHG${mess['message_id']}">
                           <button  onclick="DownloadDocument(this,'${mess['message_id']}','${mess['message_type']}')" class="w-9 h-9 shrink-0 flex items-center justify-center rounded-full bg-white/5 border border-white/10 text-orange-400 hover:bg-orange-600 hover:text-white transition downlVidBtn${mess['message_id']}">
                            <i class="fa-solid fa-download text-sm"></i>
                        </button>
                        </div>

                    </div>

                    <!-- Footer -->
                    <div class="flex items-center justify-between px-3.5 py-2.5 bg-black/20 border-t border-white/5">
                        <div class="flex items-center gap-1.5">
                            <i class="fa-solid fa-paperclip text-neutral-500 text-[10px]"></i>
                            <span class="text-[10px] text-neutral-400">File attachment</span>
                        </div>

                      
                    </div>

                </div>
            
            

            <div class="message-content text-[13px] leading-[1.45] text-slate-700 whitespace-pre-wrap break-words mt-1 px-1"></div>

            <div class="flex justify-end mt-1 px-1">
                <span class="text-[9px] text-slate-400">
                    ${new Date().toLocaleTimeString([], {hour: '2-digit', minute: '2-digit'})}
                </span>
            </div>

        </div>

        <div class="flex justify-start -mt-2 pl-2 relative z-10">
            <div class="inline-flex items-center gap-1 bg-white border border-slate-200 rounded-full px-2.5 py-0.5 shadow-sm text-xs react${mess['message_id']}">
                <span class="text-[10px] font-bold text-slate-500 pl-0.5 react${mess['message_id']}">0</span>
            </div>
        </div>

    </div>
</div>
`;

     MessageHolder.insertAdjacentHTML('beforeend', Message_Temp);

    MessageHolder.lastElementChild
        .querySelector('.message-content')
        .replaceWith(safeMessage);

    const safereply = document.createElement("div");
    safereply.className = "text-xs leading-relaxed";
    safereply.innerHTML = HandleReply(mess['quoted_message_id']);

    MessageHolder.lastElementChild
        .querySelector('.reply-content')
        .replaceWith(safereply);

    MessageHolder.scrollTop = MessageHolder.scrollHeight;
}











//REPLY SECTION
function replyMe(){
const replyMess=document.querySelectorAll('.replyMess');

replyMess.forEach((rep)=>{
    rep.addEventListener("click",()=>{
            const cls=".mit"+rep.getAttribute('originalId')
            const real=document.querySelector(cls);
            const realClass=real.className;
            real.className="relative ring-2 ring-orange-400/80 bg-gradient-to-r from-orange-500/20 via-orange-400/10 to-transparent shadow-[0_0_30px_rgba(249,115,22,0.25)] rounded-2xl scale-[1.02] transition-all duration-500 before:absolute before:inset-y-0 before:left-0 before:w-1 before:rounded-l-2xl before:bg-gradient-to-b before:from-orange-300 before:via-orange-500 before:to-amber-400"
            real.scrollIntoView({ behavior: "smooth", block: "start" });    

            setTimeout(()=>{
                real.className=realClass
            },1900)
    })
})
}

replyMe()

function stb() {
    const scrollToBottom=document.querySelector("#scrollToBottom");
    scrollToBottom.addEventListener("click",()=>{
  
document.querySelector("#MessageHolder").scrollTo({
    top: document.querySelector("#MessageHolder").scrollHeight,
    behavior: "smooth"
});
    })
}

stb()


///DOWNLOAD THUMBNAIL PICTURES




async function GetBase64(messageId,messageType,fromMe,groupId){

     const loader = document.createElement('div');
                                loader.className = 'w-5 h-5 border-2 border-gray-300 border-t-orange-500 rounded-full animate-spin';
                                const downlBtn=".VoiceDLBtn"+messageId;
                                document.querySelector(downlBtn).replaceChildren(loader)

    const formData=new FormData();
        formData.append('id',messageId);
        formData.append('type',messageType);

             try {
              const response= await fetch("/api/voiceNote/getVoiceNote",{
                            method:'POST',
                            headers:{
                                   'Accept': 'application/json',
                                   'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body:formData

                        })

                        const data=await response.json();
                        
                            if (data.success) {
                                console.log(data,'no error');
                                
                                const audioElementId="#CastVN"+messageId;
                                document.querySelector(audioElementId).dataset.audio = data.src;

                                document.querySelector(downlBtn).remove();
                               
                            }else{
                                document.querySelector(".topErr").classList.remove('hidden');
                                document.querySelector(".pageError").innerHTML=data['message']
                                setTimeout(() => {
                                     document.querySelector(".topErr").classList.add('hidden');
                                document.querySelector(".pageError").innerHTML=''
                                }, 4500); 

                                 const i=document.createElement('i');
                                 i.className="fa-solid fa-download text-white text-xl";
                                const downlBtn=".VoiceDLBtn"+messageId;
                                document.querySelector(downlBtn).replaceChildren(i)

                                console.log(data,'error')
                               
                            }
        } catch (error) {
             document.querySelector(".topErr").classList.remove('hidden');
                                document.querySelector(".pageError").innerHTML=data['message']
                                setTimeout(() => {
                                     document.querySelector(".topErr").classList.add('hidden');
                                document.querySelector(".pageError").innerHTML=''
                                }, 4500); 
                                 const i=document.createElement('i');
                                 i.className="fa-solid fa-download text-white text-xl";
                                const downlBtn=".VoiceDLBtn"+messageId;
                                document.querySelector(downlBtn).replaceChildren(i)
             
        }
}






/* function getVoiceNote() {

    let buttons=document.querySelectorAll(".VoiceNote")
    buttons.forEach((btn)=>{
               btn.addEventListener('click',async()=>{
        const message_id=btn.id
        console.log(message_id);
        const loader = document.createElement('p');

        loader.className = 'w-10 h-10 border-2 border-gray-300 border-t-blue-400 rounded-full animate-spin';

        btn.replaceChildren(loader);

        const formData=new FormData();
        formData.append('id',message_id);

        try {
              const response= await fetch("/api/voiceNote/getVoiceNote",{
                            method:'POST',
                            headers:{
                                   'Accept': 'application/json',
                                   'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body:formData

                        })

                        const data=await response.json();
                        
                            if (data.success) {
                                console.log(data,'no error');
                                ///change VN SRC
                                const VNId='#VN'+message_id;
                            document.querySelector(VNId).setAttribute("data-audio",data['src']['base64']);
                            btn.remove();
                            }else{
                                document.querySelector(".topErr").classList.remove('hidden');
                                document.querySelector(".pageError").innerHTML=data['message']
                                setTimeout(() => {
                                     document.querySelector(".topErr").classList.add('hidden');
                                document.querySelector(".pageError").innerHTML=''
                                }, 2500);
                                console.log(data,'error')
                                const i=document.createElement('i');
                                i.className="fa-solid fa-download text-white text-xl";
                                btn.replaceChildren(i);
                            }
        } catch (error) {
             console.log(error)
             const i=document.createElement('i');
             i.className="fa-solid fa-download text-white text-xl";
            btn.replaceChildren(i);
        }
    })
    })

 
} */