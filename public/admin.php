<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

include __DIR__ . '/config/db.php'; // $conn

try {
    $stmt = $conn->query("SELECT * FROM participants ORDER BY date_inscription DESC");
    $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $participants = [];
    $sqlError = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Admin - Physio Phelms</title>
<style>
:root{--dark:#0d3323;--dark-semi:rgba(0,60,40,0.95);--accent:#56d38c;--btn:#3a6f58;--btn-hover:#2f5745;}
html,body{margin:0;font-family:Arial,sans-serif;background:var(--dark);color:#fff;}
body{padding:28px;background-image:url('img/toile-de-fond-texture-planche-de-bois-peint.jpg');background-size:cover;background-position:center;}
.wrap{max-width:1100px;margin:0 auto;background:var(--dark-semi);border-radius:14px;padding:20px;box-shadow:0 12px 30px rgba(0,0,0,0.45);}
.top{display:flex;align-items:center;gap:16px;margin-bottom:14px;}
.logo img{width:84px;border-radius:8px;}
h1{margin:0;color:var(--accent);font-size:22px;}
.actions{margin-left:auto;}
.btn{background:var(--btn);color:#fff;padding:8px 12px;border-radius:8px;text-decoration:none;font-weight:700;}
.btn:hover{background:var(--btn-hover);}
.table-wrap{overflow:auto;margin-top:14px;}
table{width:100%;border-collapse:collapse;min-width:720px;}
th,td{padding:12px 10px;border-bottom:1px solid rgba(255,255,255,0.06);text-align:left;}
th{background: rgba(58,111,88,0.18);color:#fff;font-weight:700;}
tr:nth-child(even){background: rgba(255,255,255,0.02);}
.small{font-size:13px;color:#dbeee0;}
.note{color:#ffb4b4;margin-top:8px;}
</style>
</head>
<body>
<div class="wrap">
  <div class="top">
    <div class="logo"><img src="img/IMG_3858.JPG" alt="Logo"></div>
    <div>
      <h1>Tableau de bord — Physio Phelms</h1>
      <div class="small">Connecté en tant que <?= htmlspecialchars($_SESSION['admin']) ?></div>
    </div>
    <div class="actions">
      <a class="btn" href="logout.php">Déconnexion</a>
    </div>
  </div>

  <?php if (!empty($sqlError)): ?>
    <div class="note">Erreur SQL : <?= htmlspecialchars($sqlError) ?></div>
  <?php endif; ?>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Entreprise</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($participants)): ?>
          <tr><td colspan="5" class="small">Aucun participant trouvé.</td></tr>
        <?php else: ?>
          <?php foreach($participants as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['id']) ?></td>
            <td><?= htmlspecialchars($p['nom'] ?? '') ?></td>
            <td><?= htmlspecialchars($p['prenom'] ?? '') ?></td>
            <td><?= htmlspecialchars($p['entreprise'] ?? '') ?></td>
            <td><?= htmlspecialchars($p['date_inscription'] ?? '') ?></td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
