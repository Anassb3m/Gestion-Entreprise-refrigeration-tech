<!doctype html>
<html lang="fr"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Visite interactive · Azur Froid</title>
<style>
*{box-sizing:border-box}body{margin:0;background:radial-gradient(ellipse at top left,#d6efeb,transparent 65%),#f5f7f7;color:#123545;font:16px/1.55 system-ui;min-height:100svh;display:grid;place-items:center}
main{max-width:800px;padding:32px 22px}header{display:flex;gap:12px;align-items:center;font-weight:700}header b{background:#00766d;color:white;padding:9px 11px;border-radius:12px}header small{margin-left:auto;color:#00766d}
h1{font-size:clamp(32px,6vw,54px);line-height:1.08;letter-spacing:-.05em;margin:42px 0 16px}p{max-width:590px;color:#435d68}form{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin:30px 0}
button{background:white;color:inherit;border:1px solid #d0e1e2;border-radius:20px;padding:25px;text-align:left;font:inherit;cursor:pointer;display:flex;flex-direction:column;gap:12px;box-shadow:0 10px 25px #13374308}button:first-child{background:#113847;color:white;border-color:#113847}button:hover,button:focus-visible{outline:3px solid #159e91;outline-offset:3px}strong{font-size:22px}span{font-weight:700;color:#00766d;margin-top:auto;padding-top:12px}button:first-child span{color:#89ebdb}footer{font-size:14px;color:#49636c}
@media(max-width:580px){form{grid-template-columns:1fr;margin:20px 0}button{padding:18px;gap:6px}h1{margin-top:28px}header small{font-size:11px}}
</style></head><body><main>
<header><b>AF</b> Azur Froid <small>Visite interactive</small></header>
<h1>Une panne, deux points de vue.</h1>
<p>La chambre froide du Marché Safran est en panne. Choisissez votre rôle pour découvrir le travail de l’équipe.</p>
<form action="{{ route('demo.enter') }}" method="post">@csrf
<button name="role" value="manager"><strong>Responsable</strong>Planifiez le dépannage, suivez les interventions et consultez les factures.<span>Ouvrir le tableau de bord →</span></button>
<button name="role" value="salma"><strong>Technicienne</strong>Retrouvez les visites de Salma, les pièces utilisées et les rapports sur le terrain.<span>Voir mes interventions →</span></button>
</form>
<footer>Pour changer de rôle, cliquez sur « Quitter ». Cet espace de démonstration est partagé. Utilisez uniquement des données fictives.</footer>
</main></body></html>
