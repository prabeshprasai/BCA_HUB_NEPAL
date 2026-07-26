<?php
declare(strict_types=1);

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never {
    header("Location: {$path}");
    exit;
}

function flash(string $key, ?string $value = null): ?string {
    if ($value !== null) {
        $_SESSION[$key] = $value;
        return null;
    }

    $message = $_SESSION[$key] ?? null;
    unset($_SESSION[$key]);

    return is_string($message) ? $message : null;
}

function resource_label(string $type): string {
    return match ($type) {
        'note' => 'Notes',
        'lab_sheet' => 'Lab Sheet',
        'past_question' => 'Past Question',
        default => 'Resource'
    };
}

function drive_download_url(string $url): string {
    if (preg_match('~/file/d/([^/]+)~', $url, $matches)) {
        return 'https://drive.google.com/uc?export=download&id=' . rawurlencode($matches[1]);
    }

    $query = parse_url($url, PHP_URL_QUERY);
    if ($query) {
        parse_str($query, $params);
        if (!empty($params['id'])) {
            return 'https://drive.google.com/uc?export=download&id=' . rawurlencode((string) $params['id']);
        }
    }

    return $url;
}

function safe_drive_url(string $url): bool {
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return false;
    }

    $host = parse_url($url, PHP_URL_HOST);

    return in_array($host, ['drive.google.com', 'docs.google.com'], true);
}


function log_activity(PDO $pdo, string $action, ?string $entityType = null, ?int $entityId = null, ?string $details = null): void {
    try {
        $stmt = $pdo->prepare("INSERT INTO activity_logs (admin_id, action, entity_type, entity_id, details, ip_address) VALUES (:admin_id, :action, :entity_type, :entity_id, :details, :ip)");
        $stmt->execute([
            'admin_id' => isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'details' => $details,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    } catch (Throwable $e) {
        error_log('Activity log failed: ' . $e->getMessage());
    }
}

function drive_preview_url(string $url): string {
    if (preg_match('~/file/d/([^/]+)~', $url, $matches)) {
        return 'https://drive.google.com/file/d/' . rawurlencode($matches[1]) . '/preview';
    }
    $query = parse_url($url, PHP_URL_QUERY);
    if ($query) {
        parse_str($query, $params);
        if (!empty($params['id'])) {
            return 'https://drive.google.com/file/d/' . rawurlencode((string)$params['id']) . '/preview';
        }
    }
    return $url;
}
