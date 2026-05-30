<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Employé</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #0f0e0c;
            --cream: #f5f0e8;
            --gold: #c9a84c;
            --gold-light: #e8d5a0;
            --rust: #8b3a2a;
            --sage: #4a5c4e;
            --paper: #faf7f2;
            --border: #d4c8b0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: var(--cream);
            background-image:
                radial-gradient(ellipse at 20% 50%, rgba(201,168,76,0.08) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(74,92,78,0.06) 0%, transparent 50%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px 20px;
            font-family: 'DM Sans', sans-serif;
        }

        .card {
            background: var(--paper);
            border: 1px solid var(--border);
            width: 100%;
            max-width: 560px;
            box-shadow:
                0 2px 4px rgba(15,14,12,0.04),
                0 8px 32px rgba(15,14,12,0.08),
                0 24px 64px rgba(15,14,12,0.06);
            animation: riseIn 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        @keyframes riseIn {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .card::before {
            content: '';
            display: block;
            height: 4px;
            background: linear-gradient(90deg, var(--sage), var(--gold), var(--rust));
        }

        /* Header */
        .card-header {
            padding: 32px 48px 28px;
            border-bottom: 1px solid var(--border);
            position: relative;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
        }

        .card-header::after {
            content: '◆';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--paper);
            color: var(--gold);
            font-size: 12px;
            padding: 0 8px;
        }

        .label-top {
            font-size: 10px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold);
            font-weight: 500;
            margin-bottom: 6px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            color: var(--ink);
            font-weight: 700;
            line-height: 1.1;
        }

        h1 span { color: var(--rust); }

        .mat-badge {
            font-size: 11px;
            letter-spacing: 0.12em;
            font-family: 'Playfair Display', serif;
            color: var(--gold);
            background: rgba(201,168,76,0.1);
            border: 1px solid rgba(201,168,76,0.3);
            padding: 6px 14px;
            white-space: nowrap;
        }

        /* Body */
        .card-body { padding: 40px 48px 44px; }

        .field-group {
            margin-bottom: 24px;
            animation: fadeSlide 0.5s cubic-bezier(0.16,1,0.3,1) both;
        }

        .field-group:nth-child(1) { animation-delay: 0.08s; }
        .field-group:nth-child(2) { animation-delay: 0.13s; }
        .field-group:nth-child(3) { animation-delay: 0.18s; }
        .field-group:nth-child(4) { animation-delay: 0.23s; }
        .field-group:nth-child(5) { animation-delay: 0.28s; }

        @keyframes fadeSlide {
            from { opacity: 0; transform: translateX(-12px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        .field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        label {
            display: block;
            font-size: 10px;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--sage);
            font-weight: 500;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 12px 16px;
            background: white;
            border: 1px solid var(--border);
            border-bottom: 2px solid var(--border);
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            color: var(--ink);
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            -webkit-appearance: none;
            appearance: none;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus {
            border-color: var(--gold);
            border-bottom-color: var(--gold);
            box-shadow: 0 4px 12px rgba(201,168,76,0.12);
        }

        /* Readonly matricule */
        input[readonly] {
            background: var(--cream);
            color: var(--gold);
            font-family: 'Playfair Display', serif;
            font-size: 14px;
            border-color: rgba(201,168,76,0.3);
            cursor: not-allowed;
        }

        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%23c9a84c' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 40px;
            cursor: pointer;
        }

        /* Radio group */
        .radio-wrapper {
            display: flex;
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .radio-option { flex: 1; position: relative; }

        .radio-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0; height: 0;
        }

        .radio-option label {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            cursor: pointer;
            font-size: 13px;
            letter-spacing: 0.1em;
            background: white;
            transition: background 0.2s, color 0.2s;
            margin-bottom: 0;
            gap: 6px;
            color: #888;
        }

        .radio-option:first-child label { border-right: 1px solid var(--border); }

        .radio-option input[type="radio"]:checked + label {
            background: var(--ink);
            color: var(--gold);
        }

        .radio-icon { font-size: 16px; }

        /* Divider */
        .divider {
            height: 1px;
            background: var(--border);
            margin: 32px 0;
        }

        /* Buttons */
        .btn-row {
            display: flex;
            gap: 12px;
            margin-top: 32px;
        }

        .btn-submit {
            flex: 1;
            padding: 14px 24px;
            background: var(--sage);
            color: white;
            border: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
        }

        .btn-submit:hover {
            background: var(--ink);
            color: var(--gold);
            transform: translateY(-1px);
        }

        .btn-submit:active { transform: translateY(0); }

        .btn-reset {
            padding: 14px 24px;
            background: transparent;
            color: var(--ink);
            border: 1px solid var(--border);
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            font-weight: 400;
            cursor: pointer;
            transition: border-color 0.2s, color 0.2s;
        }

        .btn-reset:hover { border-color: var(--rust); color: var(--rust); }

        /* Footer */
        .card-footer {
            padding: 16px 48px 24px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-footer span {
            font-size: 11px;
            color: #bbb;
            letter-spacing: 0.05em;
        }

        .dot {
            width: 4px; height: 4px;
            border-radius: 50%;
            background: var(--gold);
            opacity: 0.6;
        }

        /* Back link */
        .back-link {
            margin-top: 24px;
            font-size: 11px;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--sage);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            opacity: 0.7;
            transition: opacity 0.2s;
        }

        .back-link:hover { opacity: 1; }

        @media (max-width: 480px) {
            .card-header, .card-body, .card-footer { padding-left: 24px; padding-right: 24px; }
            .card-header { flex-direction: column; gap: 12px; }
            .field-row { grid-template-columns: 1fr; }
            h1 { font-size: 24px; }
        }
    </style>
</head>
<body>

<?php
$host   = "localhost";
$BD     = "pinkie";
$user   = "root";
$MD     = "";
$matupd = $_GET["mat"];

$conex       = new PDO("mysql:host=$host;dbname=$BD;port=3307", $user, $MD);
$info        = $conex->query("SELECT * FROM employes WHERE mat=$matupd");
$infopersonne = $info->fetch();
?>

<div class="card">

    <div class="card-header">
        <div>
            <div class="label-top">Ressources Humaines</div>
            <h1>Modifier <span>Employé</span></h1>
        </div>
        <div class="mat-badge"># <?= htmlspecialchars($infopersonne["mat"]) ?></div>
    </div>

    <div class="card-body">
        <form action="modifystep2.php" method="post">

            <div class="field-group">
                <label for="mat">Matricule</label>
                <input type="number" id="mat" name="mat" readonly
                       value="<?= htmlspecialchars($infopersonne["mat"]) ?>">
            </div>

            <div class="field-group field-row">
                <div>
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom"
                           value="<?= htmlspecialchars($infopersonne["nom"]) ?>">
                </div>
                <div>
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom"
                           value="<?= htmlspecialchars($infopersonne["prenom"]) ?>">
                </div>
            </div>

            <div class="field-group">
                <label for="salaire">Salaire (MAD)</label>
                <input type="number" id="salaire" name="salaire"
                       value="<?= htmlspecialchars($infopersonne["salaire"]) ?>">
            </div>

            <div class="field-group">
                <label>Sexe</label>
                <div class="radio-wrapper">
                    <div class="radio-option">
                        <input type="radio" id="male" name="sexe" value="Male"
                               <?= ($infopersonne["sexe"] == "Male") ? "checked" : "" ?>>
                        <label for="male">
                            <span class="radio-icon">♂</span> Masculin
                        </label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="female" name="sexe" value="Female"
                               <?= ($infopersonne["sexe"] == "Female") ? "checked" : "" ?>>
                        <label for="female">
                            <span class="radio-icon">♀</span> Féminin
                        </label>
                    </div>
                </div>
            </div>

            <div class="field-group">
                <label for="poste">Poste</label>
                <select id="poste" name="poste">
                    <option value="big"   <?= ($infopersonne["poste"] == "big")   ? "selected" : "" ?>>Grand Cadre</option>
                    <option value="small" <?= ($infopersonne["poste"] == "small") ? "selected" : "" ?>>Petit Cadre</option>
                </select>
            </div>

            <div class="divider"></div>

            <div class="btn-row">
                <button type="submit" class="btn-submit">✓ Enregistrer</button>
                <button type="reset"  class="btn-reset">Annuler</button>
            </div>

        </form>
    </div>

    <div class="card-footer">
        <div class="dot"></div>
        <span>Modification en cours</span>
        <div class="dot"></div>
        <span>Données confidentielles</span>
    </div>

</div>

<a href="affichage.php" class="back-link">← Retour à la liste</a>

</body>
</html>