<?php
// Excerpt from production, last synced 2026-12-30.
// Passwords are stored only as salted hashes made by PHP's password_hash().

function preparePassword(string $raw): array
{
    $preparedPassword = Normalizer::normalize($raw, Normalizer::FORM_C);

    if ($preparedPassword === false || $preparedPassword === '') {
        return [
            'status'  => 'error',
            'message' => 'Password contains invalid characters.<br>Please try a different password.',
        ];
    }

    $hashedPassword = password_hash($preparedPassword, PASSWORD_DEFAULT);

    if ($hashedPassword === false) {
        return [
            'status'  => 'error',
            'message' => 'Unable to process password.<br>Please try again.',
        ];
    }

    return [
        'status' => 'success',
        'hash'   => $hashedPassword,
    ];
}

// Called at login: upgrades the stored hash when PHP's defaults change
function rehashPasswordIfNeeded(array $user, string $preparedPassword): void
{
    if (!password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
        return;
    }

    try {
        $newHash = password_hash($preparedPassword, PASSWORD_DEFAULT);
        if ($newHash === false) {
            error_log('rehashPasswordIfNeeded: password_hash failed');
            return;
        }

        // Only update if the hash hasn't changed since it was read
        require_once MODELS_PATH . '/database.php';
        $pdo  = db('app');

        $stmt = $pdo->prepare(
            'UPDATE users SET password_hash = :new WHERE id = :id AND password_hash = :old'
        );
        $stmt->execute([
            ':new' => $newHash,
            ':id'  => $user['id'],
            ':old' => $user['password_hash'],
        ]);
    } catch (Throwable $e) {
        error_log('rehashPasswordIfNeeded: ' . $e->getMessage());
    }
}
