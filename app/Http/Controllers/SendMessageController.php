<?php

namespace App\Http\Controllers;
use App\Jobs\SendWhatsAppMessage;
use App\Models\chat\MediaDetails;
use App\Models\Chats;
use App\Models\Contacts;
use App\Models\Participant;

use \Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\agentTomessage;
use App\Services\WhatsAppGroupService;
use Illuminate\Http\Request;
use function Symfony\Component\Clock\now;

class SendMessageController extends Controller
{
    protected WhatsAppGroupService $whatsappService;

function __construct(WhatsAppGroupService $whatsappService){
        $this->whatsappService=$whatsappService;
}


   
public function sendMessage(Request $request)
{
    try {

        $messageType = $request->input('messageType');

        // IMAGE MESSAGE HANDLING
     if ($messageType === "media") {

                            $files = json_decode($request->input('file', '[]'), true);

                            if (!is_array($files) || empty($files)) {
                                return response()->json([
                                    'success' => false,
                                    'error' => ['message' => 'No image files provided']
                                ], 422);
                            }

                            return response()->stream(function () use ($files, $request) {

                                $sentCount = 0;
                                $savedCount = 0;
                                $failedCount = 0;
                                $saveFailedCount = 0;

                                
                        foreach ($files as $index => $file) {

                                    $fileName = $file['fileName'] ?? 'Image ' . ($index + 1);
                        $isLast = $index === array_key_last($files);
                        if ($isLast) {
                            $file['caption']=$request['message_text']??'';
                        }else{$file['caption']='';}
                                    try {
                                    $isReply=false;
                                     if (($request->boolean('isReply') && $request->input('messageType') !='conversation')) {
                                        $isReply=true;
                                     $chatUuid= $request->input('chatuuid');

                                     $OriginalChat=Chats::where('uuid','=',$chatUuid)->first();

                                        $file['participantJid']=$OriginalChat['participant_contact_id'];
                                        $file['remoteJid']=  $OriginalChat['group_id'];
                                        $file['fromMe']=$OriginalChat['is_from_me'];
                                        $file['quotedMessageId']=$OriginalChat['message_id'];
                                     }
                                        $result = $this->whatsappService->sendImage($file,$isReply);

                                        if (empty($result)) {

                                            $failedCount++;

                                            $item = [
                                                'event' => 'media_result',
                                                'index' => $index,
                                                'fileName' => $fileName,
                                                'success' => false,
                                                'sent' => false,
                                                'saved' => false,
                                                'messageId' => null,
                                                'url' => $file['media'] ?? null,
                                                'error' => 'WhatsApp did not return a response'
                                            ];

                                        } else {

                                            $sentCount++;

                                            try {
                                            if ($file['mediatype']=='image') {
                                              $chat = $this->handleImage($result,$request,$file);
                                            }else if($file['mediatype']=='image'){
                                                 $chat = $this->handleVideo($result,$request,$file);
                                            }else{
                                                $chat=$this->handleDocument($result, $request, $file);
                                            }

                                                $savedCount++;

                                                $item = [
                                                    'event' => 'media_result',
                                                    'mediaType'=>$file['mediatype'],
                                                    'index' => $index,
                                                    'fileName' => $fileName,
                                                    'success' => true,
                                                    'sent' => true,
                                                    'saved' => true,
                                                    'messageId' => $result['key']['id'] ?? null,
                                                    'data' => $chat,
                                                    'url' => $file['media'] ?? null,
                                                    'error' => null
                                                ];

                                            } catch (\Throwable $e) {

                                                $saveFailedCount++;

                                                $item = [
                                                    'event' => 'media_result',
                                                    'index' => $index,
                                                    'fileName' => $fileName,
                                                    'success' => false,
                                                    'sent' => true,
                                                    'saved' => false,
                                                    'messageId' => $result['key']['id'] ?? null,
                                                    'url' => $file['media'] ?? null,
                                                    'error' => 'Sent but database save failed: ' . $e->getMessage()
                                                ];
                                            }
                                        }

                                    } catch (\Throwable $e) {

                                        $failedCount++;

                                        $item = [
                                            'event' => 'media_result',
                                            'mediaType'=>$file['mediatype'],
                                            'index' => $index,
                                            'fileName' => $fileName,
                                            'success' => false,
                                            'sent' => false,
                                            'saved' => false,
                                            'messageId' => null,
                                            'url' => $file['media'] ?? null,
                                            'error' => $e->getMessage()
                                        ];
                                    }

                                            // SEND THIS IMAGE RESULT TO FRONTEND NOW
                                            echo json_encode($item) . "\n";

                                            if (ob_get_level() > 0) {
                                                ob_flush();
                                            }

                                            flush();
                                }

                                // FINAL SUMMARY EVENT
                                echo json_encode([
                                    'event' => 'completed',
                                    'success' => $failedCount === 0 && $saveFailedCount === 0,
                                    'summary' => [
                                        'total' => count($files),
                                        'sent' => $sentCount,
                                        'saved' => $savedCount,
                                        'failed' => $failedCount,
                                        'save_failed' => $saveFailedCount
                                    ]
                                ]) . "\n";

                                flush();

                            }, 200, [
                                'Content-Type' => 'application/x-ndjson',
                                'Cache-Control' => 'no-cache, no-store',
                                'X-Accel-Buffering' => 'no'
                            ]);
     }else{
        // NORMAL MESSAGE VALIDATION
        $field = $request->validate([
            'message_text' => 'required|string'
        ]);

        // REPLY MESSAGE HANDLING
        if ($request->boolean('isReply') && $messageType=='conversation') {
           $chatUuid= $request->input('chatuuid');

$OriginalChat=Chats::where('uuid','=',$chatUuid)->first();

$sentMessage = $this->whatsappService->replyToGroupMessage(
                $OriginalChat['group_id'],
                $field['message_text'],
                $OriginalChat['message_id'],
                $OriginalChat['participant_contact_id'],
                $OriginalChat['is_from_me']
            );

            if (!empty($sentMessage)) {

                Chats::create([
                    'group_id' => $sentMessage['key']['remoteJid'] ?? '',
                    'message_id' => $sentMessage['key']['id'] ?? '',
                    'quoted_message_id' => $OriginalChat['message_id'],
                    'sender_name' => 'Zyler',
                    'message_type' => $sentMessage['messageType'] ?? '',
                    'body' => $sentMessage['message']['conversation'] ?? '',
                    'is_from_me' => $sentMessage['key']['fromMe'] ?? '',
                    'source' => $sentMessage['source'] ?? '',
                    'participant_contact_id' => '2349017251972@s.whatsapp.net',
                    
                    'message_timestamp' => Carbon::createFromTimestamp(
                        $sentMessage['messageTimestamp']
                    )->toDateTimeString(),
                    'status' => 'SENT'
                ]);

                agentTomessage::create([
                    'group_id' => $sentMessage['key']['remoteJid'] ?? '',
                    'message_id' => $sentMessage['key']['id'] ?? '',
                    'agent_id' => $request->input('user_id'),
                    'replyInterval' => null
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => $sentMessage
            ], 200);
        }

        // NORMAL GROUP MESSAGE
        $sentMessage = $this->whatsappService->sendGroupMessage(
            $request->input('groupId'),
            $field['message_text']
        );

        $this->fille($sentMessage, $request);

        return response()->json([
            'success' => true,
            'data' => $sentMessage
        ], 200);

     }

    } catch (\Throwable $e) {

        \Log::error('WhatsApp Send Message Error', [
            'message' => $e->getMessage(),
            'line' => $e->getLine(),
            'file' => $e->getFile()
        ]);

        return response()->json([
            'success' => false,
            'error' => [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]
        ], 500);
    }
}


   public function fille($sentMessage,$request){
  if (count($sentMessage)!==0) {
                    Chats::create([
                        'group_id'=>$sentMessage['key']['remoteJid']??'',
                        'message_id'=>$sentMessage['key']['id']??'',
                        'sender_name'=>'Zyler',
                        'message_type'=>$sentMessage['messageType'],
                        'body'=>$sentMessage['message']['conversation'],
                        'is_from_me'=>$sentMessage['key']['fromMe']??'',
                        'source'=>$sentMessage['source'],
                        'participant_contact_id'=>'2349017251972@s.whatsapp.net',
                        'message_timestamp'=>Carbon::createFromTimestamp($sentMessage['messageTimestamp'])->toDateTimeString(),
                        'status'=>'SENT'
                   ]); 

                agentTomessage::create([
                        'group_id'=>$sentMessage['key']['remoteJid']??'',
                        'message_id'=>$sentMessage['key']['id']??'',
                        'agent_id'=>$request['user_id'],
                        'replyInterval'=>null
                ]); 
                
            } 
    }



   public function handleImage($data, $request, $file)
{
    $thumbnailBase64 = null;

    $chj = Chats::create([
        'group_id' => $data['key']['remoteJid'] ?? '',
        'message_id' => $data['key']['id'] ?? '',
        'sender_name' => 'Zyler',
        'message_type' => $data['messageType'],
        'body' => $data['message']['imageMessage']['caption'] ?? '',
        'is_from_me' => $data['key']['fromMe'] ?? '',
        'source' => $data['source'],
        'reactionTo' => null,
        'participant_contact_id' => '2349017251972@s.whatsapp.net',
        'quoted_message_id' => $data['message']['imageMessage']['contextInfo']['stanzaId'] ?? null,
        'message_timestamp' => Carbon::createFromTimestamp(
            $data['messageTimestamp']
        )->toDateTimeString(),
        'status' => 'DROP'
    ]);

    $thumbnailArray = $data['message']['imageMessage']['jpegThumbnail'] ?? [];

    if (!empty($thumbnailArray)) {
        $binaryData = pack('C*', ...$thumbnailArray);

        $thumbnailBase64 = 'data:image/jpeg;base64,' . base64_encode($binaryData);
    }

    MediaDetails::create([
        'url' => $file['media'],
        'width' => $data['message']['imageMessage']['width'] ?? '',
        'height' => $data['message']['imageMessage']['height'] ?? '',
        'fileLength' => $data['message']['imageMessage']['fileLength']['low'] ?? '',
        'mimetype' => $data['message']['imageMessage']['mimetype'] ?? '',
        'group_id' => $data['key']['remoteJid'] ?? '',
        'message_id' => $data['key']['id'] ?? '',
        'type' => $data['messageType'],
        'thumbnailBase64' => $thumbnailBase64
    ]);

    return $chj;
}


   public function handleVideo($data, $request, $file)
{
    $thumbnailBase64 = null;

    $chj = Chats::create([
        'group_id' => $data['key']['remoteJid'] ?? '',
        'message_id' => $data['key']['id'] ?? '',
        'sender_name' => 'Zyler',
        'message_type' => $data['messageType'],
        'body' => $data['message']['videoMessage']['caption'] ?? '',
        'is_from_me' => $data['key']['fromMe'] ?? '',
        'source' => $data['source'],
        'reactionTo' => null,
        'participant_contact_id' => '2349017251972@s.whatsapp.net',
        'quoted_message_id' => $data['message']['videoMessage']['contextInfo']['stanzaId'] ?? null,
        'message_timestamp' => Carbon::createFromTimestamp(
            $data['messageTimestamp']
        )->toDateTimeString(),
        'status' => 'DROP'
    ]);

    $thumbnailArray = $data['message']['videoMessage']['jpegThumbnail'] ?? [];

    if (!empty($thumbnailArray)) {
        $binaryData = pack('C*', ...$thumbnailArray);

        $thumbnailBase64 = 'data:image/jpeg;base64,' . base64_encode($binaryData);
    }

    MediaDetails::create([
        'url' => $file['media'],
        'width' => $data['message']['videoMessage']['width'] ?? '',
        'height' => $data['message']['videoMessage']['height'] ?? '',
        'fileLength' => $data['message']['videoMessage']['fileLength']['low'] ?? '',
        'mimetype' => $data['message']['videoMessage']['mimetype'] ?? '',
        'group_id' => $data['key']['remoteJid'] ?? '',
        'message_id' => $data['key']['id'] ?? '',
        'type' => $data['messageType'],
        'seconds'=>$data['message']['videoMessage']['seconds'],
        'thumbnailBase64' => $thumbnailBase64
    ]);

    return $chj;
}

   public function handleDocument($data, $request, $file)
{
    

    $chj = Chats::create([
        'group_id' => $data['key']['remoteJid'] ?? '',
        'message_id' => $data['key']['id'] ?? '',
        'sender_name' => 'Zyler',
        'message_type' => $data['messageType'],
        'body' => $data['message']['documentMessage']['caption'] ?? '',
        'is_from_me' => $data['key']['fromMe'] ?? '',
        'source' => $data['source'],
        'reactionTo' => null,
        'participant_contact_id' => '2349017251972@s.whatsapp.net',
        'quoted_message_id' => $data['message']['documentMessage']['contextInfo']['stanzaId'] ?? null,
        'message_timestamp' => Carbon::createFromTimestamp(
            $data['messageTimestamp']
        )->toDateTimeString(),
        'status' => 'DROP'
    ]);

    $thumbnailArray = $data['message']['documentMessage']['jpegThumbnail'] ?? [];


    MediaDetails::create([
        'url' => $file['media'],
        'width' => $data['message']['documentMessage']['width'] ?? '',
        'height' => $data['message']['documentMessage']['height'] ?? '',
        'fileLength' => $data['message']['documentMessage']['fileLength']['low'] ?? '',
        'mimetype' => $data['message']['documentMessage']['mimetype'] ?? '',
        'group_id' => $data['key']['remoteJid'] ?? '',
        'message_id' => $data['key']['id'] ?? '',
        'type' => $data['messageType'],
        'pageCount' => $data['message']['documentMessage']['pageCount'] ?? 1,
        'documentName' => $data['message']['documentMessage']['fileName'] ?? 'document',
    ]);

    return $chj;
}



}
