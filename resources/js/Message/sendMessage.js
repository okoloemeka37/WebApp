const MessageHolder = document.querySelector("#MessageHolder");
MessageHolder.scrollTop = MessageHolder.scrollHeight;

const message_form=document.querySelector("#message_form");
const input = document.querySelector("#input_Mess");

function resizeMessageInput() {
    if (!input) return;
    input.style.height = 'auto';
    input.style.height = `${Math.min(input.scrollHeight, 128)}px`;
}

input?.addEventListener('input', resizeMessageInput);
input?.addEventListener('keydown', (event) => {
    if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        message_form?.requestSubmit();
    }
});

let FileContainer=[];

let message_id='';
let participantId='';
let replyName='';
let replyBody='';

let uuid='';

message_form.addEventListener('submit',async(e)=>{
    e.preventDefault()

    const messageType=document.querySelector('#mediaType').value;
    console.log(messageType);
 document.querySelector("#MessSpin").classList.remove('hidden');

  let relBody=[];
    
    if (messageType=="media") {

        FileContainer.forEach((elr,index)=>{
            const isLast = index === FileContainer.length - 1;
            
             const objectUrl = URL.createObjectURL(elr);
             if (elr.type.startsWith('image/')){
                                ImageHandleTemp(objectUrl,elr['name'],isLast)
             }else if (elr.type.startsWith('video/')) {
                console.log("hhe")
                VideoHandleTemp(objectUrl,elr['name'],isLast)
             }else{
                let fileSize=(elr['size']/1048576).toFixed(2)
                DocumentHandleTemp(objectUrl,elr['name'],isLast,fileSize)
             }

        })
            //removing imagepreview
            document.querySelector("#ImagePreview").classList.add("hidden")
            //document.querySelector("#MessSpin").classList.add('hidden');
        //getting url from coudinary
   
 if (FileContainer.length !== 0) {
    const uploadErrors = [];

    const results = await Promise.all(
        FileContainer.map(async (file) => {
            const spinId = "spin" + file.name;

            try {
                const cloudRest = await uploadImageToCloudinary(file);
                console.log(cloudRest);

                const prefix = file.type?.split('/')[0];
                const fileType = (prefix === 'image' || prefix === 'video')
                    ? prefix
                    : 'document';

                return {
                    number: "120363430488351885@g.us",
                    mediatype: fileType,
                    mimetype: file.type,
                    media: cloudRest.url,
                    fileName: file.name
                };
            } catch (error) {
                console.error(`Upload failed for ${file.name}:`, error);
                uploadErrors.push({
                    fileName: file.name,
                    message: error?.message || 'Upload failed'
                });
                handleImgErr(file)
                return null;
            } finally {
                document.getElementById(spinId)?.remove();
                
            }
        })
    );

    relBody = results.filter(Boolean);

    if (uploadErrors.length > 0) {
        // Show an alert, toast, or error banner in your UI
        console.warn("Some files failed to upload:", uploadErrors);
    }
}

    }

  const formdata=new FormData(message_form);
        if (message_id.length !==0) {
            formdata.append('isReply',true)
            formdata.append('chatuuid',uuid);
        }else{formdata.append('isReply',false)}
            formdata.append('file', JSON.stringify(relBody));
            formdata.append('messageType',messageType);

     document.querySelector('#compose-error-message').classList.add('hidden')
     document.querySelector('#compose-error-message').innerHTML='';



    console.log(message_id);

     if (messageType=='media') { 
        if (relBody.length!==0) {
            
       
                const response = await fetch('/api/message/sendMessage', {
                method: 'POST',
                body: formdata,
                headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            const reader = response.body.getReader();
            const decoder = new TextDecoder();

            let buffer = '';

            while (true) {

                const { value, done } = await reader.read();

                if (done) break;

                buffer += decoder.decode(value, { stream: true });

                const lines = buffer.split('\n');

                buffer = lines.pop();

                for (const line of lines) {

                    if (!line.trim()) continue;

                    const result = JSON.parse(line);

                    if (result.event === 'media_result') {

                        if (result.success) {
                        
                            resolveImage(result)
                        } else {
                            console.log('Media failed:', result.error);
                            handleImgErr(result)
                        }
                    }

                    if (result.event === 'completed') {

                        console.log('All medias processed:', result.summary);
                        document.querySelector('#mediaType').value='conversation'
                        document.querySelector("#input_Mess").value=''
                    }
                }
            }
            FileContainer=[]
        }

     }else{

    try {

        
                        const response= await fetch("/api/message/sendMessage",{
                            method:'POST',
                            headers:{
                                   'Accept': 'application/json',
                                   'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body:formdata

                        })

                        const data=await response.json();
                        document.querySelector("#MessSpin").classList.add('hidden')
                            if (!data.success) {
                                document.querySelector('#compose-error-message').classList.remove('hidden')
                               document.querySelector('#compose-error-message').innerHTML=data.error.message;
                                
                            }

                        if (!response.ok) {
                            throw new Error(
                               // data.message || 'Something went wrong.'
                            );
                        } 
                       


                if (data.success) {

                       const ret=data.data;
                       const MessageHolder = document.querySelector("#MessageHolder");
                    const input = document.querySelector("#input_Mess");
                    const inputMessValue = input.value.trim();

                    if (inputMessValue !== "") {
                        const safeMessage = document.createElement("p");
                        safeMessage.className = "text-xs leading-relaxed whitespace-pre-wrap break-words";
                        safeMessage.textContent = inputMessValue;

                      const Message_Temp = `
    <div class="flex items-end justify-end gap-2 mit${ret['key']['id']} chatM mb-3"
        id="${ret['key']['id']}"
        name="Zyler"
        body="${inputMessValue}"
        participantId="2349017251972@s.whatsapp.net">

        <div class="bg-white text-slate-800 rounded-2xl rounded-br-sm
                    p-3.5 shadow-sm border border-slate-200/80
                    w-fit max-w-full relative">

            <!-- Reply Preview(If any) -->
            ${message_id.length !==0?`
                        
             <div class="bg-orange-50 border-l-4 border-orange-500
                        rounded-lg px-3 py-2.5 mb-3 cursor-pointer
                        replyMess hover:bg-orange-100/70 transition-colors"
                originalId="${message_id}">

                <div class="text-xs font-bold text-orange-700 mb-1">
                    ${replyName}
                </div>

                <div class="text-sm text-slate-600 break-words line-clamp-2">
                    ${replyBody}
                </div>
            </div>

            `:''}
           

            <!-- Message Header -->
            <div class="flex items-center justify-between gap-6 mb-2">

                <span class="text-xs font-bold text-orange-600">
                    You (Zyler)
                </span>

                <span class="text-[10px] font-medium text-slate-400 whitespace-nowrap">
                    ${new Date().toLocaleTimeString([], {
                        hour: '2-digit',
                        minute: '2-digit'
                    })}
                </span>

            </div>

            <!-- Message Content -->
            <div class="message-content text-[14px] leading-6
                        text-slate-700 break-words">
            </div>

            <!-- Reaction -->
            <div class="flex justify-start -mt-1 pl-1 relative z-10">

                <div class="inline-flex items-center gap-1.5
                            bg-white border border-slate-200
                            rounded-full px-2.5 py-1
                            shadow-sm react${ret['key']['id']}">

                    <span class="text-[10px] font-semibold text-slate-400
                                 react${ret['key']['id']}">
                        0
                    </span>

                </div>

            </div>

            <!-- Message Status -->
            <div class="flex items-center justify-end gap-1.5 mt-1.5
                        text-[10px] text-slate-400">

            </div>

        </div>
    </div>
`;

                        MessageHolder.insertAdjacentHTML('beforeend', Message_Temp);

                        MessageHolder.lastElementChild
                            .querySelector('.message-content')
                            .replaceWith(safeMessage);

                        input.value = '';
                        resizeMessageInput();

                        MessageHolder.scrollTop = MessageHolder.scrollHeight;
                    }
                                        
                                    
                    document.querySelector('#ReplyPreview').classList.add('hidden')
                    message_id='';
                    participantId='';

                document.querySelector("#MessSpin").classList.add('hidden')
                } 

                    } catch (error) {
                        
                        console.log(error)
                        document.querySelector('#compose-error-message').innerHTML='Something went wrong';
document.querySelector("#MessSpin").classList.add('hidden')
                         
                    }   

                }
                    rep(); trg() 
})






///HANDLE IMAGE UPLOAD TEMP

function ImageHandleTemp(media,name,last){

     const MessageHolder = document.querySelector("#MessageHolder");
    
const input = document.querySelector("#input_Mess");
const inputMessValue = input.value.trim();

 const safeMessage = document.createElement("p");
    safeMessage.className = "text-xs leading-relaxed whitespace-pre-wrap break-words";
    safeMessage.textContent = inputMessValue;

  
         const Message_Temp = `
        <div class="flex items-end justify-end gap-2 mit chatM" id="mainDiv${name}" name="Zyler" body="${inputMessValue}" participantId="2349017251972@s.whatsapp.net'" >
            <div class="bg-white text-orange-600 rounded-2xl rounded-br-sm p-3.5 shadow-md shadow-orange-600/10 w-fit max-w-full relative">

            <div class="flex items-center justify-between gap-4 mb-1">
                    <span class="text-xs font-semibold text-orange-600">
                        You (Zyler)
                    </span>
                    <span class="text-[10px] text-orange-600">
                        ${new Date().toLocaleTimeString([], { hour: '2-digit',minute: '2-digit'})}
                    </span>
                </div>

                      <!-- Reply Preview(If any) -->
            ${message_id.length !==0?`
                        
             <div class="bg-orange-50 border-l-4 border-orange-500
                        rounded-lg px-3 py-2.5 mb-3 cursor-pointer
                        replyMess hover:bg-orange-100/70 transition-colors"
                originalId="${message_id}">

                <div class="text-xs font-bold text-orange-700 mb-1">
                    ${replyName}
                </div>

                <div class="text-sm text-slate-600 break-words line-clamp-2">
                    ${replyBody}
                </div>
            </div>

            `:''}
           

               
                            <div class="flex flex-col gap-2 mb-2 w-full">
                                <div class="relative w-full max-w-[280px] overflow-hidden rounded-xl group bg-slate-100">

                                    <!-- Loading Spinner -->
                                    <div id="spin${name}" class="absolute inset-0 flex items-center justify-center z-10 bg-slate-100/70">
                                        <div class="h-8 w-8 rounded-full border-4 border-slate-300 border-t-orange-500 animate-spin"></div>
                                    </div>

                                    <!-- Image -->
                                    <img width="280" height="280" id="uploadId${name}" MessId="" src="${media}" alt=""class="ChatImage block w-full max-h-[320px] object-cover rounded-xl">

                                </div>
                            </div>
                                              

             <div class="message-content">
              ${last?`<p class="cap${name} text-black text-[13px] leading-[1.65] whitespace-pre-wrap break-words [overflow-wrap:anywhere]">${inputMessValue}</p>`:''}
             </div>

<div class="clock${name} flex items-center justify-end gap-1 mt-1 text-[10px] text-orange-200">
    <i class="fa-regular fa-clock text-xs animate-[spin_2s_linear_infinite]"></i>
</div>                        
                      <div class="flex justify-start -mt-2 pl-2 relative z-10">
                        
                        <div class="inline-flex items-center gap-1 bg-white border border-slate-200 rounded-full px-2 py-0.5 shadow-xs text-xs react${name}">
                                
                            <span class="text-[10px] font-bold text-slate-500 pl-0.5">0</span>
                        </div>
                        </div>
                <div class="flex items-center justify-end gap-1 mt-1 text-[10px] text-orange-200">
                </div>
            </div>
        </div>
    `;
MessageHolder.innerHTML+=Message_Temp

    MessageHolder.scrollTop = MessageHolder.scrollHeight;

      if (last) {
        
        document.querySelector("#MessSpin").classList.add('hidden')
        document.querySelector('#ReplyPreview').classList.add('hidden')
        message_id='';
        participantId='';
      }
}

function VideoHandleTemp(media,name,last){
     const MessageHolder = document.querySelector("#MessageHolder");
    
const input = document.querySelector("#input_Mess");
const inputMessValue = input.value.trim();

 const safeMessage = document.createElement("p");
    safeMessage.className = "text-xs leading-relaxed whitespace-pre-wrap break-words";
    safeMessage.textContent = inputMessValue;

  
         const Message_Temp = `
        <div class="flex items-end justify-end gap-2 mit chatM" id="mainDiv${name}" name="Zyler" body="${inputMessValue}" participantId="2349017251972@s.whatsapp.net'" >
            <div class="bg-white text-orange-600 rounded-2xl rounded-br-sm p-3.5 shadow-md shadow-orange-600/10 w-fit max-w-full relative">

            <div class="flex items-center justify-between gap-4 mb-1">
                    <span class="text-xs font-semibold text-orange-600">
                        You (Zyler)
                    </span>
                    <span class="text-[10px] text-orange-600">
                        ${new Date().toLocaleTimeString([], { hour: '2-digit',minute: '2-digit'})}
                    </span>
                </div>

                      <!-- Reply Preview(If any) -->
            ${message_id.length !==0?`
                        
             <div class="bg-orange-50 border-l-4 border-orange-500
                        rounded-lg px-3 py-2.5 mb-3 cursor-pointer
                        replyMess hover:bg-orange-100/70 transition-colors"
                originalId="${message_id}">

                <div class="text-xs font-bold text-orange-700 mb-1">
                    ${replyName}
                </div>

                <div class="text-sm text-slate-600 break-words line-clamp-2">
                    ${replyBody}
                </div>
            </div>

            `:''}
                    <div class="flex flex-col gap-2 mb-2 w-full">
                                <div class="relative w-full max-w-[280px] overflow-hidden rounded-xl group bg-slate-100">

                                 <!-- Loading Spinner -->
                                    <div id="spin${name}" class="absolute inset-0 flex items-center justify-center z-10 bg-slate-100/70">
                                        <div class="h-8 w-8 rounded-full border-4 border-slate-300 border-t-orange-500 animate-spin"></div>
                                    </div>

             <div id="" class="videoMessage realVidDis{{ $chat['message_id'] }} group relative w-[min(75vw,420px)] max-w-full overflow-hidden rounded-xl bg-slate-100 border border-slate-200 shadow-sm cursor-pointer mb-2">

                    <div class=" inset-0"> <video src="${media}" controls playsinline style="width: 100%; height: 250px;"></video></div>

            </div>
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

               <div class="message-content">
              ${last?`<p class="cap${name} text-black text-[13px] leading-[1.65] whitespace-pre-wrap break-words [overflow-wrap:anywhere]">${inputMessValue}</p>`:''}
             </div>

<div class="clock${name} flex items-center justify-end gap-1 mt-1 text-[10px] text-orange-200">
    <i class="fa-regular fa-clock text-xs animate-[spin_2s_linear_infinite]"></i>
</div>                        
                      <div class="flex justify-start -mt-2 pl-2 relative z-10">
                        
                        <div class="inline-flex items-center gap-1 bg-white border border-slate-200 rounded-full px-2 py-0.5 shadow-xs text-xs react${name}">
                                
                            <span class="text-[10px] font-bold text-slate-500 pl-0.5">0</span>
                        </div>
                        </div>
                <div class="flex items-center justify-end gap-1 mt-1 text-[10px] text-orange-200">
                </div>
            </div>
        </div>
    `;


MessageHolder.innerHTML+=Message_Temp

    MessageHolder.scrollTop = MessageHolder.scrollHeight;

      if (last) {
        
        document.querySelector("#MessSpin").classList.add('hidden')
        document.querySelector('#ReplyPreview').classList.add('hidden')
        message_id='';
        participantId='';
      }

}

function DocumentHandleTemp(media,name,last,fileSize){
     const MessageHolder = document.querySelector("#MessageHolder");
    
const input = document.querySelector("#input_Mess");
const inputMessValue = input.value.trim();

 const safeMessage = document.createElement("p");
    safeMessage.className = "text-xs leading-relaxed whitespace-pre-wrap break-words";
    safeMessage.textContent = inputMessValue;

  
         const Message_Temp = `
        <div class="flex items-end justify-end gap-2 mit chatM" id="mainDiv${name}" name="Zyler" body="${inputMessValue}" participantId="2349017251972@s.whatsapp.net'" >
            <div class="bg-white text-orange-600 rounded-2xl rounded-br-sm p-3.5 shadow-md shadow-orange-600/10 w-fit max-w-full relative">

            <div class="flex items-center justify-between gap-4 mb-1">
                    <span class="text-xs font-semibold text-orange-600">
                        You (Zyler)
                    </span>
                    <span class="text-[10px] text-orange-600">
                        ${new Date().toLocaleTimeString([], { hour: '2-digit',minute: '2-digit'})}
                    </span>
                </div>

                      <!-- Reply Preview(If any) -->
            ${message_id.length !==0?`
                        
             <div class="bg-orange-50 border-l-4 border-orange-500
                        rounded-lg px-3 py-2.5 mb-3 cursor-pointer
                        replyMess hover:bg-orange-100/70 transition-colors"
                originalId="${message_id}">

                <div class="text-xs font-bold text-orange-700 mb-1">
                    ${replyName}
                </div>

                <div class="text-sm text-slate-600 break-words line-clamp-2">
                    ${replyBody}
                </div>
            </div>

            `:''}
                    <div class="flex flex-col gap-2 mb-2 w-full">
                                <div class="relative w-full max-w-[280px] overflow-hidden rounded-xl group bg-slate-100">

                                 <!-- Loading Spinner -->
                                    <div id="spin${name}" class="absolute inset-0 flex items-center justify-center z-10 bg-slate-100/70">
                                        <div class="h-8 w-8 rounded-full border-4 border-slate-300 border-t-orange-500 animate-spin"></div>
                                    </div>

                               <div class="fileMessage group w-[min(75vw,420px)] max-w-full mb-2 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                            <div class="flex items-center gap-3 p-3.5">

                                <div class="w-12 h-12 shrink-0 flex items-center justify-center rounded-xl bg-orange-50 border border-orange-100">
                                    <i class="fa-solid fa-file-lines text-orange-600 text-xl"></i>
                                </div>

                                <div class="min-w-0 flex-1">

                                    <p class="text-sm font-semibold text-slate-700 truncate" title="${name}">
                                        ${name}
                                    </p>

                                    <div class="flex items-center flex-wrap gap-2 mt-1 text-[10px] text-slate-400">
                                        <span></span>
                                        <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                        <span>${fileSize}MB</span>
                                        <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                        <span class="pageC${name}">? Pages</span>
                                    </div>

                                </div>

                                <div class="holdTHG">

                                <button class="w-9 h-9 shrink-0 flex items-center justify-center rounded-full bg-orange-50 border border-orange-100 text-orange-600 hover:bg-orange-600 hover:text-white transition">
                                    <a href="${media}" target="_blank" rel="noopener noreferrer">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                </button>

                                </div>

                            </div>

                            <div class="flex items-center justify-between px-3.5 py-2.5 bg-slate-50 border-t border-slate-100">
                                <div class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-paperclip text-slate-400 text-[10px]"></i>
                                    <span class="text-[10px] text-slate-500">File attachment</span>
                                </div>
                            </div>

                        </div>

           
                       </div>
                        </div>
                                                        
           

               <div class="message-content">
              ${last?`<p class="cap${name} text-black text-[13px] leading-[1.65] whitespace-pre-wrap break-words [overflow-wrap:anywhere]">${inputMessValue}</p>`:''}
             </div>

<div class="clock${name} flex items-center justify-end gap-1 mt-1 text-[10px] text-orange-200">
    <i class="fa-regular fa-clock text-xs animate-[spin_2s_linear_infinite]"></i>
</div>                        
                      <div class="flex justify-start -mt-2 pl-2 relative z-10">
                        
                        <div class="inline-flex items-center gap-1 bg-white border border-slate-200 rounded-full px-2 py-0.5 shadow-xs text-xs react${name}">
                                
                            <span class="text-[10px] font-bold text-slate-500 pl-0.5">0</span>
                        </div>
                        </div>
                <div class="flex items-center justify-end gap-1 mt-1 text-[10px] text-orange-200">
                </div>
            </div>
        </div>
    `;
MessageHolder.innerHTML+=Message_Temp

    MessageHolder.scrollTop = MessageHolder.scrollHeight;

      if (last) {
        
        document.querySelector("#MessSpin").classList.add('hidden')
        document.querySelector('#ReplyPreview').classList.add('hidden')
        message_id='';
        participantId='';
      }

}

function resolveImage(media) {

    console.log(media,'revole')
   const clockClass = "clock" + media['fileName'];

const clock = document.getElementsByClassName(clockClass);

const swap = '<i class="fa-solid fa-check text-xs"></i>';

if (clock.length > 0) {
    clock[0].innerHTML = swap;
}
    //changing img info
    const imgId="uploadId"+media['fileName']
    const img=document.getElementById(imgId);
    if (document.getElementById(imgId)) {
          img.id=media['messageId']
    img.setAttribute('MessId',media['messageId'])
    }
  

    //changing mainDiv info

    const mainDivId="mainDiv"+media['fileName']
    const div=document.getElementById(mainDivId);
            div.id=media['messageId'];
          div.classList.replace('mit','mit'+media['messageId'])
          div.dataset.chatid=media['data']['uuid']

    /// changing react class
   // const reactClass=".react"+media['fileName'];
   // console.log(document.querySelector(reactClass))
    //document.getElementsByClassName(reactClass).classList.replace("react"+media['fileName'],"react"+media['messageId'])


    //changing page count if available
    const pageC="pageC"+media['fileName'];
    document.getElementsByClassName(pageC).innerHTML=media['data']['pageCount']+"MB"

}




//WORKING ON FILE ATTARCHMENT
//FAKE FILE ACTION BUTTON
document.querySelector("#attachDocument")?.addEventListener("click", () => {
    document.querySelector("#attachDocumentFile")?.click();
});

function showFilePreview() {
    const FileInp= document.querySelector("#attachDocumentFile")

    FileInp.addEventListener('change',function(){

         document.querySelector("#ImagePreview").classList.remove("hidden")

        const files = Array.from(this.files);
        
        FileContainer=[]

        const PrevHolder=document.querySelector(".PrevHolder")
        PrevHolder.innerHTML=''
  files.forEach(file => {
    FileContainer.push(file)

    console.log(file)
    
    const objectUrl = URL.createObjectURL(file);  
    let temp=``;
   if (file.type.startsWith('image/')){ 
     temp=`
        <div class="ml-3">
                <div class="relative w-14 h-14 shrink-0">
                <img src='${objectUrl}' class="w-full h-full object-cover rounded-lg" alt="Attached image">
                <!-- Remove Button -->
        <p  attName="${file['name']}" class="removeFileUp absolute top-1 right-1 z-20 w-5 h-5 flex items-center justify-center bg-black/60 hover:bg-red-500 text-white rounded-full transition" title="Remove video">
        <i class="fa-solid fa-xmark text-[10px]"></i>
        </p>

            <!-- File Details -->
            <div class="flex-1 min-w-0">
                <p class="text-xs font-medium text-slate-700 truncate">${file['name']}</p>
                <p class="text-[10px] text-slate-400 mt-1">${file['type']}</p>
            </div>

        </div>
    `
}else if (file.type.startsWith('video/')) {
     temp=`<div class="flex flex-wrap gap-2">
   <!-- Compact Video Preview -->
<div class="relative w-[120px] h-[100px] shrink-0 overflow-hidden rounded-lg bg-slate-100">

    <!-- Video -->
    <video src="${objectUrl}"
        preload="metadata"
        muted
        class="block w-full h-full object-cover" controls>
    </video>
<!-- Cancel Button -->
        <p  attName="${file['name']}" class="removeFileUp absolute top-1 right-1 z-20 w-5 h-5 flex items-center justify-center bg-black/60 hover:bg-red-500 text-white rounded-full transition" title="Remove video">
        <i class="fa-solid fa-xmark text-[10px]"></i>
        </p>

</div>
</div>`
   }
else{
 temp = `<div class="flex flex-wrap gap-2">
  <!-- Compact Document / File Preview -->
  <div class="relative w-[120px] h-[100px] shrink-0 overflow-hidden rounded-lg bg-slate-100 border border-slate-200 flex flex-col items-center justify-center p-2 text-center">

    <!-- File Icon & Label -->
    <i class="fa-regular fa-file-lines text-xl text-slate-500 mb-1"></i>
    <span class="text-[11px] font-medium text-slate-700 line-clamp-1 w-full" title="${file['name']}">${file['name']}</span>
    <span class="text-[10px] text-slate-400 leading-tight mt-0.5">No preview found</span>

    <!-- Cancel Button -->
    <p  attName="${file['name']}" class="removeFileUp absolute top-1 right-1 z-20 w-5 h-5 flex items-center justify-center bg-black/60 hover:bg-red-500 text-white rounded-full transition cursor-pointer" title="Remove file">
      <i class="fa-solid fa-xmark text-[10px]"></i>
    </p>

  </div>
</div>`   
}
   
    PrevHolder.innerHTML +=temp;
  });
 document.querySelector("#mediaType").value="media";
  removeSendingFile()
    })

}

showFilePreview()


///FILEUPLOAD
function removeSendingFile() {
   const removeFileUp=document.querySelectorAll(".removeFileUp");

   removeFileUp.forEach(ele=>{
        ele.addEventListener('click',()=>{
            ele.parentElement.parentElement.remove();
            const attName=ele.getAttribute('attName');
            FileContainer=FileContainer.filter((item)=>item['name']!==attName);

            console.log(FileContainer)
            if (FileContainer.length==0) {
                document.querySelector("#ImagePreview").classList.add("hidden")
            }
        })
   })
}


//handle Image Upload error

function handleImgErr(error) {
 console.log(error,'errro')
 const clockClass = "clock" + error['fileName'];

const clock = document.getElementsByClassName(clockClass);

const swap = `
    <div class="flex items-center justify-end gap-1 mt-1 text-[11px] text-red-500">
        <i class="fa-solid fa-circle-exclamation text-sm font-black text-red-500 drop-shadow-[0_0_5px_rgba(239,68,68,0.9)]"></i>
    </div>
`;

if (clock.length > 0) {
    clock[0].outerHTML = swap;
}else{
    const clockClass = "clock" + error['name'];

const clock = document.getElementsByClassName(clockClass);

const swap = `
    <div class="flex items-center justify-end gap-1 mt-1 text-[11px] text-red-500">
        <i class="fa-solid fa-circle-exclamation text-sm font-black text-red-500 drop-shadow-[0_0_5px_rgba(239,68,68,0.9)]"></i>
    </div>
`;
clock[0].outerHTML = swap;

}
}

//REPLY SECTION
function rep(){
const replyMess=document.querySelectorAll('.replyMess');
console.log("Thund")
replyMess.forEach((rep)=>{
    
    rep.addEventListener("click",()=>{
        console.log(rep)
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

rep()





///Handle repling message
//getting all chat to enable double click;
function trg() {
    const chatM=document.querySelectorAll('.chatM');

chatM.forEach(ind=>{
    ind.addEventListener('dblclick',()=>{

        replyName=ind.getAttribute('name');
        replyBody=ind.getAttribute("body");
        const PartId=ind.getAttribute("participantId");
        const Chatuuid=ind.dataset.chatid
        console.log(Chatuuid)

        const messageId=ind.id;
        message_id=messageId;
        participantId =PartId
        uuid=Chatuuid
        document.querySelector(".reply-name").innerHTML=replyName;
        document.querySelector(".reply-body").innerHTML=replyBody.substring(0,70);
        document.querySelector('#ReplyPreview').classList.remove('hidden');
    })
})
}

trg() 

const CancelReply=document.querySelector('#CancelReply');
CancelReply.addEventListener('click',()=>{
document.querySelector('#ReplyPreview').classList.add('hidden')
message_id='';
participantId='';
})