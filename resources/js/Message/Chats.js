
let currentAudio = null;
let currentButton = null;

let audioContext = null;
let analyser = null;
let animationFrame = null;

function setIcon(button, isPlaying) {
    button.innerHTML = isPlaying
        ? '<i class="fa-solid fa-pause text-sm"></i>'
        : '<i class="fa-solid fa-play text-sm"></i>';
}

function stopWaveform() {
    cancelAnimationFrame(animationFrame);
    animationFrame = null;
}

function resetWaveform(parentDiv) {
    const bars = parentDiv.querySelectorAll(".freqHolder span");

    bars.forEach(bar => {
        bar.style.height = "";
        bar.style.backgroundColor = "";
    });
}

function HandleFreq(parentDiv) {
    stopWaveform();

    const freqHolder = parentDiv.querySelector(".freqHolder");
    if (!freqHolder || !analyser) return;

    const bars = freqHolder.children;
    const dataArray = new Uint8Array(analyser.frequencyBinCount);

    function animate() {
        analyser.getByteFrequencyData(dataArray);

        Array.from(bars).forEach((bar, index) => {
            const dataIndex = Math.floor(
                index * dataArray.length / bars.length
            );

            const value = dataArray[dataIndex];

            const height = Math.max(4, (value / 255) * 30);

            bar.style.height = `${height}px`;
            bar.style.backgroundColor =
                value > 20 ? "#f97316" : "#737373";
        });

        animationFrame = requestAnimationFrame(animate);
    }

    animate();
}



function formatTime(seconds) {
    const minutes = Math.floor(seconds / 60);
    const secs = Math.floor(seconds % 60);

    return `${minutes}:${String(secs).padStart(2, '0')}`;
}



export default async function VoiceNote(button) {

    const parentDiv = button.parentElement;

    // Same voice note: pause or resume
    if (currentAudio && currentButton === button) {
        if (currentAudio.paused) {
            try {
                await audioContext.resume();
                await currentAudio.play();
            } catch (error) {
                console.error("Audio playback failed:", error);
            }
        } else {
            currentAudio.pause();
        }

        return;
    }

    // Stop the previous voice note
    if (currentAudio) {
        const oldParent = currentButton.parentElement;

        currentAudio.pause();
        currentAudio.currentTime = 0;

        setIcon(currentButton, false);
        stopWaveform();
        resetWaveform(oldParent);

        const oldSpeaker = oldParent.querySelector(".VnSpeaker");

        if (oldSpeaker) {
            oldSpeaker.innerHTML =
                '<i class="fa-solid fa-volume-xmark text-orange-400"></i>';
        }

        const oldTimer = oldParent.querySelector(".timer");

        if (oldTimer) {
            oldTimer.textContent = "0:00";
        }
    }

    // Create audio with CORS enabled BEFORE setting the URL
    const audio = new Audio();

    audio.crossOrigin = "anonymous";
    audio.preload = "metadata";
    audio.src = button.dataset.audio;

    // Create audio context only once
    if (!audioContext) {
        audioContext = new AudioContext();
    }

    // Create audio source and analyser
    const source = audioContext.createMediaElementSource(audio);

    analyser = audioContext.createAnalyser();
    analyser.fftSize = 256;

    source.connect(analyser);
    analyser.connect(audioContext.destination);

    currentAudio = audio;
    currentButton = button;

    const speaker = parentDiv.querySelector(".VnSpeaker");

    audio.addEventListener("play", async () => {
        setIcon(button, true);

        if (audioContext.state === "suspended") {
            await audioContext.resume();
        }

        HandleFreq(parentDiv);

        if (speaker) {
            speaker.innerHTML =
                '<i class="fa-solid fa-volume-high text-xs text-orange-400"></i>';
        }
    });

    audio.addEventListener("timeupdate", () => {
        const timer = parentDiv.querySelector(".timer");

        if (timer) {
            timer.textContent = formatTime(audio.currentTime);
        }
    });

    audio.addEventListener("pause", () => {
        setIcon(button, false);
        stopWaveform();

        if (speaker) {
            speaker.innerHTML =
                '<i class="fa-solid fa-volume-xmark text-orange-400"></i>';
        }
    });

    audio.addEventListener("ended", () => {
        setIcon(button, false);

        stopWaveform();
        resetWaveform(parentDiv);

        const timer = parentDiv.querySelector(".timer");

        if (timer) {
            timer.textContent = formatTime(audio.duration);
        }

        if (speaker) {
            speaker.innerHTML =
                '<i class="fa-solid fa-volume-xmark text-neutral-400"></i>';
        }

        if (currentAudio === audio) {
            currentAudio = null;
            currentButton = null;
        }
    });

    audio.addEventListener("error", () => {
        console.error("Audio loading error:", audio.error);
    });

    try {
        await audioContext.resume();
        await audio.play();
    } catch (error) {
        console.error("Audio playback failed:", error);
    }
}



///getting downloadvideo from backend

export async function DownloadVideo(btn,messageId,messageType) {
    console.log(messageType,messageId)

                                const loader = document.createElement('i');
                                loader.className = 'fa-solid fa-spinner fa-spin text-orange-400 text-sm';
                                const downlVidBtn=".downlVidBtn"+messageId;
                                console.log(document.querySelector(downlVidBtn))
                                document.querySelector(downlVidBtn).querySelector("span").replaceChildren(loader)

                                const formData=new FormData();
                                formData.append('id',messageId);
                                formData.append('type',messageType);
                              

                                try {
                                     const response= await fetch("/api/message/getBase64File",{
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
                                const realVidDis=".realVidDis"+messageId
                                document.querySelector(realVidDis).dataset.video = data.src;
                                 const downlVidBtn=".downlVidBtn"+messageId;
                                 const playIcon=document.createElement('i');
                                 playIcon.className="fa-solid fa-play text-white text-xl ml-1"
                                document.querySelector(downlVidBtn).querySelector("span").replaceChildren(playIcon)
                          }else{
                            console.log(data,'error else')
                              document.querySelector(".topErr").classList.remove('hidden');
                                document.querySelector(".pageError").innerHTML=data['message']
                                setTimeout(() => {
                                     document.querySelector(".topErr").classList.add('hidden');
                                document.querySelector(".pageError").innerHTML=''
                                }, 4500); 

                                 const i = document.createElement('i');
                                i.className = 'fa-solid fa-download text-lg text-orange-400';
                                const downlVidBtn=".downlVidBtn"+messageId;
                                document.querySelector(downlVidBtn).querySelector("span").replaceChildren(i)
                          }

                                } catch (error) {
                                      console.log(error,'error catch')
                              document.querySelector(".topErr").classList.remove('hidden');
                                document.querySelector(".pageError").innerHTML="Something Went Wrong! Failed to Download Video Please Try Again"
                                setTimeout(() => {
                                     document.querySelector(".topErr").classList.add('hidden');
                                document.querySelector(".pageError").innerHTML=''
                                }, 4500); 

                                 const i = document.createElement('i');
                                i.className = 'fa-solid fa-download text-lg text-orange-400';
                                const downlVidBtn=".downlVidBtn"+messageId;
                                document.querySelector(downlVidBtn).querySelector("span").replaceChildren(i)
                                }

}



let activeVideo = null;

export async function PlayVideo(element) {

    const videoUrl = element.dataset.video;
    const surface = element.querySelector('.videoSurface');
    const thumbnail = element.querySelector('.thumbnailOverlay');

        if (videoUrl.length !==0) {
               // If this video is already playing, pause it
    if (activeVideo && activeVideo.element === element) {

        if (!activeVideo.video.paused) {
            activeVideo.video.pause();
            return;
        }

        activeVideo.video.play();
        return;
    }

    // Pause previous video
    if (activeVideo) {
        activeVideo.video.pause();
        activeVideo.video.currentTime = 0;
        activeVideo.element.querySelector('.videoSurface').innerHTML = '';
        activeVideo.element.querySelector('.thumbnailOverlay').style.display = '';
    }

    // Create video element
    const video = document.createElement('video');

    video.src = videoUrl;
    video.controls = true;
    video.autoplay = true;
    video.playsInline = true;
    video.style.width="100%"
    video.style.height="250px"
    surface.appendChild(video);

    console.log(surface)
    // Hide thumbnail when video starts playing
    video.addEventListener('playing', () => {
        thumbnail.style.display = 'none';
        surface.classList.remove("absolute")
    });

    // Show thumbnail again when video ends
    video.addEventListener('ended', () => {
        thumbnail.style.display = '';
        surface.classList.add("absolute")
    });

    video.addEventListener('error', () => {
        thumbnail.style.display = '';
        console.error('Unable to load video:', videoUrl);
        surface.classList.add("absolute")
    });

    activeVideo = {
        element: element,
        video: video
    };

    video.play().catch(error => {
        console.error('Video playback failed:', error);
        surface.classList.add("absolute")
    });
        } else {
            const messageId=element.id;
            console.log("1234",messageId)
            DownloadVideo(element,messageId,"videoMessage") 
        }
}





export async function DownloadDocument(btn,messageId,messageType) {
    console.log(messageId,messageType)

        const loader = document.createElement('i');
        loader.className = 'fa-solid fa-spinner fa-spin text-orange-400 text-sm';
        const downlVidBtn=".downlVidBtn"+messageId;
        
        document.querySelector(downlVidBtn).replaceChildren(loader)

        const formData=new FormData();
        formData.append('id',messageId);
        formData.append('type',messageType);

   try {
                                     const response= await fetch("/api/message/getBase64File",{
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
             const downlVidBtn=".holdTHG"+messageId;
            
           
            
             const temp=` <button class="w-9 h-9 shrink-0 flex items-center justify-center rounded-full bg-white/5 border border-white/10 text-orange-400 hover:bg-orange-600 hover:text-white transition downlVidBtn{{$chat['message_id']}}"><a href="${data.src}" target="_blank" rel="noopener noreferrer">  <i class="fa-solid fa-eye"></i>  </a> </button> `
             document.querySelector(downlVidBtn).innerHTML=temp
        }else{
                            console.log(data,'error else')
                              document.querySelector(".topErr").classList.remove('hidden');
                                document.querySelector(".pageError").innerHTML=data['message']
                                setTimeout(() => {
                                     document.querySelector(".topErr").classList.add('hidden');
                                document.querySelector(".pageError").innerHTML=''
                                }, 4500); 

                                 const i = document.createElement('i');
                                i.className = 'fa-solid fa-download text-lg text-orange-400';
                                const downlVidBtn=".downlVidBtn"+messageId;
                                document.querySelector(downlVidBtn).replaceChildren(i)
                          }
        

                      } catch (error) {
                                      console.log(error,'error catch')
                              document.querySelector(".topErr").classList.remove('hidden');
                                document.querySelector(".pageError").innerHTML="Something Went Wrong! Failed to Download Video Please Try Again"
                                setTimeout(() => {
                                     document.querySelector(".topErr").classList.add('hidden');
                                document.querySelector(".pageError").innerHTML=''
                                }, 4500); 

                                 const i = document.createElement('i');
                                i.className = 'fa-solid fa-download text-lg text-orange-400';
                                const downlVidBtn=".downlVidBtn"+messageId;
                                document.querySelector(downlVidBtn).replaceChildren(i)
                                }
}


export async function GetImage(messageId,messageType){
    console.log(messageType,messageId)

     const loader = document.createElement('span');
                                loader.className = 'w-4 h-4 border-2 border-white/40 border-t-white rounded-full animate-spin';
                                const ImageDownload=".ImageDownload"+messageId;
                                document.querySelector(ImageDownload).replaceChildren(loader)

        const formData=new FormData();
        formData.append('id',messageId);
        formData.append('type',messageType);

        try {
             const response= await fetch("/api/message/getBase64File",{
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
                                const thugIMG="#thugIMG"+messageId;
                                document.querySelector(thugIMG).src=data.src
                                const ImageDownload=".ImageDownload"+messageId;
                                document.querySelector(ImageDownload).remove();

                            }else{

                                console.log(data,'error')

                                  document.querySelector(".topErr").classList.remove('hidden');
                                document.querySelector(".pageError").innerHTML=data['message']
                                setTimeout(() => {
                                     document.querySelector(".topErr").classList.add('hidden');
                                document.querySelector(".pageError").innerHTML=''
                                }, 4500); 

                                const i = document.createElement('i');
                                i.className = 'fa-solid fa-download text-xs';
                                
                                const ImageDownload=".ImageDownload"+messageId;
                                document.querySelector(ImageDownload).replaceChildren(i)
                            }
        } catch (error) {
              document.querySelector(".topErr").classList.remove('hidden');
                                document.querySelector(".pageError").innerHTML=data['message']
                                setTimeout(() => {
                                     document.querySelector(".topErr").classList.add('hidden');
                                document.querySelector(".pageError").innerHTML=''
                                }, 4500); 
const i = document.createElement('i');
                                i.className = 'fa-solid fa-download text-xs';
                                
                                const ImageDownload=".ImageDownload"+messageId;
                                document.querySelector(ImageDownload).replaceChildren(i)
                                console.log(data,'CatchErr')
        }

} 
