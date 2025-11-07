<?php
session_start();
include 'db.php';

$result = $con->query("SELECT posts.id, posts.title, LEFT(posts.content, 150) AS snippet, users.name, posts.created_at 
                       FROM posts JOIN users ON posts.user_id = users.id ORDER BY posts.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stories</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

  <!-- Navbar -->
  <nav class="bg-orange-600 text-white px-6 py-4 flex justify-between items-center shadow-md">
    <h1 class="text-2xl font-bold">📚 My Stories</h1>
    <div class="space-x-4">
      <a href="create_post.php" class="bg-white text-orange-600 px-4 py-2 rounded-md font-medium hover:bg-gray-200">Write a Story</a>
      <?php if (isset($_SESSION['user_id'])): ?>
        <a href="logout.php" class="px-4 py-2 rounded-md bg-red-500 hover:bg-red-600">Logout (<?= $_SESSION['name'] ?>)</a>
      <?php else: ?>
        <a href="login.php" class="px-4 py-2 rounded-md bg-green-500 hover:bg-green-600">Login</a>
        <a href="signup.php" class="px-4 py-2 rounded-md bg-yellow-500 hover:bg-yellow-600">Sign Up</a>
      <?php endif; ?>
    </div>
  </nav>

  <!-- Container: grid with 3 cards per row -->
  <div class="max-w-6xl mx-auto mt-8 grid gap-6 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 px-4">
    <?php while($row = $result->fetch_assoc()): ?>
      <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition flex flex-col">
        <h2 class="text-xl font-bold text-gray-800"><?= htmlspecialchars($row['title']) ?></h2>
        <p class="mt-2 text-gray-600 flex-grow"><?= htmlspecialchars($row['snippet']) ?>...</p>
        <p class="mt-3 text-sm text-gray-500">By <span class="font-medium"><?= htmlspecialchars($row['name']) ?></span> on <?= $row['created_at'] ?></p>
        <a href="view_post.php?id=<?= $row['id'] ?>" 
           class="mt-4 inline-block bg-orange-500 text-white px-4 py-2 rounded-md hover:bg-orange-600 transition text-center">
           Read More
        </a>
      </div>
    <?php endwhile; ?>
  </div>

</body>
</html>
