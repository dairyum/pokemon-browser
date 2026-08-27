<?php

if (!isset($conn) || !($conn instanceof mysqli)) {
    $conn = mysqli_connect("localhost", "root", "", "set");

    // Check connection
    if (mysqli_connect_errno()) {
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
        exit();
    }

    mysqli_set_charset($conn, "utf8mb4");
}

/**
 * Execute a query with prepared statement (using mysqli_execute_query in PHP 8.2+)
 */
if (!function_exists('db_query')) {
    function db_query(mysqli $conn, string $sql, array $params = []): mysqli_result|bool {
        if (empty($params)) {
            return mysqli_query($conn, $sql);
        }
        return mysqli_execute_query($conn, $sql, $params);
    }
}

/**
 * Fetch a single row as associative array
 */
if (!function_exists('db_fetch_one')) {
    function db_fetch_one(mysqli $conn, string $sql, array $params = []): ?array {
        $result = db_query($conn, $sql, $params);
        if ($result instanceof mysqli_result) {
            $row = mysqli_fetch_assoc($result);
            mysqli_free_result($result);
            return $row ?: null;
        }
        return null;
    }
}

/**
 * Fetch all rows as associative arrays
 */
if (!function_exists('db_fetch_all')) {
    function db_fetch_all(mysqli $conn, string $sql, array $params = []): array {
        $result = db_query($conn, $sql, $params);
        if ($result instanceof mysqli_result) {
            $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
            mysqli_free_result($result);
            return $rows;
        }
        return [];
    }
}

/**
 * Escape HTML output safely
 */
if (!function_exists('e')) {
    function e(?string $string): string {
        return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
    }
}
?>