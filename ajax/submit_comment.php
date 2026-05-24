<?php
require_once __DIR__ . '/../includes/init.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$token = $_POST['_csrf'] ?? '';
if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
    http_response_code(419);
    echo json_encode(['ok' => false, 'error' => 'Invalid token, please refresh the page.']);
    exit;
}

$postId = isset($_POST['post_id']) ? (int) $_POST['post_id'] : 0;
$name   = trim((string) ($_POST['author_name']  ?? ''));
$email  = trim((string) ($_POST['author_email'] ?? ''));
$body   = trim((string) ($_POST['content']      ?? ''));

if ($postId <= 0 || Post::find($postId) === null) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'Post not found.']);
    exit;
}
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $body === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Please provide a name, valid email and a message.']);
    exit;
}
if (mb_strlen($body) < 3) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Your comment is too short.']);
    exit;
}

$id = Comment::create($postId, $name, $email, $body);

echo json_encode([
    'ok'         => true,
    'comment_id' => $id,
    'message'    => 'Thanks! Your comment is awaiting moderation.',
]);
