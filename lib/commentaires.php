<?php
function getCommentaires(PDO $pdo, int $articleId): array
{
    $query = $pdo->prepare(
        "SELECT commentaires.content, commentaires.created_at, users.first_name
         FROM commentaires
         JOIN users ON commentaires.user_id = users.id
         WHERE commentaires.article_id = :article_id
         ORDER BY commentaires.id DESC"
    );

    $query->bindValue(":article_id", $articleId, PDO::PARAM_INT);
    $query->execute();

    $commentaires = $query->fetchAll(PDO::FETCH_ASSOC);
    return $commentaires;
}

function ajouterCommentaire(PDO $pdo, int $articleId, int $userId, string $contenu): bool
{
    $query = $pdo->prepare(
        "INSERT INTO commentaires (article_id, user_id, content)
         VALUES (:article_id, :user_id, :contenu)"
    );

    $query->bindValue(":article_id", $articleId, PDO::PARAM_INT);
    $query->bindValue(":user_id", $userId, PDO::PARAM_INT);
    $query->bindValue(":contenu", $contenu);

    return $query->execute();
}