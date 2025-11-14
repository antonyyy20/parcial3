<?php
require_once __DIR__ . '/../config/Database.php';

$db = new Database();
$pdo = $db->getConnection();

$stmt = $pdo->query('SELECT * FROM vw_registration_report ORDER BY created_at DESC');
$records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Inscripciones</title>
    <link rel="stylesheet" href="../assets/styles.css">
</head>
<body>
<main class="card">
    <header>
        <h1>Reporte de inscripciones</h1>
        <p class="subtitle">Resumen de los datos registrados en la base de datos.</p>
        <a href="index.php">← Volver al formulario</a>
    </header>

    <?php if (!$records): ?>
        <div class="alert alert-error">Todavía no hay inscripciones registradas.</div>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>#</th>
                <th>Nombre y Apellido</th>
                <th>Edad</th>
                <th>Sexo</th>
                <th>País</th>
                <th>Nacionalidad</th>
                <th>Tema de interés</th>
                <th>Correo</th>
                <th>Celular</th>
                <th>Preferencias</th>
                <th>Observaciones</th>
                <th>Fecha</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($records as $row): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                    <td><?= $row['age']; ?></td>
                    <td><?= htmlspecialchars($row['gender']); ?></td>
                    <td><?= htmlspecialchars($row['country_name']); ?></td>
                    <td><?= htmlspecialchars($row['nationality']); ?></td>
                    <td><?= htmlspecialchars($row['interest_topic']); ?></td>
                    <td><?= htmlspecialchars($row['email'] ?? ''); ?></td>
                    <td><?= htmlspecialchars($row['phone'] ?? ''); ?></td>
                    <td>
                        <?= $row['contact_email'] ? 'Correo ' : ''; ?>
                        <?= $row['contact_phone'] ? 'Celular' : ''; ?>
                    </td>
                    <td><?= htmlspecialchars($row['observations'] ?? ''); ?></td>
                    <td><?= (new DateTime($row['created_at']))->format('d/m/Y H:i'); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <footer class="footer">
        <span>© <?= date('Y'); ?> iTECH. All rights reserved.</span>
        <span>Contacto: eventos@itech.edu | +595 555 0101</span>
    </footer>
</main>
</body>
</html>

