<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    $stmt = $con->prepare("INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $title, $content);
    $stmt->execute();

    header("Location: index.php");
    exit();
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Story</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans min-h-screen flex items-center justify-center">

  <div class="bg-white/90 backdrop-blur-sm p-8 rounded-lg shadow-md w-full max-w-lg">
    <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">✏️ Write a Story</h1>

    <form method="post" class="space-y-4">
      <div>
        <label class="block text-gray-700 font-medium mb-1">Title</label>
        <input type="text" name="title" placeholder="Post Title" required
               class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-400">
      </div>

      <div>
        <label class="block text-gray-700 font-medium mb-1">Content</label>
        <textarea name="content" placeholder="Write your story..." required rows="6"
                  class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-400"></textarea>
      </div>

      <button type="submit"
              class="w-full bg-orange-500 text-white py-2 rounded-md font-medium hover:bg-orange-600 transition">
        Publish
      </button>
    </form>

    <div class="mt-6 text-center">
      <a href="index.php" class="text-gray-700 hover:text-gray-900 font-medium">&larr; Back to Stories</a>
    </div>
  </div>

</body>
</html>
