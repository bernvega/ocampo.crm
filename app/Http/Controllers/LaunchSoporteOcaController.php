<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use RuntimeException;

class LaunchSoporteOcaController
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        abort_unless($user, 401);
        abort_unless((bool) $user->active, 403, 'La cuenta está inactiva.');
        abort_unless((bool) $user->authorized, 403, 'La cuenta no está autorizada.');

        $privateKeyPath = (string) config('services.soporteoca.private_key_path');

        $privateKeyPem = $privateKeyPath !== '' && is_file($privateKeyPath)
            ? file_get_contents($privateKeyPath)
            : false;

        

        if ($privateKeyPem === false || $privateKeyPem === '') {
            throw new RuntimeException('No está configurada la llave privada de Soporte OCA.');
        }

        $baseUrl = rtrim((string) config('services.soporteoca.url'), '/');
        abort_unless($baseUrl !== '', 500, 'No está configurada la URL de Soporte OCA.');

        $now = time();
        $claims = [
            'iss' => (string) config('services.soporteoca.issuer', 'ocampo-crm'),
            'aud' => (string) config('services.soporteoca.audience', 'soporteoca'),
            'sub' => (string) $user->getAuthIdentifier(),
            'iat' => $now,
            'exp' => $now + 60,
            'jti' => (string) Str::uuid(),
            'name' => (string) $user->name,
            'email' => (string) $user->email,
        ];

        $encode = static function (array $value): string {
            $json = json_encode($value, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

            return rtrim(strtr(base64_encode($json), '+/', '-_'), '=');
        };

        $header = $encode(['alg' => 'RS256', 'typ' => 'JWT']);
        $payload = $encode($claims);
        $signingInput = $header.'.'.$payload;
        $signature = '';
        $privateKey = openssl_pkey_get_private($privateKeyPem);

        abort_unless($privateKey !== false, 500, 'La llave privada de Soporte OCA no es válida.');

        if (!openssl_sign($signingInput, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('No fue posible firmar el acceso a Soporte OCA.');
        }

        $assertion = $signingInput.'.'.rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

        return response()->view('auth.soporteoca-launch', [
            'assertion' => $assertion,
            'action' => $baseUrl.'/sso/consume',
        ], 200, [
            'Cache-Control' => 'no-store, private',
            'Pragma' => 'no-cache',
            'Referrer-Policy' => 'no-referrer',
        ]);
    }
}
