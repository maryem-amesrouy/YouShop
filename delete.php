<?php 
require __DIR__ . '/db.php';
    // if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    //     http_response_code(405);
    //     exit;
    //     }
var_dump ($_POST['id']);
        // $id = filtet_input(INPUT_POST ,'id', filtet_validate_int);
        // if (!$id || !$id <1) exit ('Identifiant invalide');
        // $sql= "DELETE FROM categorie WHERE id = ?";
        $id = $_POST['id'];
        $stmt=$pdo->prepare('DELETE FROM categorie WHERE id = ?');
        $stmt->execute([$id]);
        // if ($stmt->rowCount() === 0) {
        //     http_response_code(404);
        //     exit('Produit introuvable');
        //     }
        header('location : index.php');
        exit;
 
    

?>


<!-- require __DIR__ . '/database.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
http_response_code(405);
exit;
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) exit('Identifiant invalide');
$stmt = $pdo->prepare('DELETE FROM produits WHERE id = ?');
$stmt->execute([$id]);
if ($stmt->rowCount() === 0) {
http_response_code(404);
exit('Produit introuvable');
}
header('Location: index.php');
exit; -->

<!-- 
        $id = $_POST['id'];

    $sql = "DELETE FROM tags WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    header('Location: tags.php');
    exit; -->
