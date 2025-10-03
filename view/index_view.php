<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Invitation - Physio Phelms</title>
<style>
body {
  margin:0;
  font-family:Arial,sans-serif;
  background-color:#0d3323;
  background-image:url('img/toile-de-fond-texture-planche-de-bois-peint.jpg');
  background-size:cover;
  background-position:center;
  display:flex;
  justify-content:center;
  align-items:center;
  min-height:100vh;
  color:#fff;
  
}
.card {
  background: rgba(0,60,40,0.9);
  border-radius:20px;
  padding:30px;
  max-width:380px;
  text-align:center;
  box-shadow:0 4px 12px rgba(0,0,0,0.4);
}
.logo img { width:100px; margin-bottom:20px; }
.title { color:#56d38c; font-size:20px; font-weight:bold; margin-bottom:20px; }
.content { font-size:16px; line-height:1.6; margin-bottom:25px; }
.btn { display:inline-block; background:#3a6f58; color:#fff; text-decoration:none; padding:12px 28px; border-radius:12px; font-weight:bold; transition:0.3s; cursor:pointer; }
.btn:hover { background:#2f5745; }
.form-container { display:none; margin-top:20px; text-align:left; }
.form-container label { display:block; margin:10px 0 5px; font-weight:bold; color:#ddd; }
.form-container input { width:100%; padding:10px; border-radius:8px; border:none; margin-bottom:15px; }
.form-container button { background:#56d38c; color:#fff; border:none; padding:12px; border-radius:8px; font-weight:bold; cursor:pointer; width:100%; }
.form-container button:hover { background:#45a673; }
</style>
</head>
<body>
<div class="card">
  <div class="logo">
    <img src="img/IMG_3858.JPG" alt="Physio Phelms">
  </div>
  <div class="title">Santé et Bien-être</div>
  <div class="content">
Tu veux, toi aussi, faire partie de la solution avec Physiophelms ?

Notre premier séminaire t’ouvre ses portes : partage, échange, impact.
Inscris-toi vite et confirme ta participation !
  </div>
  <button class="btn" id="btnRepondre">Répondre</button>

  <div class="form-container" id="formContainer">
    <form action="index.php" method="POST">
      <label for="nom">Nom *</label>
      <input type="text" id="nom" name="nom" required>
      <label for="prenom">Prénom *</label>
      <input type="text" id="prenom" name="prenom" required>
      <label for="entreprise">Entreprise (optionnel)</label>
      <input type="text" id="entreprise" name="entreprise">
      <button type="submit">Envoyer ma réponse</button>
    </form>
  </div>
</div>
<script>
document.getElementById('btnRepondre').addEventListener('click', function() {
  document.getElementById('formContainer').style.display='block';
  this.style.display='none';
});
</script>
</body>
</html>
