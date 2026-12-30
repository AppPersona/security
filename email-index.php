<?php
// Excerpt from production, last synced 2026-12-30.
// Emails are looked up by a keyed hash (HMAC), so finding an account
// doesn't require decrypting stored addresses.
function blindIndex(string $value, string $func, string $slot): string {
    $key = getKey($func, $slot);
    if ($key === null) {
        throw new RuntimeException("Missing/invalid index key for '$func' ($slot)");
    }

    return hash_hmac('sha256', mb_strtolower(trim($value), 'UTF-8'), $key);
}
