<?php
/**
 * Oltag-PDF - Recently Used Tools Tracker
 * Stores details in a secure cookie to protect user identity.
 */

// If a tool page is loaded, log it
if (isset($tool_id)) {
    track_tool_usage($tool_id);
}

function track_tool_usage($tool_id) {
    $cookie_name = 'oltag-pdf_recent';
    $recent = [];
    
    if (isset($_COOKIE[$cookie_name])) {
        $recent = json_decode($_COOKIE[$cookie_name], true);
        if (!is_array($recent)) {
            $recent = [];
        }
    }
    
    // Remove if already exists (move to front)
    if (($key = array_search($tool_id, $recent)) !== false) {
        unset($recent[$key]);
    }
    
    // Prepend
    array_unshift($recent, $tool_id);
    
    // Cap at 6 tools
    $recent = array_slice($recent, 0, 6);
    
    // Save cookie for 30 days
    setcookie($cookie_name, json_encode($recent), time() + (86400 * 30), '/');
}

function get_recent_tools() {
    $cookie_name = 'oltag-pdf_recent';
    if (isset($_COOKIE[$cookie_name])) {
        $recent = json_decode($_COOKIE[$cookie_name], true);
        if (is_array($recent)) {
            return $recent;
        }
    }
    return [];
}
