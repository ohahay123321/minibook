<?php
session_start();
include("../config/database.php");

if(isset($_POST['post_id']) && isset($_POST['comment_text'])){
    $pid = $_POST['post_id'];
    $uid = $_SESSION['user_id'];
    $text = mysqli_real_escape_string($conn, $_POST['comment_text']);

    $q = "INSERT INTO comments (post_id, user_id, comment_text) VALUES ($pid, $uid, '$text')";
    if(mysqli_query($conn, $q)){
        echo "success";
    }
}
?>
<?php
session_start();
include("../config/database.php");

// Get the user ID from session
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

if (!$user_id) {
    echo json_encode(['success' => false, 'message' => 'User not authenticated']);
    exit;
}

// Get POST data
$post_id = isset($_POST['post_id']) ? intval($_POST['post_id']) : null;
$comment_text = isset($_POST['comment_text']) ? trim($_POST['comment_text']) : null;

if (!$post_id || !$comment_text) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

// Use prepared statement to prevent SQL injection
$query = "INSERT INTO comments (post_id, user_id, comment_text, created_at) VALUES (?, ?, ?, NOW())";
$stmt = $conn->prepare($query);

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit;
}

$stmt->bind_param('iis', $post_id, $user_id, $comment_text);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Comment added successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to add comment']);
}

$stmt->close();
?>