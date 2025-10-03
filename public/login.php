<?php
// login.php
session_start();
include __DIR__ . '/config/db.php'; // connexion PDO $conn

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Veuillez remplir tous les champs.";
    } else {
        try {
            $stmt = $conn->prepare("SELECT * FROM admin WHERE username = :username LIMIT 1");
            $stmt->execute([':username' => $username]);
            $admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin'] = $admin['username'];
                header('Location: admin.php');
                exit();
            } else {
                $error = "Nom d'utilisateur ou mot de passe incorrect.";
            }
        } catch (PDOException $e) {
            $error = "Erreur de connexion à la base : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Connexion Admin - Physio Phelms</title>
<style>
  :root { --dark:#0d3323; --dark-semi:rgba(0,60,40,0.95); --accent:#56d38c; --btn:#3a6f58; --btn-hover:#2f5745; }
  html,body{height:100%;margin:0;font-family:Arial,sans-serif;display:flex;align-items:center;justify-content:center;background:var(--dark);color:#fff;}
  body{background-image:url('img/toile-de-fond-texture-planche-de-bois-peint.jpg');background-size:cover;background-position:center;}
  .card{width:360px;max-width:95%;background:var(--dark-semi);border-radius:16px;padding:28px;text-align:center;box-shadow:0 10px 30px rgba(0,0,0,0.45);}
  .card .logo img{width:100px;margin-bottom:14px;border-radius:8px;object-fit:cover;}
  .card h1{margin:0 0 12px;font-size:20px;color:var(--accent);}
  .card p.lead{margin:0 0 18px;color:#e6f7e9;font-size:14px;}
  .form-group{text-align:left;margin-bottom:12px;}
  label{display:block;font-weight:700;font-size:13px;color:#fff;margin-bottom:6px;}
  input[type="text"], input[type="password"]{width:100%;padding:10px 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.06);background: rgba(13,51,35,0.35);color:#fff;outline:none;}
  .btn{width:100%;padding:12px;border-radius:10px;background:var(--btn);color:#fff;font-weight:700;border:none;cursor:pointer;margin-top:8px;}
  .btn:hover{background:var(--btn-hover);}
  .error{margin-top:12px;color:#ffb4b4;font-size:14px;}
</style>
</head>
<body>
  <div class="card">
    <div class="logo">
      <img src="img/IMG_3858.JPG" alt="Logo Physio Phelms">
    </div>
    <h1>Connexion Administrateur</h1>
    <p class="lead">Accédez à l'espace d'administration</p>
    <?php if (!empty($error)): ?>
      <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" autocomplete="off">
      <div class="form-group">
        <label for="username">Nom d'utilisateur</label>
        <input id="username" name="username" type="text" required>
      </div>
      <div class="form-group">
        <label for="password">Mot de passe</label>
        <input id="password" name="password" type="password" required>
      </div>
      <button class="btn" type="submit">Se connecter</button>
    </form>
  </div>
</body>
</html>
