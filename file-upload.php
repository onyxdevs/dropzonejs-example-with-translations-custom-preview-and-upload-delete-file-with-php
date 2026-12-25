<?php
/**
 * Dropzone PHP file upload/delete
 *
 * The browser never decides where a file goes: the extension comes from the list
 * below, and the name is a long random one that is made here. Only the visitor who
 * uploaded the file gets to know that name, so nobody else can delete it.
 */

const UPLOAD_DIR = __DIR__ . '/uploads/';
const MAX_SIZE   = 20 * 1024 * 1024; // The same limit as maxFilesize in scripts.js

// The extensions we accept, and what the content of each one may be
const TYPES = [
    'jpg'   => ['image/jpeg'],
    'jpeg'  => ['image/jpeg'],
    'png'   => ['image/png'],
    'gif'   => ['image/gif'],
    'webp'  => ['image/webp'],
    'pdf'   => ['application/pdf'],
    'doc'   => ['application/msword', 'application/CDFV2'],
    'xls'   => ['application/vnd.ms-excel', 'application/CDFV2'],
    'ppt'   => ['application/vnd.ms-powerpoint', 'application/CDFV2'],
    'docx'  => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
    'xlsx'  => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip'],
    'pptx'  => ['application/vnd.openxmlformats-officedocument.presentationml.presentation', 'application/zip'],
    'odt'   => ['application/vnd.oasis.opendocument.text', 'application/zip'],
    'pages' => ['application/zip'],
    'rtf'   => ['text/rtf', 'application/rtf'],
    'csv'   => ['text/csv', 'text/plain'],
    'tsv'   => ['text/tab-separated-values', 'text/plain'],
];

function reply($status, $data)
{
    http_response_code($status);

    // scripts.js parses a success itself, Dropzone parses an error and shows it on the file
    header('Content-Type: ' . ($status < 400 ? 'text/plain' : 'application/json'));

    exit(json_encode($data));
}

/* Delete
-------------------------------------------------- */
if (isset($_POST['delete_file'])) {
    $name = $_POST['target_file'] ?? '';

    // Only a name as we make them below, never a path from the browser
    if (!is_string($name) || !preg_match('/^[0-9a-f]{32}[.][a-z]+$/D', $name) || !is_file(UPLOAD_DIR . $name)) {
        reply(404, ['error' => "Couldn't find this file :("]);
    }

    if (!unlink(UPLOAD_DIR . $name)) {
        reply(500, ['error' => "We screwed up, the file can't be deleted."]);
    }

    reply(200, ['status' => 'success', 'info' => 'Successfully deleted.']);
}

/* Check the upload
-------------------------------------------------- */
$file = $_FILES['file'] ?? null;

if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
    reply(400, ['error' => "The file didn't arrive, it may be bigger than the server allows."]);
}

if ($file['size'] > MAX_SIZE) {
    reply(413, ['error' => 'This file is too big.']);
}

$extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$content   = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

if (!in_array($content, TYPES[$extension] ?? [], true)) {
    reply(415, ['error' => "You can't upload files of this type."]);
}

/* Keep it
-------------------------------------------------- */
if (!is_writable(UPLOAD_DIR)) {
    reply(500, ['error' => "The uploads folder is missing or isn't writeable."]);
}

$name = bin2hex(random_bytes(16)) . '.' . $extension;

if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $name)) {
    reply(500, ['error' => "Couldn't upload the file :(, a mysterious error happened."]);
}

reply(200, ['status' => 'success', 'file_link' => $name]);
