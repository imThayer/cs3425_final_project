<?php
/*
 * debug.php: a debugging helper for CS3425 Labs 7 and 8.
 *
 * Use:    put   require "debug.php";   as the FIRST line of a page,
 *         right after <?php  (before session_start()).
 * Gives:  1. PHP errors and warnings shown in the browser
 *         2. a box at the bottom of the page with $_POST, $_GET,
 *            $_SESSION and $_COOKIE for this request
 * Remove the require line before you submit.
 */
ini_set('display_errors', '1');
error_reporting(E_ALL);

register_shutdown_function(function () {
    // A redirecting page is never shown, so there is nothing to print.
    foreach (headers_list() as $h) {
        if (stripos($h, 'Location:') === 0) return;
    }
    $show = function ($label, $data) {
        $text = empty($data) ? '(empty)' : print_r($data, true);
        echo '<b>' . $label . '</b><pre style="margin:2px 0 8px">'
           . htmlspecialchars($text) . '</pre>';
    };
    echo '<div style="margin-top:24px;padding:8px 12px;border:2px dashed #c55a11;'
       . 'background:#fff8f0;font:13px monospace;color:#222">';
    echo '<b style="color:#c55a11">DEBUG: remove require "debug.php" before submitting</b><br>';
    echo 'Request: ' . htmlspecialchars(($_SERVER['REQUEST_METHOD'] ?? '') . ' ' . ($_SERVER['REQUEST_URI'] ?? '')) . '<br><br>';
    $show('$_POST', $_POST);
    $show('$_GET', $_GET);
    if (session_status() === PHP_SESSION_ACTIVE) {
        $show('$_SESSION', $_SESSION);
    } else {
        echo '<b>$_SESSION</b><pre style="margin:2px 0 8px">(no session on this page: session_start() was not called)</pre>';
    }
    $show('$_COOKIE', $_COOKIE);
    echo '</div>';
});
