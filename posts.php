<?php
session_start();
require_once('db.php');

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];


// Update Post (Inline)
if (isset($_POST['update_post'])) {
    $postId = intval($_POST['post_id']);
    $content = htmlspecialchars(trim($_POST['content']));
    if ($postId > 0 && !empty($content)) {
        $update = $pdo->prepare("UPDATE posts SET contenu = ? WHERE id = ?");
        $update->execute([$content, $postId]);
    }
    header("Location: posts.php");
    exit;
}

// Delete Post
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $delete = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $delete->execute([$delete_id]);
    header("Location: posts.php");
    exit;
}

$posts = $pdo->query("SELECT * FROM posts ORDER BY date_post DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fil d'actualité</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"/>
    <link href="assets/styles.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css"/>
</head>
<body class="bg-white">

<div class="dashboard-content">
    <div class="row">
        <div class="col-lg-6 mx-auto border-start border-end p-0 bg-white min-vh-100 shadow-sm">
            
            <!-- Sticky Header -->
            <div class="sticky-top bg-white bg-opacity-75 backdrop-blur border-bottom p-3" style="backdrop-filter: blur(8px);">
                <h5 class="fw-bold mb-0">Accueil</h5>
            </div>

            <!-- Feed -->
            <div class="posts-feed">
                <?php if (!empty($posts)): ?>
                    <?php foreach ($posts as $post): ?>
                        <div class="post-item" id="post-<?php echo $post['id']; ?>">
                            <div class="post-avatar-wrapper">
                                <img src="anonym.webp" class="post-avatar" alt="Avatar" style="object-fit: cover;">
                            </div>
                            <div class="post-content">
                                <div class="post-header">
                                    <span class="post-author">Administration</span>
                                    <span class="text-secondary opacity-50">·</span>
                                    <span class="post-time"><?php echo date('d M', strtotime($post['date_post'])); ?></span>
                                </div>
                                
                                <div class="post-text"><?php echo nl2br(htmlspecialchars($post['contenu'])); ?></div>

                                <!-- Inline Edit Form -->
                                <div class="edit-form-container">
                                    <form method="post" action="posts.php">
                                        <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                        <textarea name="content" class="form-control mb-2" rows="3"><?php echo htmlspecialchars($post['contenu']); ?></textarea>
                                        <div class="d-flex gap-2 justify-content-end">
                                            <button type="button" class="btn btn-sm btn-light rounded-pill px-3" onclick="toggleEdit(<?php echo $post['id']; ?>)">Annuler</button>
                                            <button type="submit" name="update_post" class="btn btn-sm btn-dark rounded-pill px-3">Enregistrer</button>
                                        </div>
                                    </form>
                                </div>

                                <div class="post-actions">
                                    <button class="post-action-btn" onclick="toggleEdit(<?php echo $post['id']; ?>)">
                                        <i class="bi bi-pencil-square"></i> Modifier
                                    </button>
                                    <a href="posts.php?delete=<?php echo $post['id']; ?>" 
                                       class="post-action-btn delete text-decoration-none"
                                       onclick="return confirm('Supprimer ce post ?');">
                                        <i class="bi bi-trash"></i> Supprimer
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="p-5 text-center">
                        <p class="text-secondary">Aucun post pour le moment.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<script>
function toggleEdit(id) {
    const postItem = document.getElementById('post-' + id);
    if (postItem) {
        postItem.classList.toggle('editing');
    }
}
</script>

</body>
</html>