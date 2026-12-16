<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class WhatsAppGroupService
{
    protected string $baseUrl;
    protected string $apiKey;
    protected string $instanceName;

    public function __construct()
    {
        $this->baseUrl = config('services.whatsapp.url');
        $this->apiKey = config('services.whatsapp.key');
        $this->instanceName = config('services.whatsapp.instance');
    }

    public function fetchAllGroups(): array
    {
        try {
            $response = Http::timeout(80)->withHeaders([
                'apikey' => $this->apiKey,
            ])->get("{$this->baseUrl}/group/fetchAllGroups/{$this->instanceName}?getParticipants=false");
            Log::info($response);
            if ($response->successful()) {
                return $response->json();
            }
        } catch (\Exception $e) {
            Log::error('Failed to fetch groups: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * Fetch message history for a specific group JID on demand.
     * 
     * @param string $remoteJid
     * @return array
     */
    public function getGroupMessages(string $remoteJid): array
    {
        try {
            $response = Http::timeout(120)->withHeaders([
                'apikey' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/chat/findMessages/{$this->instanceName}", [
                'where' => [
                    'key' => [
                        'remoteJid' => $remoteJid,
                    ]
                ]
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Failed to fetch group messages: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Group Messages Exception: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * Fetch all synchronized contacts from the gateway session.
     */
    public function fetchAllContacts(): array
    {
        try {
            // Some versions use GET, others use POST with empty body. 
            // Using POST to /chat/findContacts/{instanceName} with empty parameters usually returns all records.
            $response = Http::withHeaders([
                'apikey' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/chat/findContacts/{$this->instanceName}", [
                'where' => (object) [] // Forces an empty JSON object {} instead of an array []
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Failed to fetch contacts: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Fetch Contacts Exception: ' . $e->getMessage());
        }

        return [];
    }


public function fetchGroupInfo(string $groupId): array
    {
        try {
            // This endpoint fetches full group details including participants
            $response = Http::timeout(30)->withHeaders([
                'apikey' => $this->apiKey,
            ])->get("{$this->baseUrl}/group/findGroupInfos/{$this->instanceName}", [
                'groupJid' => $groupId
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Failed to fetch group info: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Group info Exception: ' . $e->getMessage());
        }

        return [];
    }



    public function sendGroupMessage(string $remoteJid, string $messageText): ?array
{
    try {
        $response = Http::timeout(150)->withHeaders([
            'apikey' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post("{$this->baseUrl}/message/sendText/{$this->instanceName}", [
            'number' => $remoteJid,
            'text' => $messageText,
            'delay' => 100, 
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        Log::error('WhatsApp Gateway Error: ' . $response->body());
        throw new \Exception($response->body());
    } catch (\Exception $e) {
        Log::error('WhatsApp Service Exception: ' . $e->getMessage());

       throw new \Exception($e->getMessage());
    }
}


/**
     * Reply to a specific message in a group by referencing its ID.
     */
    public function replyToGroupMessage(string $remoteJid, string $messageText, string $quotedMessageId, string $participantJid,$fromMe): ?array
    {
        \Log::info($quotedMessageId);
        try {
            $response = Http::timeout(30)->withHeaders([
                'apikey' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/message/sendText/{$this->instanceName}", [
                'number' => $remoteJid,
                'text' => $messageText,
                'quoted' => [
                    'key' => [
                        'id' => $quotedMessageId,       // The ID of the message being replied to
                        'remoteJid' => $remoteJid,       // The group JID
                        'fromMe' => $fromMe==1?true:false,             // Was the original message sent by you or them?
                        'participant' => $participantJid // Who sent the original message
                    ]
                ]
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('WhatsApp Reply Error: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('WhatsApp Reply Exception: ' . $e->getMessage());
        }

        return null;
    }

    //GET IMAGE

    /**
 * Request base64 media for a specific message from Evolution API.
 */
/**
 * Request base64 media for a specific message from Evolution API.
 */
public function getBase64FromMedia(string $messageId): ?string
{
    try {
        $response = Http::timeout(70)->withHeaders([
            'apikey' => $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post("{$this->baseUrl}/chat/getBase64FromMediaMessage/{$this->instanceName}", [
            'message' => [
                'key' => [
                    'id' => $messageId
                ]
            ]
        ]);

        if ($response->successful()) {
            $json = $response->json();
            return $json['base64'] ?? null;
        }

        Log::error('Failed to fetch media base64: ' . $response->body());
    } catch (\Exception $e) {
        Log::error('Media Exception: ' . $e->getMessage());
    }

    return null;
}





public function uploadBase64ToCloudinary(string $base64OrDataUri, string $messageType, string $messageId, array $mediaMeta = []): ?array
{
    $tempPath = null;

    try {
        $cleanBase64 = str_contains($base64OrDataUri, ',')
            ? Str::after($base64OrDataUri, ',')
            : $base64OrDataUri;

        $cleanBase64 = trim($cleanBase64);
        if ($cleanBase64 === '') {
            Log::error('Empty base64 string for Cloudinary upload', ['messageId' => $messageId]);

            return null;
        }

        $binary = base64_decode($cleanBase64, true);
        if ($binary === false || strlen($binary) === 0) {
            Log::error('Invalid or empty decoded base64 for Cloudinary upload', ['messageId' => $messageId]);

            return null;
        }

        // Resolve file extension for documents (from fileName/mimetype in payload) or media types
        $extension = $this->resolveMediaExtension($messageType, $mediaMeta);

        $tempPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . "wa_{$messageId}_" . Str::random(6) . ($extension ? ".{$extension}" : '');
        if (file_put_contents($tempPath, $binary) === false) {
            Log::error('Failed writing temporary media file', ['messageId' => $messageId]);

            return null;
        }

        // Read credentials directly from env/config without triggering CloudinaryServiceProvider
        $cloudName = env('CLOUDINARY_CLOUD_NAME');
        $apiKey    = env('CLOUDINARY_API_KEY');
        $apiSecret = env('CLOUDINARY_API_SECRET');

        // Fallback: parse CLOUDINARY_URL=cloudinary://key:secret@cloud_name if individual vars aren't set
        if ((!$cloudName || !$apiKey || !$apiSecret) && env('CLOUDINARY_URL')) {
            $parsed = parse_url(env('CLOUDINARY_URL'));
            $apiKey    = $apiKey ?: ($parsed['user'] ?? null);
            $apiSecret = $apiSecret ?: ($parsed['pass'] ?? null);
            $cloudName = $cloudName ?: ($parsed['host'] ?? null);
        }

        if (!$cloudName || !$apiKey || !$apiSecret) {
            Log::error('Missing Cloudinary credentials in .env', ['messageId' => $messageId]);

            return null;
        }

        $resourceType = match ($messageType) {
            'videoMessage', 'audioMessage' => 'video',
            'documentMessage' => 'raw',
            default => 'image',
        };

        $timeout = match ($messageType) {
            'videoMessage', 'documentMessage' => 180,
            default => 120,
        };

        $timestamp = time();
        $folder    = "whatsapp/{$this->instanceName}/{$messageType}";
        $publicId  = $extension && $messageType === 'documentMessage'
            ? "{$messageId}.{$extension}"
            : $messageId;

        // Cloudinary signature requires parameters sorted alphabetically (excluding api_key, file, cloud_name, resource_type)
        $paramsToSign = [
            'folder'    => $folder,
            'overwrite' => 'true',
            'public_id' => $publicId,
            'timestamp' => $timestamp,
        ];
        ksort($paramsToSign);

        $signatureString = urldecode(http_build_query($paramsToSign)) . $apiSecret;
        $signature       = sha1($signatureString);

        $response = Http::timeout($timeout)
            ->attach('file', fopen($tempPath, 'r'), basename($tempPath))
            ->post("https://api.cloudinary.com/v1_1/{$cloudName}/{$resourceType}/upload", [
                'api_key'   => $apiKey,
                'timestamp' => $timestamp,
                'signature' => $signature,
                'folder'    => $folder,
                'public_id' => $publicId,
                'overwrite' => 'true',
            ]);

        if (!$response->successful()) {
            Log::error('Cloudinary HTTP upload failed', [
                'messageId' => $messageId,
                'status'    => $response->status(),
                'body'      => $response->body(),
            ]);

            return null;
        }

        $result = $response->json();
        $secureUrl = $result['secure_url'] ?? $result['url'] ?? null;

        if (!$secureUrl) {
            Log::error('Cloudinary response missing secure_url', [
                'messageId' => $messageId,
                'result'    => $result,
            ]);

            return null;
        }

        return [
            'url'           => $secureUrl,
            'public_id'     => $result['public_id'] ?? null,
            'resource_type' => $resourceType,
            'format'        => $result['format'] ?? $extension,
            'bytes'         => $result['bytes'] ?? strlen($binary),
            'duration'      => $result['duration'] ?? null,
            'file_name'     => $mediaMeta['fileName'] ?? null,
        ];
    } catch (\Throwable $e) {
        Log::error('Cloudinary upload failed', [
            'messageId'   => $messageId,
            'messageType' => $messageType,
            'error'       => $e->getMessage(),
            'file'        => $e->getFile() . ':' . $e->getLine(),
        ]);

        return null;
    } finally {
        if ($tempPath && file_exists($tempPath)) {
            @unlink($tempPath);
        }
    }
}

protected function resolveMediaExtension(string $messageType, array $mediaMeta = []): string
{
    if ($messageType === 'documentMessage') {
        $candidateName = (string) (
            $mediaMeta['fileName']
            ?? $mediaMeta['documentName']
            ?? $mediaMeta['title']
            ?? ''
        );

        if ($candidateName !== '') {
            $ext = strtolower(pathinfo($candidateName, PATHINFO_EXTENSION));
            $cleanExt = preg_replace('/[^a-z0-9]/', '', $ext);

            if ($cleanExt !== '' && $cleanExt !== 'bin') {
                return $cleanExt;
            }
        }

        $mime = strtolower((string) ($mediaMeta['mimetype'] ?? ''));
        $mimeMap = [
            'application/pdf' => 'pdf',
            'application/msword' => 'doc',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
            'application/vnd.ms-excel' => 'xls',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
            'application/vnd.ms-powerpoint' => 'ppt',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
            'text/plain' => 'txt',
            'text/csv' => 'csv',
            'application/zip' => 'zip',
            'application/x-rar-compressed' => 'rar',
            'application/x-7z-compressed' => '7z',
            'application/json' => 'json',
        ];

        if (isset($mimeMap[$mime])) {
            return $mimeMap[$mime];
        }

        // Avoid '.bin' so Cloudinary does not reject unknown documents
        return 'dat';
    }

    return match ($messageType) {
        'audioMessage' => 'ogg',
        'videoMessage' => 'mp4',
        'imageMessage' => 'jpg',
        'stickerMessage' => 'webp',
        default => 'dat',
    };
}












/**
     * Send medias to a WhatsApp group or using a URL.
     */
    public function sendImage($load,$reply): ?array {
        try {
         $payload=null;
          if ($reply) {
             $payload = [
                'number' => $load['number'],
                'mediatype' => $load['mediatype'],
                'mimetype' => $load['mimetype'],
                'media' => $load['media'],
                'caption'=>$load['caption'],
                'fileName' => $load['fileName'],
                'delay' => 400,
                'quoted' => [
                    'key' => [
                        'id' => $load['quotedMessageId'],
                        'remoteJid' => $load['remoteJid'],
                        'fromMe' =>filter_var( $load['fromMe'], FILTER_VALIDATE_BOOLEAN),
                        'participant' => $load['participantJid'],
                             ],
                  ],
            ];
          }else{
              $payload = [
                'number' => $load['number'],
                'mediatype' => $load['mediatype'],
                'mimetype' => $load['mimetype'],
                'media' => $load['media'],
                'caption'=>$load['caption'],
                'fileName' => $load['fileName'],
                'delay' => 400,
            ];
          }
               
           /*  if ($caption !== null && $caption !== '') {
                $payload['caption'] = $caption;
            } */

            $response = Http::timeout(60)
                ->withHeaders([
                    'apikey' => $this->apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->post("{$this->baseUrl}/message/sendMedia/{$this->instanceName}", $payload);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Evolution sendMedia failed', [
                'remoteJid' => $load['number'],
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Evolution sendMedia exception', [
                'remoteJid' => $load['number'],
                'error' => $e->getMessage(),
            ]);
        }

        return null;
    }



}
