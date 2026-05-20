<?php
function base_url($path = '')
{
    // For dev server running at root, always use empty base
    $base = '';

    if ($path === '') {
        return $base;
    }

    return $base . '/' . ltrim($path, '/');
}
?>
