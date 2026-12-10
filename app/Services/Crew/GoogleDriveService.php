<?php

namespace App\Services\Crew;

use App\Models\Crew\CrewAppSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleDriveService
{
    public function getConfig(): array
    {
        $raw = CrewAppSetting::getValue('gdrive_config');
        if (!$raw) {
            return [];
        }
        $decoded = is_string($raw) ? json_decode($raw, true) : $raw;
        return is_array($decoded) ? $decoded : [];
    }

    public function isConfigured(): bool
    {
        $cfg = $this->getConfig();
        return !empty($cfg['enabled']) && !empty($cfg['service_account_json']);
    }

    public function testConnection(): array
    {
        try {
            $token = $this->getAccessToken(true);
            if (!$token) {
                return ['ok' => false, 'message' => 'Gagal mendapatkan token OAuth2 dari Service Account JSON.'];
            }
            $res = Http::withToken($token)->timeout(10)->get('https://www.googleapis.com/drive/v3/about', [
                'fields' => 'user(displayName,emailAddress)',
            ]);
            if ($res->successful()) {
                $email = $res->json('user.emailAddress', 'Service Account');
                return ['ok' => true, 'message' => 'Terhubung ke Google Drive (' . $email . ').'];
            }
            return ['ok' => false, 'message' => 'HTTP ' . $res->status() . ': ' . $res->body()];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }

    public function uploadPhoto(string $binary, string $fileName, string $mimeType, array $folderPath): ?string
    {
        try {
            $token = $this->getAccessToken();
            if (!$token) {
                return null;
            }

            $cfg = $this->getConfig();
            $parentId = !empty($cfg['root_folder_id']) ? trim($cfg['root_folder_id']) : null;

            foreach ($folderPath as $folderName) {
                $parentId = $this->ensureFolder($token, $folderName, $parentId);
                if (!$parentId) {
                    return null;
                }
            }

            $boundary = 'fixs_crew_boundary_' . uniqid();
            $metadata = json_encode([
                'name' => $fileName,
                'parents' => [$parentId],
            ]);

            $body = "--{$boundary}\r\n"
                . "Content-Type: application/json; charset=UTF-8\r\n\r\n"
                . "{$metadata}\r\n"
                . "--{$boundary}\r\n"
                . "Content-Type: {$mimeType}\r\n\r\n"
                . "{$binary}\r\n"
                . "--{$boundary}--";

            $res = Http::withToken($token)
                ->timeout(15)
                ->withBody($body, 'multipart/related; boundary=' . $boundary)
                ->post('https://www.googleapis.com/upload/drive/v3/files?uploadType=multipart&fields=id');

            if ($res->successful()) {
                return $res->json('id');
            }

            Log::warning('FIXS Crew GDrive upload failed', ['status' => $res->status(), 'body' => $res->body()]);
            return null;
        } catch (\Throwable $e) {
            Log::warning('FIXS Crew GDrive exception: ' . $e->getMessage());
            return null;
        }
    }

    private function ensureFolder(string $token, string $name, ?string $parentId): ?string
    {
        $cacheKey = 'crew_gdrive_folder_' . md5(($parentId ?? 'root') . '/' . $name);
        $cached = Cache::get($cacheKey);
        if ($cached) {
            return $cached;
        }

        $safeName = str_replace("'", "\\'", $name);
        $q = "mimeType='application/vnd.google-apps.folder' and name='{$safeName}' and trashed=false";
        if ($parentId) {
            $q .= " and '{$parentId}' in parents";
        }

        $search = Http::withToken($token)->timeout(10)->get('https://www.googleapis.com/drive/v3/files', [
            'q' => $q,
            'fields' => 'files(id,name)',
            'pageSize' => 1,
        ]);

        if ($search->successful() && !empty($search->json('files.0.id'))) {
            $id = $search->json('files.0.id');
            Cache::put($cacheKey, $id, 3600);
            return $id;
        }

        $payload = [
            'name' => $name,
            'mimeType' => 'application/vnd.google-apps.folder',
        ];
        if ($parentId) {
            $payload['parents'] = [$parentId];
        }

        $created = Http::withToken($token)->timeout(10)->post('https://www.googleapis.com/drive/v3/files?fields=id', $payload);
        if ($created->successful() && $created->json('id')) {
            $id = $created->json('id');
            Cache::put($cacheKey, $id, 3600);
            return $id;
        }

        return null;
    }

    private function getAccessToken(bool $forceRefresh = false): ?string
    {
        if (!$forceRefresh && Cache::has('crew_gdrive_access_token')) {
            return Cache::get('crew_gdrive_access_token');
        }

        $cfg = $this->getConfig();
        $sa = is_string($cfg['service_account_json'] ?? null)
            ? json_decode($cfg['service_account_json'], true)
            : ($cfg['service_account_json'] ?? null);

        if (!is_array($sa) || empty($sa['client_email']) || empty($sa['private_key'])) {
            return null;
        }

        $now = time();
        $header = $this->base64UrlEncode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $claim = $this->base64UrlEncode(json_encode([
            'iss' => $sa['client_email'],
            'scope' => 'https://www.googleapis.com/auth/drive.file',
            'aud' => $sa['token_uri'] ?? 'https://oauth2.googleapis.com/token',
            'iat' => $now,
            'exp' => $now + 3600,
        ]));

        $signature = '';
        $ok = openssl_sign("{$header}.{$claim}", $signature, $sa['private_key'], OPENSSL_ALGO_SHA256);
        if (!$ok) {
            return null;
        }

        $jwt = "{$header}.{$claim}." . $this->base64UrlEncode($signature);
        $res = Http::asForm()->timeout(10)->post($sa['token_uri'] ?? 'https://oauth2.googleapis.com/token', [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]);

        if ($res->successful() && $res->json('access_token')) {
            $token = $res->json('access_token');
            Cache::put('crew_gdrive_access_token', $token, 3300);
            return $token;
        }

        return null;
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
