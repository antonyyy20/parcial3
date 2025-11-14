<?php
require_once __DIR__ . '/../config/Database.php';

$db = new Database();
$connection = $db->getConnection();

$countries = $connection->query('SELECT id, country_name, nationality FROM countries ORDER BY country_name')->fetchAll();
$topics = $connection->query('SELECT id, topic_name FROM interest_topics ORDER BY topic_name')->fetchAll();

$status = $_GET['status'] ?? null;
$message = $_GET['message'] ?? null;

$today = (new DateTime())->format('d/m/Y');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Evento iTECH</title>
    <link rel="stylesheet" href="../assets/styles.css">
</head>
<body>
<main class="card">
    <header>
        <h1>Registro para el Evento iTECH</h1>
        <p class="subtitle">Comparte tus datos y selecciona el área tecnológica que deseas aprender.</p>
    </header>

    <?php if ($status === 'ok' && $message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php elseif ($status === 'error' && $message): ?>
        <div class="alert alert-error"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form action="save_registration.php" method="post" novalidate>
        <div class="form-row double">
            <div>
                <label for="first_name">Nombre</label>
                <input type="text" id="first_name" name="first_name" required>
            </div>
            <div>
                <label for="last_name">Apellido</label>
                <input type="text" id="last_name" name="last_name" required>
            </div>
        </div>

        <div class="form-row double">
            <div>
                <label for="age">Edad</label>
                <input type="number" id="age" name="age" min="15" max="90" required>
            </div>
            <div>
                <label for="gender">Sexo</label>
                <select id="gender" name="gender" required>
                    <option value="">Seleccione...</option>
                    <option value="Femenino">Femenino</option>
                    <option value="Masculino">Masculino</option>
                    <option value="Prefiero no decirlo">Prefiero no decirlo</option>
                </select>
            </div>
        </div>

        <div class="form-row double">
            <div>
                <label for="country_id">País de residencia</label>
                <select id="country_id" name="country_id" required>
                    <option value="">Seleccione un país</option>
                    <?php foreach ($countries as $country): ?>
                        <option value="<?= $country['id']; ?>" data-nationality="<?= htmlspecialchars($country['nationality']); ?>">
                            <?= htmlspecialchars($country['country_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="nationality">Nacionalidad</label>
                <input type="text" id="nationality" name="nationality" required>
            </div>
        </div>

        <div>
            <label for="interest_topic_id">Tema tecnológico que te gustaría aprender</label>
            <select id="interest_topic_id" name="interest_topic_id" required>
                <option value="">Selecciona un tema</option>
                <?php foreach ($topics as $topic): ?>
                    <option value="<?= $topic['id']; ?>"><?= htmlspecialchars($topic['topic_name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <section class="contact-section">
            <label>¿Cómo prefieres que te contactemos? (Correo / Celular)</label>
            <div class="checkbox-group">
                <label>
                    <input type="checkbox" name="contact_methods[]" value="email">
                    Correo Electrónico
                </label>
                <label>
                    <input type="checkbox" name="contact_methods[]" value="phone">
                    Celular
                </label>
            </div>
            <div class="form-row double contact-inputs">
                <div>
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" placeholder="tucorreo@ejemplo.com">
                </div>
                <div>
                    <label for="phone">Número de celular</label>
                    <input type="text" id="phone" name="phone" placeholder="+595 000 000 000">
                </div>
            </div>
            <p class="contact-hint">Completa los datos que correspondan según la(s) opción(es) seleccionada(s).</p>
        </section>

        <div>
            <label for="observations">Observaciones o consulta sobre el evento</label>
            <textarea id="observations" name="observations"></textarea>
        </div>

        <div class="form-row double">
            <div>
                <label>Fecha del formulario</label>
                <input type="text" value="<?= $today ?>" readonly>
            </div>
            <div>
                <label>Ver reporte</label>
                <a href="report.php">Ir al reporte</a>
            </div>
        </div>

        <button type="submit">Guardar inscripción</button>
    </form>

    <footer class="footer">
        <span>© <?= date('Y'); ?> iTECH. All rights reserved.</span>
        <span>Contacto: eventos@itech.edu | +595 555 0101</span>
    </footer>
</main>

<script>
    const countrySelect = document.getElementById('country_id');
    const nationalityInput = document.getElementById('nationality');

    countrySelect?.addEventListener('change', (event) => {
        const option = event.target.selectedOptions[0];
        if (option && option.dataset.nationality) {
            nationalityInput.value = option.dataset.nationality;
        }
    });
</script>
</body>
</html>

