<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Employés</title>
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
            justify-content: flex-start;
            padding: 48px 20px;
            font-family: 'DM Sans', sans-serif;
        }

        .card {
            background: var(--paper);
            border: 1px solid var(--border);
            width: 100%;
            max-width: 900px;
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
            background: linear-gradient(90deg, var(--rust), var(--gold), var(--sage));
        }

        /* Header */
        .card-header {
            padding: 32px 48px 28px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            position: relative;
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

        .count-badge {
            font-size: 11px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--sage);
            background: rgba(74,92,78,0.08);
            padding: 6px 14px;
            border: 1px solid rgba(74,92,78,0.2);
        }

        /* Table */
        .table-wrapper {
            padding: 36px 48px 40px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            border-bottom: 2px solid var(--ink);
        }

        thead th {
            font-size: 9px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--sage);
            font-weight: 500;
            padding: 0 16px 14px;
            text-align: left;
            white-space: nowrap;
        }

        thead th:first-child { padding-left: 0; }
        thead th:last-child  { padding-right: 0; text-align: right; }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
            animation: fadeSlide 0.4s cubic-bezier(0.16,1,0.3,1) both;
        }

        tbody tr:nth-child(1) { animation-delay: 0.05s; }
        tbody tr:nth-child(2) { animation-delay: 0.10s; }
        tbody tr:nth-child(3) { animation-delay: 0.15s; }
        tbody tr:nth-child(4) { animation-delay: 0.20s; }
        tbody tr:nth-child(5) { animation-delay: 0.25s; }

        @keyframes fadeSlide {
            from { opacity: 0; transform: translateX(-10px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        tbody tr:hover { background: rgba(201,168,76,0.05); }
        tbody tr:last-child { border-bottom: none; }

        tbody td {
            padding: 16px;
            font-size: 14px;
            color: var(--ink);
            vertical-align: middle;
        }

        tbody td:first-child { padding-left: 0; }
        tbody td:last-child  { padding-right: 0; }

        /* Matricule */
        .td-mat {
            font-family: 'Playfair Display', serif;
            font-size: 13px;
            color: var(--gold);
            font-weight: 700;
            letter-spacing: 0.05em;
        }

        /* Nom */
        .td-nom { font-weight: 500; }

        /* Salaire */
        .td-salaire {
            font-size: 13px;
            color: var(--sage);
            font-weight: 500;
        }

        /* Sexe badge */
        .badge-sexe {
            display: inline-block;
            font-size: 10px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 4px 10px;
            font-weight: 500;
        }

        .badge-male {
            background: rgba(74,92,78,0.1);
            color: var(--sage);
            border: 1px solid rgba(74,92,78,0.25);
        }

        .badge-female {
            background: rgba(139,58,42,0.08);
            color: var(--rust);
            border: 1px solid rgba(139,58,42,0.2);
        }

        /* Poste badge */
        .badge-poste {
            display: inline-block;
            font-size: 10px;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 4px 10px;
            background: rgba(201,168,76,0.1);
            color: #8a6d1a;
            border: 1px solid rgba(201,168,76,0.3);
            font-weight: 500;
        }

        /* Actions */
        .actions-cell {
            text-align: right;
            white-space: nowrap;
        }

        .btn-action {
            display: inline-block;
            text-decoration: none;
            font-size: 9px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            padding: 7px 14px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 500;
            transition: background 0.18s, color 0.18s, transform 0.15s;
            cursor: pointer;
        }

        .btn-update {
            background: var(--ink);
            color: var(--gold);
            border: 1px solid var(--ink);
            margin-right: 6px;
        }

        .btn-update:hover {
            background: var(--sage);
            border-color: var(--sage);
            transform: translateY(-1px);
        }

        .btn-delete {
            background: transparent;
            color: var(--rust);
            border: 1px solid rgba(139,58,42,0.35);
        }

        .btn-delete:hover {
            background: var(--rust);
            color: var(--cream);
            border-color: var(--rust);
            transform: translateY(-1px);
        }

        /* Empty state */
        .empty {
            text-align: center;
            padding: 60px 0;
            color: #bbb;
        }

        .empty-icon { font-size: 32px; margin-bottom: 12px; opacity: 0.4; }
        .empty p { font-size: 13px; letter-spacing: 0.08em; }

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

        @media (max-width: 640px) {
            .card-header, .table-wrapper, .card-footer { padding-left: 24px; padding-right: 24px; }
            .card-header { flex-direction: column; align-items: flex-start; gap: 12px; }
            h1 { font-size: 24px; }
            tbody td, thead th { padding: 12px 10px; }
        }
    </style>
</head>
<body>

<?php
$host = "localhost";
$BD   = "pinkie";
$user = "root";
$MD   = "";

$conex = new PDO("mysql:host=$host;dbname=$BD;port=3307", $user, $MD);
$info  = $conex->query("SELECT * FROM employes");
$rows  = $info->fetchAll(PDO::FETCH_ASSOC);
$count = count($rows);
?>

<div class="card">

    <div class="card-header">
        <div>
            <div class="label-top">Ressources Humaines</div>
            <h1>Liste des <span>Employés</span></h1>
        </div>
        <div class="count-badge"><?= $count ?> employé<?= $count !== 1 ? 's' : '' ?></div>
    </div>

    <div class="table-wrapper">
        <?php if ($count === 0): ?>
            <div class="empty">
                <div class="empty-icon">◇</div>
                <p>Aucun employé trouvé dans la base de données.</p>
            </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Salaire</th>
                    <th>Sexe</th>
                    <th>Poste</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                <tr>
                    <td class="td-mat">#<?= htmlspecialchars($row["mat"]) ?></td>
                    <td class="td-nom"><?= htmlspecialchars($row["nom"]) ?></td>
                    <td><?= htmlspecialchars($row["prenom"]) ?></td>
                    <td class="td-salaire"><?= number_format($row["salaire"], 2, ',', ' ') ?> MAD</td>
                    <td>
                        <?php $sexe = $row["sexe"]; ?>
                        <span class="badge-sexe <?= $sexe === 'Male' ? 'badge-male' : 'badge-female' ?>">
                            <?= $sexe === 'Male' ? '♂ M' : '♀ F' ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge-poste">
                            <?= $row["poste"] === 'big' ? 'Grand Cadre' : 'Petit Cadre' ?>
                        </span>
                    </td>
                    <td class="actions-cell">
                        <a href="update.php?mat=<?= $row["mat"] ?>" class="btn-action btn-update">Modifier</a>
                        <a href="delete.php?mat=<?= $row["mat"] ?>"  class="btn-action btn-delete">Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

    <div class="card-footer">
        <div class="dot"></div>
        <span>Base de données : <?= htmlspecialchars($BD) ?></span>
        <div class="dot"></div>
        <span>Données confidentielles</span>
    </div>

</div>

<a href="index.html" class="back-link">← Ajouter un employé</a>

</body>
</html>