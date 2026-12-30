<?php
// Excerpt from production, last synced 2026-12-30.
// IP addresses are turned into keyed hashes (HMAC-SHA256).

function hashUserIp(bool $masked = false): array|false
{
    $rawIp = $_SERVER['REMOTE_ADDR'] ?? '';

    if (filter_var($rawIp, FILTER_VALIDATE_IP) === false) {
        error_log('hashUserIp: no valid user IP available');
        return false;
    }

    $userIp = $masked ? maskIpSubnet($rawIp) : $rawIp;

    require_once PRIVATE_PATH . '/secrets.php'; // real file name omitted
    $ipHashes = [
        'newHash' => hash_hmac('sha256', $userIp, IP_HASH_SECRET_NEW),
    ];

    if (defined('IP_HASH_SECRET_OLD') && IP_HASH_SECRET_OLD !== '') {
        $ipHashes['oldHash'] = hash_hmac('sha256', $userIp, IP_HASH_SECRET_OLD);
    }

    return $ipHashes;
}
