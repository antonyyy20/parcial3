<?php
require_once __DIR__ . '/../config/Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function redirectWith(string $status, string $message): void
{
    header('Location: index.php?status=' . urlencode($status) . '&message=' . urlencode($message));
    exit;
}

function formatName(string $value): string
{
    $lower = mb_strtolower(trim($value), 'UTF-8');
    return mb_convert_case($lower, MB_CASE_TITLE, 'UTF-8');
}

try {
    $db = new Database();
    $pdo = $db->getConnection();

    $firstName = formatName($_POST['first_name'] ?? '');
    $lastName = formatName($_POST['last_name'] ?? '');
    $age = (int)($_POST['age'] ?? 0);
    $gender = $_POST['gender'] ?? '';
    $countryId = (int)($_POST['country_id'] ?? 0);
    $nationality = formatName($_POST['nationality'] ?? '');
    $interestTopicId = (int)($_POST['interest_topic_id'] ?? 0);
    $observations = trim($_POST['observations'] ?? '');
    $contactMethods = $_POST['contact_methods'] ?? [];
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($firstName === '' || $lastName === '') {
        redirectWith('error', 'El nombre y apellido son obligatorios.');
    }

    if ($age < 15 || $age > 90) {
        redirectWith('error', 'La edad debe estar entre 15 y 90 años.');
    }

    $allowedGender = ['Femenino', 'Masculino', 'Prefiero no decirlo'];
    if (!in_array($gender, $allowedGender, true)) {
        redirectWith('error', 'Seleccione un sexo válido.');
    }

    if ($countryId <= 0) {
        redirectWith('error', 'Seleccione un país válido.');
    }

    if ($nationality === '') {
        redirectWith('error', 'La nacionalidad es obligatoria.');
    }

    if ($interestTopicId <= 0) {
        redirectWith('error', 'Seleccione un tema tecnológico.');
    }

    $contactFlags = [
        'email' => 0,
        'phone' => 0,
    ];

    foreach ($contactMethods as $method) {
        if (array_key_exists($method, $contactFlags)) {
            $contactFlags[$method] = 1;
        }
    }

    if ($contactFlags['email'] === 0 && $contactFlags['phone'] === 0) {
        redirectWith('error', 'Seleccione al menos una vía de contacto (correo o celular).');
    }

    if ($contactFlags['email'] === 1) {
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            redirectWith('error', 'Ingrese un correo electrónico válido.');
        }
    } else {
        $email = null;
    }

    if ($contactFlags['phone'] === 1) {
        if ($phone === '' || !preg_match('/^[0-9+()\\s-]{8,}$/', $phone)) {
            redirectWith('error', 'Ingrese un número de celular válido.');
        }
    } else {
        $phone = null;
    }

    // Verificaciones contra la base
    $countryExists = $pdo->prepare('SELECT COUNT(*) FROM countries WHERE id = :id');
    $countryExists->execute(['id' => $countryId]);
    if (!$countryExists->fetchColumn()) {
        redirectWith('error', 'El país seleccionado no existe.');
    }

    $topicExists = $pdo->prepare('SELECT COUNT(*) FROM interest_topics WHERE id = :id');
    $topicExists->execute(['id' => $interestTopicId]);
    if (!$topicExists->fetchColumn()) {
        redirectWith('error', 'El tema tecnológico seleccionado no existe.');
    }

    $stmt = $pdo->prepare(
        'INSERT INTO registrations
        (first_name, last_name, age, gender, country_id, nationality, interest_topic_id, email, phone, contact_email, contact_phone, observations)
        VALUES
        (:first_name, :last_name, :age, :gender, :country_id, :nationality, :interest_topic_id, :email, :phone, :contact_email, :contact_phone, :observations)'
    );

    $stmt->execute([
        'first_name' => $firstName,
        'last_name' => $lastName,
        'age' => $age,
        'gender' => $gender,
        'country_id' => $countryId,
        'nationality' => $nationality,
        'interest_topic_id' => $interestTopicId,
        'email' => $email,
        'phone' => $phone,
        'contact_email' => $contactFlags['email'],
        'contact_phone' => $contactFlags['phone'],
        'observations' => $observations,
    ]);

    redirectWith('ok', 'Inscripción guardada correctamente.');
} catch (Throwable $exception) {
    redirectWith('error', 'Ocurrió un error al guardar: ' . $exception->getMessage());
}

