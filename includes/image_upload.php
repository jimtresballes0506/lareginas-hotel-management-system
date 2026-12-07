<?php
/**
 * Save an uploaded image safely to uploads/.
 *
 * Checks the real file content (JPEG, PNG, GIF or WebP, max 5 MB) and stores
 * it under a random name with the matching extension, so an upload can never
 * become a script on the server. Returns "uploads/<name>" or null.
 */
function save_image_upload(array $file, $projectRoot) {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return null;
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        return null;
    }
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) {
        return null;
    }
    $relative = 'uploads/' . bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], rtrim($projectRoot, '/\\') . '/' . $relative)) {
        return null;
    }
    return $relative;
}

/** Delete an old image, but only if it really is a file inside uploads/. */
function delete_old_upload($relativePath, $projectRoot) {
    $relativePath = (string) $relativePath;
    if (!preg_match('#^uploads/[A-Za-z0-9_.-]+$#', $relativePath)) {
        return;
    }
    $full = rtrim($projectRoot, '/\\') . '/' . $relativePath;
    if (is_file($full)) {
        @unlink($full);
    }
}
