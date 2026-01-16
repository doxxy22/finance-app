<?php
// Security helper functions

// Validate and sanitize integer ID
function validateInt($value, $min = 1, $max = PHP_INT_MAX) {
    $value = filter_var($value, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => $min, 'max_range' => $max]
    ]);
    return $value !== false ? $value : null;
}

// Validate and sanitize float/amount
function validateFloat($value, $min = 0, $max = 999999999.99) {
    $value = filter_var($value, FILTER_VALIDATE_FLOAT, [
        'options' => ['min_range' => $min, 'max_range' => $max]
    ]);
    return $value !== false ? $value : null;
}

// Validate date format
function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

// Validate string length
function validateStringLength($string, $min = 1, $max = 255) {
    $length = mb_strlen($string, 'UTF-8');
    return $length >= $min && $length <= $max;
}

// Validate password strength
function validatePassword($password) {
    // Minimum 6 characters
    return mb_strlen($password, 'UTF-8') >= 6;
}

// Check if user owns resource
function userOwnsResource($conn, $table, $id, $userId, $userIdColumn = 'user_id') {
    $stmt = $conn->prepare("SELECT $userIdColumn FROM $table WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $stmt->close();
        return isset($row[$userIdColumn]) && $row[$userIdColumn] == $userId;
    }
    
    $stmt->close();
    return false;
}

// Escape output for HTML
function escapeHtml($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Log security events
function logSecurityEvent($event, $details = '') {
    $logFile = __DIR__ . '/../logs/security.log';
    $logDir = dirname($logFile);
    
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $user = $_SESSION['email'] ?? 'guest';
    
    $logEntry = "[$timestamp] [$ip] [$user] $event";
    if ($details) {
        $logEntry .= " - $details";
    }
    $logEntry .= PHP_EOL;
    
    @file_put_contents($logFile, $logEntry, FILE_APPEND);
}
?>

