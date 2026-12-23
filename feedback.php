
<?php

require_once __DIR__ . '/security.php';

$errors = [];
$success = false;

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));

$ratingInput = $_POST['rating'] ?? null;

$rating = filter_var(
    $ratingInput,
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 1,
            'max_range' => 5
        ]
    ]
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Check CSRF token
    if (!isValidToken((string) ($_POST['token'] ?? ''))) {
        http_response_code(403);
        exit('Permintaan tidak sah.');
    }

    // Validate name
    if ($name === '' || mb_strlen($name) > 50) {
        $errors[] = 'Isi nama (tidak melebihi 50 aksara).';
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Sila masukkan alamat e-mel yang sah.';
    }

    // Validate rating
    if ($rating === false) {
        $errors[] = 'Beri penilaian dari 1 hingga 5.';
    }

    // Validate CAPTCHA
    if (!isCorrectCaptcha(trim((string) ($_POST['captcha'] ?? '')))) {
        $errors[] = 'Jawapan CAPTCHA salah.';
    }

    // Check all validation results
    $success = empty($errors);
}

?>

<!DOCTYPE html>
<html lang="ms">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Maklum Balas Kursus</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow mx-auto" style="max-width: 550px;">

        <div class="card-body p-4">

            <h2 class="text-center mb-4">
                Maklum Balas Kursus
            </h2>

            <?php if ($success): ?>

                <div class="alert alert-success">

                    Terima kasih,
                    <?= escape($name) ?>.

                    Penilaian anda:
                    <?= $rating ?>.

                </div>

            <?php else: ?>

                <?php foreach ($errors as $error): ?>

                    <div class="alert alert-danger">
                        <?= escape($error) ?>
                    </div>

                <?php endforeach; ?>

                <form method="post">

                    <input
                        type="hidden"
                        name="token"
                        value="<?= escape(csrfToken()) ?>"
                    >

                    <div class="mb-3">

                        <label class="form-label">Nama</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="<?= escape($name) ?>"
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">E-mel</label>

                        <input
                            type="text"
                            name="email"
                            class="form-control"
                            value="<?= escape($email) ?>"
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Penilaian (1–5)
                        </label>

                        <input
                            type="text"
                            name="rating"
                            class="form-control"
                            value="<?= escape((string) ($ratingInput ?? '')) ?>"
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Berapakah <?= newCaptcha() ?>?
                        </label>

                        <input
                            type="text"
                            name="captcha"
                            class="form-control"
                        >

                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                    >
                        Hantar
                    </button>

                </form>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>
