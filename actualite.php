<?php
require_once __DIR__ . "/lib/config.php";
require_once __DIR__ . "/lib/session.php";
require_once __DIR__ . "/lib/pdo.php";
require_once __DIR__ . "/lib/article.php";
require_once __DIR__ . "/lib/commentaires.php";

//@todo On doit récupérer l'id en paramètre d'url et appeler la fonction getArticleById récupérer l'article
$article = false;

if (isset($_GET["id"]) && is_string($_GET["id"]) && ctype_digit($_GET["id"])) {
    $article = getArticleById($pdo, (int) $_GET["id"]);
}

$errors = [];
$commentairess = [];
$content = "";
$isConnected = isset($_SESSION["user"]["id"]);

if ($article) {
    $articleId = (int) $article["id"];

    if ($isConnected && !isset($_SESSION["comment_token"])) {
        $_SESSION["comment_token"] = bin2hex(random_bytes(32));
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["content"]) && is_string($_POST["content"])) {
            $content = trim($_POST["content"]);
        }

        $token = $_POST["comment_token"] ?? "";

        if (!$isConnected) {
            $errors[] = "Connecte-toi pour ajouter un commentaire.";
        } elseif (!is_string($token) || !hash_equals($_SESSION["comment_token"], $token)) {
            $errors[] = "Recharge la page avant de publier ton commentaire.";
        } elseif ($content === "") {
            $errors[] = "Écris un commentaire avant de le publier.";
        } elseif (strlen($content) > 65535) {
            $errors[] = "Ton commentaire est trop long.";
        } else {
            try {
                $saved = $saved = ajouterCommentaire(
                    $pdo,
                    $articleId,
                    (int) $_SESSION["user"]["id"],
                    $content
                );
            } catch (PDOException $e) {
                $saved = false;
            }

            if ($saved) {
                header("Location: actualite.php?id=" . $articleId . "#commentaires", true, 303);
                exit;
            }

            $errors[] = "Le commentaire n'a pas pu être enregistré.";
        }
    }

    $commentaires = getCommentaires($pdo, $articleId);

    if ($article["image"] === null || $article["image"] === "") {
        $imagePath = "assets/images/default-article.jpg";
    } else {
        $imagePath = "uploads/articles/" . $article["image"];
    }
}

require_once __DIR__ . "/templates/header.php";
?>

<?php if ($article) { ?>
    <div class="row flex-lg-row-reverse align-items-center g-5 py-5">
        <div class="col-10 col-sm-8 col-lg-6">
            <img src="<?= htmlspecialchars($imagePath) ?>"
                 class="d-block mx-lg-auto img-fluid"
                 alt="<?= htmlspecialchars($article["title"]) ?>"
                 width="700" height="500" loading="lazy">
        </div>

        <div class="col-lg-6">
            <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3">
                <?= htmlspecialchars($article["title"]) ?>
            </h1>
            <p class="lead"><?= htmlspecialchars($article["content"]) ?></p>
        </div>
    </div>

    <h2 class="text-black">Commentaires</h2>
        <?php foreach ($errors as $error) { ?>
            <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error) ?>
            </div>
        <?php } ?>

        <?php if ($isConnected) { ?>
            <form method="post"
            action="actualite.php?id=<?= $articleId ?>#commentaires"
            class="mb-4">

            <input type="hidden" name="comment_token"
            value="<?= htmlspecialchars($_SESSION["comment_token"]) ?>">

            <div class="mb-3">
                    <label for="content" class="form-label">Ton commentaire</label>
                    <textarea id="content" name="content" class="form-control"
                              rows="3" required><?= htmlspecialchars($content) ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Publier</button>
            </form>
        <?php } else { ?>
            <p><a href="login.php">Connecte-toi</a> pour ajouter un commentaire.</p>
        <?php } ?>

        <?php if (empty($commentaires)) { ?>
        <p>Aucun commentaire pour le moment.</p>
        <?php } ?>
        <?php foreach ($commentaires as $comment) { ?>
            <div class="border-top py-3">
            <strong><?= htmlspecialchars($comment["first_name"]) ?></strong>
            <small class="text-muted">
                <?= htmlspecialchars($comment["created_at"]) ?>
            </small>
            <p class="mt-2 mb-0"><?= nl2br(htmlspecialchars($comment["content"])) ?></p>
            </div>
        <?php } ?>
    </section>
<?php } else { ?>
    <h1>Article introuvable</h1>
<?php } ?>

<?php require_once __DIR__ . "/templates/footer.php"; ?>