<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (
    !isset($_SESSION["brukerid"]) ||
    ($_SESSION["rolle"] ?? "") !== "admin"
) {
    if (!headers_sent()) {
        header("Location: /bergenails/login2.php");
    }

    exit("Du må være innlogget som administrator.");
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$adminKontrollDb = new mysqli(
    "localhost",
    "root",
    "",
    "neglesalong"
);

$adminKontrollDb->set_charset("utf8mb4");

$adminKontrollId = (int) $_SESSION["brukerid"];

$adminKontrollStmt = $adminKontrollDb->prepare(
    "SELECT ansattID
     FROM ansatt
     WHERE ansattID = ?
       AND rolle = 'admin'
     LIMIT 1"
);

$adminKontrollStmt->bind_param("i", $adminKontrollId);
$adminKontrollStmt->execute();

$adminKontrollGyldig =
    $adminKontrollStmt->get_result()->fetch_assoc() !== null;

$adminKontrollStmt->close();
$adminKontrollDb->close();

if (!$adminKontrollGyldig) {
    $_SESSION = [];

    if (!headers_sent()) {
        session_regenerate_id(true);
        header("Location: /bergenails/login2.php");
    }

    exit("Du har ikke administratortilgang.");
}