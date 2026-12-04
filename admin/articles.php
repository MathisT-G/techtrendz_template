<?php
require_once __DIR__ . "/../lib/config.php";
require_once __DIR__ . "/../lib/session.php";
adminOnly();

require_once __DIR__ . "/../lib/pdo.php";
require_once __DIR__ . "/../lib/article.php";
require_once __DIR__ . "/templates/header.php";

/*
@todo décommenter ce code une fois toutes les fonctions codées
*/
if (isset($_GET['page'])) {
    $page = (int) $_GET['page'];
} else {
    $page = 1;
}

$totalArticles = getTotalArticles($pdo);
$totalPages = (int) ceil($totalArticles / _ADMIN_ITEM_PER_PAGE_);
$page = max(1, min($page, $totalPages));

$articles = getArticles($pdo, _ADMIN_ITEM_PER_PAGE_, $page);
?>

<!-- @todo coder la boucle foreach pour afficher les articles -->
<h1 class="display-5 fw-bold text-body-emphasis">Articles</h1>

<div class="d-flex gap-2 py-5">
    <a class="btn btn-primary" href="article.php">Ajouter un article</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Titre</th>
            <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($articles as $article) { ?>
            <tr>
                <th scope="row"><?= (int) $article['id'] ?></th>
                <td><?= htmlspecialchars($article['title']) ?></td>
                <td>
                    <a href="article.php?id=<?= (int) $article['id'] ?>">Modifier</a>
                    |
                    <a href="article_delete.php?id=<?= (int) $article['id'] ?>"
                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
                        Supprimer
                    </a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<!-- @todo coder la boucle foreach pour gérer les pages -->
<?php if ($totalPages > 1) { ?>
    <nav aria-label="Pagination des articles">
        <ul class="pagination">
            <?php foreach (range(1, $totalPages) as $numeroPage) { ?>
                <li class="page-item <?= $numeroPage === $page ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $numeroPage ?>">
                        <?= $numeroPage ?>
                    </a>
                </li>
            <?php } ?>
        </ul>
    </nav>
<?php } ?>

<?php require_once __DIR__ . "/templates/footer.php"; ?>