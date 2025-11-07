<?php
session_start();
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$post_id = $_GET['id'];
$query = $con->prepare("SELECT posts.*, users.name FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id=?");
$query->bind_param("i", $post_id);
$query->execute();
$post = $query->get_result()->fetch_assoc();

if (!$post) {
    echo "Post not found";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user_id'])) {
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    $query = $con->prepare("INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)");
    $query->bind_param("iis", $post_id, $user_id, $content);
    $query->execute();

    header("Location: view_post.php?id=$post_id");
    exit();
}


$query = $con->prepare("SELECT comments.content, comments.created_at, users.name 
                       FROM comments JOIN users ON comments.user_id = users.id 
                       WHERE comments.post_id=? ORDER BY comments.created_at DESC");
$query->bind_param("i", $post_id);
$query->execute();
$comments = $query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($post['title']) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans min-h-screen flex flex-col items-center">


  <div class="bg-white/90 backdrop-blur-sm p-8 rounded-lg shadow-md w-full max-w-3xl mt-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-4"><?= htmlspecialchars($post['title']) ?></h1>
    <p class="text-gray-700 whitespace-pre-line mb-4"><?= htmlspecialchars($post['content']) ?></p>
    <p class="text-sm text-gray-500 mb-6">By <span class="font-medium"><?= htmlspecialchars($post['name']) ?></span> on <?= $post['created_at'] ?></p>

    <hr class="mb-6">


    <h2 class="text-xl font-semibold text-gray-800 mb-4">Comments</h2>
    <div class="space-y-4 mb-6">
      <?php while ($comment = $comments->fetch_assoc()): ?>
        <div class="bg-gray-50 p-4 rounded-md shadow-sm">
          <p class="text-gray-700"><strong><?= htmlspecialchars($comment['name']) ?></strong>: <?= htmlspecialchars($comment['content']) ?></p>
          <p class="text-xs text-gray-500 mt-1"><?= $comment['created_at'] ?></p>
        </div>
      <?php endwhile; ?>
    </div>

    <?php if (isset($_SESSION['user_id'])): ?>
      <form method="post" class="space-y-4">
        <textarea name="content" rows="4" placeholder="Leave a comment..." required
                  class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-400"></textarea>
        <button type="submit" class="bg-orange-500 text-white px-6 py-2 rounded-md hover:bg-orange-600 transition">Comment</button>
      </form>
    <?php else: ?>
      <p class="text-gray-600 mt-4">Please <a href="login.php" class="text-green-500 hover:underline">login</a> to leave a comment.</p>
    <?php endif; ?>

    <div class="mt-6 text-center">
      <a href="index.php" class="text-gray-700 hover:text-gray-900">&larr; Back to Stories</a>
    </div>
  </div>

</body>
</html>
