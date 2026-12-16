<?php

namespace App\Jobs;

use App\Events\HookEvent;
use App\Models\chat\MediaDetails;
use App\Models\chat\Reaction;
use App\Models\Chats;
use Log;
use App\Models\Contacts;
use App\Models\Participant;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class processIncomingMessage implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $timeout = 90;
    public int $backoff = 5;
    /**
     * Create a new job instance.
     */
    public function __construct(public array $payload)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
         try {
       
        $messType=$this->payload['messageType'];
        Log::info($this->payload['messageType']);
        switch ($messType) {
            case 'conversation':
                $this->handleConversation($this->payload);
                break;
            
            case 'reactionMessage':
                $this->handleReaction($this->payload); 
                break; 
                
            case 'imageMessage':
                $this->handleImage($this->payload); 
                break; 

            case "audioMessage":
                    $this->handleVoiceNote($this->payload);
                    break;
            case "videoMessage":
                    $this->handleVideoMessage($this->payload);
                    break;
             case "documentMessage":
                    $this->handledocumentMessage($this->payload);
                    break;
            default:
                # code...
                break;
        }
            
           } catch (\Throwable $th) {
            throw $th;
           } 

          /* logger()->info('Processing WhatsApp webhook', [
            'payload' => ""
        ]); */
    }



    public function handleConversation($data){
        
          if (count($data) !==0) {
          
        $chj=null;
        if(array_key_exists('conversation',$data['message'])){
            
                if ($data['key']['fromMe']) {
                   $chj= Chats::create([
                        'group_id'=>$data['key']['remoteJid']??'',
                        'message_id'=>$data['key']['id']??'',
                        'sender_name'=>'Zyler',
                        'message_type'=>$data['messageType'],
                        'body'=>$data['message']['conversation'],
                        'is_from_me'=>$data['key']['fromMe']??'',
                        'source'=>$data['source'],
                        'reactionTo'=>null,
                        'participant_contact_id'=>'2349017251972@s.whatsapp.net',
                        'quoted_message_id' => $data['contextInfo']['stanzaId'] ?? null,                        'message_timestamp'=>Carbon::createFromTimestamp($data['messageTimestamp'])->toDateTimeString(),
                        'status'=>'DROP'
                   ]); 
                }else{
                    $pName='';
                    if (array_key_exists('participantAlt',$data['key'])) {
                          $part=Participant::where('phoneNumber',$data['key']['participantAlt'])->get();
                    if (count($part)==0) {
                          Participant::create([
                    'isAdmin'=>'true',
                    'phoneNumber'=>$data['key']['participantAlt'],
                    'participant_id'=>$data['key']['participant'],
                    'group_id'=>$data['key']['remoteJid']
                    ]);
                    }
                    $contact=Contacts::where('contact_id',$data['key']['participantAlt'])->get();
                    if (count($contact)!==0) {
                        if (strlen($contact[0]['name'])!==0) {
                          $pName=$contact[0]['name'];
                        }else{$pName=$data['pushName'];}
                       
                    }
                    }
                  
                     $chj=Chats::create([
                        'group_id'=>$data['key']['remoteJid']??'',
                        'message_id'=>$data['key']['id']??'',
                        'sender_name'=>$pName,
                        'message_type'=>$data['messageType'],
                        'body'=>$data['message']['conversation'],
                        'is_from_me'=>$data['key']['fromMe']??'',
                        'source'=>$data['source']??'',
                         'reactionTo'=>null,
                        'participant_contact_id'=>$data['key']['participantAlt']??'',
                        'quoted_message_id' => $data['contextInfo']['stanzaId'] ?? null,                        'message_timestamp'=>Carbon::createFromTimestamp($data['messageTimestamp'])->toDateTimeString(),
                        'status'=>'DROP'
                   ]); 

                }

        }
                   
                    if ($chj !== null) {
                    
                    
                  $lastId= $chj->id;
                  $recent=Chats::where('id',$lastId)->first();
                 
                   event(new HookEvent($recent));
                   Log::info("rock");
                   Log::info($chj);
                }else{
                Log::info("Give ut");    
                Log::info($chj);
                }
                
                } 
}


public function handleReaction($data){
 
if (count($data) !==0) {
$chj=null;

                    if ($data['key']['fromMe']) {
                         $chj=Reaction::updateOrCreate(['reaction_id'=>$data['key']['id'],'group_id'=>$data['key']['remoteJid'],'participant_contact_id'=>'2349017251972@s.whatsapp.net'],
            [
                       'group_id'=>$data['key']['remoteJid']??'',
                        'reaction_id'=>$data['key']['id']??'',

                        'body'=>$data['message']['reactionMessage']['text'],
                        'is_from_me'=>$data['key']['fromMe']??'',
                       
                        'reactionTo'=>$data['message']['reactionMessage']['key']['id'],
                        'participant_contact_id'=>'2349017251972@s.whatsapp.net',
                        'message_type'=>$data['messageType'],
                        'message_timestamp'=>Carbon::createFromTimestamp($data['messageTimestamp'])->toDateTimeString(),
                        
                        'status'=>'DROP'
            ]);
                    }else{
            $chj=Reaction::updateOrCreate(['group_id'=>$data['key']['remoteJid'],'participant_contact_id'=>$data['key']['participantAlt']],
            [
                       'group_id'=>$data['key']['remoteJid']??'',
                        'reaction_id'=>$data['key']['id']??'',

                        'body'=>$data['message']['reactionMessage']['text']??NULL,
                        'is_from_me'=>$data['key']['fromMe']??'',
                       
                        'reactionTo'=>$data['message']['reactionMessage']['key']['id'],
                        'participant_contact_id'=>$data['key']['participantAlt'],
                         'message_type'=>$data['messageType'],
                        'message_timestamp'=>Carbon::createFromTimestamp($data['messageTimestamp'])->toDateTimeString(),
                        
                        'status'=>'DROP'
            ]);
                    }

                  if ($chj !== null) {  
                  $lastId= $chj->id;
                  $recent=Reaction::where('id',$lastId)->get();
                  Log::info($recent);
                  event(new HookEvent($recent));

                }else{}

                

}

 
  }


public function handleImage($data){
    
    if (count($data) !==0) {
        $chj=null;
     
            
                if ($data['key']['fromMe']) {
                   $chj= Chats::create([
                        'group_id'=>$data['key']['remoteJid']??'',
                        'message_id'=>$data['key']['id']??'',
                        'sender_name'=>'Zyler',
                        'message_type'=>$data['messageType'],
                        'body'=>$data['message']['imageMessage']['caption']??'',
                        'is_from_me'=>$data['key']['fromMe']??'',
                        'source'=>$data['source'],
                        'reactionTo'=>null,
                        'participant_contact_id'=>'2349017251972@s.whatsapp.net',
                        'quoted_message_id' => $data['contextInfo']['stanzaId'] ?? null,                        'message_timestamp'=>Carbon::createFromTimestamp($data['messageTimestamp'])->toDateTimeString(),
                        'status'=>'DROP'
                   ]); 
                }else{
                    $pName='';
                    if (array_key_exists('participantAlt',$data['key'])) {
                          $part=Participant::where('phoneNumber',$data['key']['participantAlt'])->get();
                    if (count($part)==0) {
                          Participant::create([
                    'isAdmin'=>'true',
                    'phoneNumber'=>$data['key']['participantAlt'],
                    'participant_id'=>$data['key']['participant'],
                    'group_id'=>$data['key']['remoteJid']
                    ]);
                    }
                    $contact=Contacts::where('contact_id',$data['key']['participantAlt'])->get();
                    if (count($contact)!==0) {
                        if (strlen($contact[0]['name'])!==0) {
                          $pName=$contact[0]['name'];
                        }else{$pName=$data['pushName'];}
                       
                    }
                    }
                  
                     $chj=Chats::create([
                        'group_id'=>$data['key']['remoteJid']??'',
                        'message_id'=>$data['key']['id']??'',
                        'sender_name'=>$pName,
                        'message_type'=>$data['messageType'],
                        'body'=>$data['message']['imageMessage']['caption']??'',
                        'is_from_me'=>$data['key']['fromMe']??'',
                        'source'=>$data['source']??'',
                         'reactionTo'=>null,
                        'participant_contact_id'=>$data['key']['participantAlt']??'',
                        'quoted_message_id' => $data['contextInfo']['stanzaId'] ?? null,                        'message_timestamp'=>Carbon::createFromTimestamp($data['messageTimestamp'])->toDateTimeString(),
                        'status'=>'DROP'
                   ]); 

                
        }
                   
                    if ($chj !== null) {
                    // 1. Extract the thumbnail array from your webhook payload
$thumbnailArray = $data['message']['imageMessage']['jpegThumbnail'] ?? [];

if (!empty($thumbnailArray)) {
    // 2. Pack the array integers into a binary string
    $binaryData = pack('C*', ...$thumbnailArray);

    // 3. Convert to a Base64 data URI string
    $thumbnailBase64 = 'data:image/jpeg;base64,' . base64_encode($binaryData);
}

                  $med= MediaDetails::create([
                    'base64'=>'',//$data['message']['base64']??,
                   'width'=>$data['message']['imageMessage']['width']??'',
                   'height'=>$data['message']['imageMessage']['height']??'',
                   'fileLength'=>$data['message']['imageMessage']['fileLength']['low']??'',
                   'mimetype'=>$data['message']['imageMessage']['mimetype']??'',
                   'group_id'=>$data['key']['remoteJid']??'',
                   'message_id'=>$data['key']['id']??'',
                   'type'=>$data['messageType'],
                   'thumbnailBase64'=>$thumbnailBase64
                   ]);
                    
                  $lastId= $chj->id;
                  $recent=Chats::where('id',$lastId)->first();
                 $lastMedId=$med->id;
                 $Media=MediaDetails::where('id',$lastMedId)->value('thumbnailBase64');

                 $recent->media = $Media;
                  event(new HookEvent($recent));

                   
    Log::info($recent);
    Log::info($data);
                }else{Log::info($chj);}
                
                }  


                }



                public function handleVoiceNote($data){
    
    if (count($data) !==0) {
        $chj=null;
     
            
                if ($data['key']['fromMe']) {
                   $chj= Chats::create([
                        'group_id'=>$data['key']['remoteJid']??'',
                        'message_id'=>$data['key']['id']??'',
                        'sender_name'=>'Zyler',
                        'message_type'=>$data['messageType'],
                        'body'=>$data['message']['audioMessage']['caption']??'',
                        'is_from_me'=>$data['key']['fromMe']??'',
                        'source'=>$data['source'],
                        'reactionTo'=>null,
                        'participant_contact_id'=>'2349017251972@s.whatsapp.net',
                        'quoted_message_id' => $data['contextInfo']['stanzaId'] ?? null,                        'message_timestamp'=>Carbon::createFromTimestamp($data['messageTimestamp'])->toDateTimeString(),
                        'status'=>'DROP'
                   ]); 
                }else{
                    $pName='';
                    if (array_key_exists('participantAlt',$data['key'])) {
                          $part=Participant::where('phoneNumber',$data['key']['participantAlt'])->get();
                    if (count($part)==0) {
                          Participant::create([
                    'isAdmin'=>'true',
                    'phoneNumber'=>$data['key']['participantAlt'],
                    'participant_id'=>$data['key']['participant'],
                    'group_id'=>$data['key']['remoteJid']
                    ]);
                    }
                    $contact=Contacts::where('contact_id',$data['key']['participantAlt'])->get();
                    if (count($contact)!==0) {
                        if (strlen($contact[0]['name'])!==0) {
                          $pName=$contact[0]['name'];
                        }else{$pName=$data['pushName'];}
                       
                    }
                    }
                  
                     $chj=Chats::create([
                        'group_id'=>$data['key']['remoteJid']??'',
                        'message_id'=>$data['key']['id']??'',
                        'sender_name'=>$pName,
                        'message_type'=>$data['messageType'],
                        'body'=>$data['message']['audioMessage']['caption']??'',
                        'is_from_me'=>$data['key']['fromMe']??'',
                        'source'=>$data['source']??'',
                         'reactionTo'=>null,
                        'participant_contact_id'=>$data['key']['participantAlt']??'',
                        'quoted_message_id' => $data['contextInfo']['stanzaId'] ?? null,                        'message_timestamp'=>Carbon::createFromTimestamp($data['messageTimestamp'])->toDateTimeString(),
                        'status'=>'DROP'
                   ]); 

                
        }
                   
                    if ($chj !== null) {

                  $med= MediaDetails::create([
                    'base64'=>'',//$data['message']['base64']??
//'waveform'=>$data['message']['audioMessage']['waveform']??'',
                   'fileLength'=>$data['message']['audioMessage']['fileLength']['low']??'',
                   'mimetype'=>$data['message']['audioMessage']['mimetype']??'',
                   'group_id'=>$data['key']['remoteJid']??'',
                   'message_id'=>$data['key']['id']??'',
                   'type'=>$data['messageType'],
                   'seconds'=>$data['message']['audioMessage']['seconds']
                   ]);
                    
                  $lastId= $chj->id;
                  $recent=Chats::where('id',$lastId)->first();
                 $lastMedId=$med->id;
                 $Media=MediaDetails::where('id',$lastMedId)->value('seconds');

                 $recent->media = $Media;
                  event(new HookEvent($recent));

                   
    Log::info($recent);
    Log::info($data);
                }else{Log::info($chj);}
                
                }  


                }


                public function handleVideoMessage($data){
    
    if (count($data) !==0) {
        $chj=null;
     
            
                if ($data['key']['fromMe']) {
                   $chj= Chats::create([
                        'group_id'=>$data['key']['remoteJid']??'',
                        'message_id'=>$data['key']['id']??'',
                        'sender_name'=>'Zyler',
                        'message_type'=>$data['messageType'],
                        'body'=>$data['message']['videoMessage']['caption']??'',
                        'is_from_me'=>$data['key']['fromMe']??'',
                        'source'=>$data['source'],
                        'reactionTo'=>null,
                        'participant_contact_id'=>'2349017251972@s.whatsapp.net',
                        'quoted_message_id' => $data['contextInfo']['stanzaId'] ?? null,                        'message_timestamp'=>Carbon::createFromTimestamp($data['messageTimestamp'])->toDateTimeString(),
                        'status'=>'DROP'
                   ]); 
                }else{
                    $pName='';
                    if (array_key_exists('participantAlt',$data['key'])) {
                          $part=Participant::where('phoneNumber',$data['key']['participantAlt'])->get();
                    if (count($part)==0) {
                          Participant::create([
                    'isAdmin'=>'true',
                    'phoneNumber'=>$data['key']['participantAlt'],
                    'participant_id'=>$data['key']['participant'],
                    'group_id'=>$data['key']['remoteJid']
                    ]);
                    }
                    $contact=Contacts::where('contact_id',$data['key']['participantAlt'])->get();
                    if (count($contact)!==0) {
                        if (strlen($contact[0]['name'])!==0) {
                          $pName=$contact[0]['name'];
                        }else{$pName=$data['pushName'];}
                       
                    }
                    }
                  
                     $chj=Chats::create([
                        'group_id'=>$data['key']['remoteJid']??'',
                        'message_id'=>$data['key']['id']??'',
                        'sender_name'=>$pName,
                        'message_type'=>$data['messageType'],
                        'body'=>$data['message']['videoMessage']['caption']??'',
                        'is_from_me'=>$data['key']['fromMe']??'',
                        'source'=>$data['source']??'',
                         'reactionTo'=>null,
                        'participant_contact_id'=>$data['key']['participantAlt']??'',
                        'quoted_message_id' => $data['contextInfo']['stanzaId'] ?? null,                        'message_timestamp'=>Carbon::createFromTimestamp($data['messageTimestamp'])->toDateTimeString(),
                        'status'=>'DROP'
                   ]); 

                
        }
                   
                    if ($chj !== null) {
$thumbnailRaw = $data['message']['videoMessage']['jpegThumbnail'] ?? null;
$thumbnailBase64 = null;

if (is_array($thumbnailRaw) && !empty($thumbnailRaw)) {
    // Ensure numeric values and clean 0..N keys
    $bytes = array_map('intval', array_values($thumbnailRaw));
    $binaryData = pack('C*', ...$bytes);
    $thumbnailBase64 = 'data:image/jpeg;base64,' . base64_encode($binaryData);
}
                  $med= MediaDetails::create([
                    'url'=>'',

                   'fileLength'=>$data['message']['videoMessage']['fileLength']['low']??'',
                   'mimetype'=>$data['message']['videoMessage']['mimetype']??'',
                   'group_id'=>$data['key']['remoteJid']??'',
                   'message_id'=>$data['key']['id']??'',
                   'type'=>$data['messageType'],
                   'seconds'=>$data['message']['videoMessage']['seconds'],
                   'thumbnailBase64'=>$thumbnailBase64,
                   ]);
                    
                  $lastId= $chj->id;
                  $recent=Chats::where('id',$lastId)->first();
                 $lastMedId=$med->id;
                 $Media=MediaDetails::where('id',$lastMedId)->first();

                 $recent->media = $Media;
                  event(new HookEvent($recent));

                   
    Log::info($recent);
    Log::info($data);
                }else{Log::info($chj);}
                
                }  


                }

                public function handledocumentMessage($data)
{
    if (empty($data)) {
        return;
    }

    $chj = null;

    try {

        $key = $data['key'] ?? [];
        $message = $data['message'] ?? [];
        $document = $message['documentMessage'] ?? [];

        $fromMe = $key['fromMe'] ?? false;
        $groupId = $key['remoteJid'] ?? '';
        $messageId = $key['id'] ?? '';

        // Convert file size from bytes to MB
        $fileLength = $document['fileLength']['low']
            ?? $document['fileLength']
            ?? 0;

        $size = round(((float) $fileLength / 1048576), 2);

        // Get message timestamp
        $timestamp = Carbon::createFromTimestamp(
            $data['messageTimestamp'] ?? time()
        )->toDateTimeString();

        // Get quoted message ID
        $quotedMessageId = $document['contextInfo']['stanzaId']
            ?? $message['extendedTextMessage']['contextInfo']['stanzaId']
            ?? null;

        // Handle sender information
        if ($fromMe) {

            $senderName = 'Zyler';
            $participantContactId = '2349017251972@s.whatsapp.net';

        } else {

            $senderName = $data['pushName'] ?? 'Unknown';

            $participantContactId = $key['participantAlt'] ?? '';

            if (!empty($participantContactId)) {

                // Check if participant already exists
                $part = Participant::where(
                    'phoneNumber',
                    $participantContactId
                )->first();

                if (!$part) {

                    Participant::create([
                        'isAdmin' => 'true',
                        'phoneNumber' => $participantContactId,
                        'participant_id' => $key['participant'] ?? '',
                        'group_id' => $groupId
                    ]);

                }

                // Get contact name
                $contact = Contacts::where(
                    'contact_id',
                    $participantContactId
                )->first();

                if ($contact && !empty($contact->name)) {
                    $senderName = $contact->name;
                }
            }
        }

        // Create chat record
        $chj = Chats::create([

            'group_id' => $groupId,

            'message_id' => $messageId,

            'sender_name' => $senderName,

            'message_type' => $data['messageType'] ?? 'documentMessage',

            'body' => $document['caption'] ?? '',

            'is_from_me' => $fromMe,

            'source' => $data['source'] ?? '',

            'reactionTo' => null,

            'participant_contact_id' => $participantContactId,

            'quoted_message_id' => $quotedMessageId,

            'message_timestamp' => $timestamp,

            'status' => 'DROP'

        ]);

        if ($chj) {

            // Save document media details
            $med = MediaDetails::create([

                'base64' => '',

                'width' => $document['width'] ?? '',

                'height' => $document['height'] ?? '',

                'fileLength' => $size,

                'mimetype' => $document['mimetype'] ?? '',

                'group_id' => $groupId,

                'message_id' => $messageId,

                'type' => $data['messageType'] ?? 'documentMessage',

                'pageCount' => $document['pageCount'] ?? 1,

                'documentName' => $document['fileName'] ?? 'document',

                'thumbnailBase64' => ''

            ]);

            // Retrieve recent chat
            $recent = Chats::where('id', $chj->id)->first();

            // Attach media details
            $recent->media = MediaDetails::where(
                'id',
                $med->id
            )->get();

            // Broadcast event
            event(new HookEvent($recent));

            // Log records
            Log::info('Document message handled successfully', [
                'message_id' => $messageId,
                'group_id' => $groupId,
                'document_name' => $document['fileName'] ?? '',
                'file_size_mb' => $size
            ]);

        }

    } catch (\Throwable $e) {

        Log::error('Document message handling failed', [
            'error' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile(),
            'message_id' => $data['key']['id'] ?? null
        ]);

    }
}

}
