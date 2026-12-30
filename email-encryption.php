<?php
// Excerpt from production, last synced 2026-12-30.
// Emails are encrypted with AES-256-GCM before they reach the database.
// A masked copy (like j***e@g***.com) is shown in settings, so the
// address doesn't need decrypting for that. Keys are not published.

define('CIPHER_METHOD', 'aes-256-gcm');
define('GCM_TAG_LENGTH', 16);

function encryptData(string $data, string $func): string {
    $key = getKey($func, 'one');
    if ($key === null) {
        throw new RuntimeException("Missing/invalid encryption key for '$func'");
    }

    $iv  = random_bytes(openssl_cipher_iv_length(CIPHER_METHOD));
    $tag = '';

    $ct = openssl_encrypt(
        $data, CIPHER_METHOD, $key, OPENSSL_RAW_DATA, $iv, $tag, '', GCM_TAG_LENGTH
    );

    if ($ct === false || strlen($tag) !== GCM_TAG_LENGTH) {
        throw new RuntimeException('Encryption failed');
    }

    return base64_encode($iv . $tag . $ct);
}

function maskEmail(string $email): string
{
    $email = trim($email);
    [$local, $domain] = explode('@', $email, 2);

    $localLen = mb_strlen($local);
    if ($localLen === 1) {
        $maskedLocal = '*';
    } elseif ($localLen === 2) {
        $maskedLocal = mb_substr($local, 0, 1) . '*';
    } elseif ($localLen <= 4) {
        $maskedLocal = mb_substr($local, 0, 1) . '***';
    } else {
        $maskedLocal = mb_substr($local, 0, 1) . '***' . mb_substr($local, -1);
    }

    // Keep only the first letter of the domain name and the last suffix
    $parts = explode('.', $domain);
    if (count($parts) < 2) {
        $maskedDomain = mb_substr($domain, 0, 1) . '***';
    } else {
        $tld = array_pop($parts);
        $name = implode('.', $parts);
        $maskedDomain = mb_substr($name, 0, 1) . '***.' . $tld;
    }

    return $maskedLocal . '@' . $maskedDomain;
}
