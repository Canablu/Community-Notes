<?php
session_start();
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: ../index.php");
    exit();
}

$file = 'posts.txt';

// Function to save posts to file
function savePosts($posts) {
    global $file;
    file_put_contents($file, implode(PHP_EOL, $posts) . PHP_EOL);
}

// Function to check for banned words
function containsBannedWord($text) {
    $bannedWords = ["badword1", "badword2", "badword3"]; 
    foreach ($bannedWords as $word) {
        if (stripos($text, $word) !== false) {
            return true; 
        }
    }
    return false;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (file_exists($file)) {
        $posts = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    }

    // Handle post submission
    if (isset($_POST['post_content']) && !empty(trim($_POST['post_content']))) {
        $postContent = trim($_POST['post_content']);

        // Check for banned words before saving
        if (containsBannedWord($postContent)) {
            $error = "Your post contains inappropriate words and was not uploaded.";
        } else {
            $newPost = $_SESSION['username'] . "|" . $postContent . "|0|0";
            $posts[] = $newPost;
            savePosts($posts);
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        }
    }

    // Handle likes/dislikes
    if (isset($_POST['up']) || isset($_POST['down'])) {
        $index = isset($_POST['up']) ? (int)$_POST['up'] : (int)$_POST['down'];

        if (isset($posts[$index])) {
            $postParts = explode("|", $posts[$index]);

            if (count($postParts) === 4) {
                $username = $postParts[0];
                $content = $postParts[1];
                $likes = (int)$postParts[2];
                $dislikes = (int)$postParts[3];

                if (isset($_POST['up'])) {
                    $likes++;
                    $posts[$index] = "{$username}|{$content}|$likes|$dislikes";

                    // Move post up in the list
                    if ($index > 0) {
                        $temp = $posts[$index];
                        $posts[$index] = $posts[$index - 1];
                        $posts[$index - 1] = $temp;
                    }
                } elseif (isset($_POST['down'])) {
                    $dislikes++;
                    $posts[$index] = "{$username}|{$content}|$likes|$dislikes";

                    // Move post down in the list
                    if ($index < count($posts) - 1) {
                        $temp = $posts[$index];
                        $posts[$index] = $posts[$index + 1];
                        $posts[$index + 1] = $temp;
                    }
                }

                savePosts($posts);
            }
        }

        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

$posts = file_exists($file) ? file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Post</title>
    <link rel="stylesheet" href="comnotex.css">
</head>
<body>
<h1 class="submit-title">Welcome, <?= $_SESSION['username'] ?? "Guest" ?></h1>

<h2 class="submit-title">Submit Your Post</h2>
<form method="POST" class="post-form">
    <textarea class="post-textarea" name="post_content" rows="4" cols="50" placeholder="Write your post here..." required></textarea><br>
    <button type="submit" class="submit-btn">Submit</button>
</form>

<?php if (!empty($error)): ?>
    <p class="error-message"><?= $error ?></p>
<?php endif; ?>

<h1 class="all-posts-title">All Posts</h1>
<?php if (!empty($posts)): ?>
<table class="posts-table">
    <?php foreach ($posts as $index => $post): ?>
        <?php 
            // Split the data by "|" to get username, post content, likes, and dislikes
            $postParts = explode("|", $post);
            $username = htmlspecialchars($postParts[0], ENT_QUOTES, 'UTF-8');
            $content = htmlspecialchars($postParts[1], ENT_QUOTES, 'UTF-8');
            $likes = isset($postParts[2]) ? (int)$postParts[2] : 0;
            $dislikes = isset($postParts[3]) ? (int)$postParts[3] : 0;
        ?>
        <tr class="post-row">
            <!-- Display Username in its own column -->
            <td class="post-username"><strong><?= $username ?></strong></td>
            <!-- Display Post Content in the second column -->
            <td class="post-content"><?= $content ?></td>
            <td>
                <form action="" method="post" style="display:inline;">
                    <button class="like-btn" type="submit" name="up" value="<?= $index ?>">👍 Like (<?= $likes ?>)</button>
                </form>
            </td>
            <td>
                <form action="" method="post" style="display:inline;">
                    <button class="dislike-btn" type="submit" name="down" value="<?= $index ?>">👎 Dislike (<?= $dislikes ?>)</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php else: ?>
    <p class="no-posts-msg">No posts available</p>
<?php endif; ?>

<div class="logout-container">
    <form action="logout.php" method="POST">
        <button type="submit" class="logout-link">Log Out</button>
    </form>
</div>

<footer>
  <hr>
    <p>by: Salwanetta, Putri, Salsa, Artanti, Steven, Fathan</p>
  </hr>
</footer>
</body>
</html>