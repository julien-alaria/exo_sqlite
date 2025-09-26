<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

try {
    // $pdo = new PDO("mysql:host=localhost;dbname=cdpi", 'root', '1234');
    $pdo = new PDO("sqlite:db.sqlite");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // $pdo->exec("CREATE TABLE IF NOT EXISTS grades (
    // id INTEGER PRIMARY KEY AUTOINCREMENT,
    // student TEXT NOT NULL,
    // grade TEXT NOT NULL
    // )");

    if (isset($_GET['delete'])) {
        $id = $_GET['delete'];

        $stmt = $pdo->prepare("DELETE FROM grades WHERE id = ?");
        $stmt->execute([$id]);
    }

    if (isset($_POST['id_update']) && isset($_POST['name_update']) && isset($_POST['grade_update'])) {
        $idUpdate = htmlspecialchars(trim($_POST['id_update']));
        $nameUpdate = htmlspecialchars(trim($_POST['name_update']));
        $gradeUpdate = htmlspecialchars(trim($_POST['grade_update']));

        $stmt = $pdo->prepare("UPDATE grades SET student = ?, grade = ? WHERE id = ?");
        $stmt->execute([$nameUpdate, $gradeUpdate, $idUpdate]);
    }

    if (isset($_POST['name']) && isset($_POST['grade'])) {
        $nom = htmlspecialchars(trim($_POST['name']));
        $note = htmlspecialchars(trim($_POST['grade']));

        $stmt = $pdo->prepare("INSERT INTO grades (student, grade)  VALUES (?, ?)");
        $stmt->execute([$nom, $note]);
    }

    $stmt = $pdo->prepare("SELECT * FROM grades");
    $stmt->execute();
    $grades = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<ul>";
    foreach($grades as $grade) {
        echo "ID " . $grade['id'] . " : " . $grade['student'] . " : " . $grade['grade'] . "<li> <a href='?delete=" . $grade['id'] . "'>Supprimer</a></li>";
    }
    echo "</ul>";

} catch(PDOException $e) {
    echo "Erreur de connection" . $e->getMessage();
}

?>

<form action="" method="post">
    <fieldset>
        <legend>Enregistrement en base de donnée :</legend>

        <label for="name">Nom de l'étudiant</label>
        <input type="text" id="name" name="name">

        <label for="grade">Note de l'étudiant</label>
        <input type="text" id="grade" name="grade">

        <input type="submit" value="valider">
    </fieldset>
</form>

<form action="" method="post">
    <fieldset>
        <legend>Mise à jour Utilisateur</legend>

        <label for="id_update">ID à update</label>
        <input type="text" id="id_update" name="id_update">

        <label for="name_update">Nom de l'étudiant</label>
        <input type="text" id="name_update" name="name_update">

        <label for="grade_update">Note de l'étudiant</label>
        <input type="text" id="grade_update" name="grade_update">

        <input type="submit" value="valider">
    </fieldset>
</form>