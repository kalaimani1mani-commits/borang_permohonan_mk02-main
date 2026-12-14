
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Kerja Hutan </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <div class="d-flex justify-content-end gap-2 mb-4">
        <a href="index.php?view=session" class="btn btn-primary">Session</a>
        <a href="index.php?view=cookies" class="btn btn-primary">Cookies</a>
        <a href="index.php?view=mysql" class="btn btn-primary">MySQL</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">

            <h3 class="text-center mb-4">Borang Permohonan Kerja Hutan </h3>

            <?php if ($success !== ""): ?>
                <div class="alert alert-success">
                    <?= e($success) ?>
                </div>
            <?php endif; ?>

            <?php if ($view === "session"): ?>
                <p class="text-muted">Paparan data daripada Session.</p>
            <?php elseif ($view === "cookies"): ?>
                <p class="text-muted">Paparan data daripada Cookies.</p>
            <?php else: ?>
                <p class="text-muted">Paparan data daripada MySQL.</p>
            <?php endif; ?>

            <form action="proses.php" method="POST" novalidate>

                <input type="hidden" name="paparan" value="<?= e($view) ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control"
                           value="<?= e($data["nama"]) ?>">
                    <?php if (isset($errors["nama"])): ?>
                        <div class="text-danger small"><?= e($errors["nama"]) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">No. Telefon <span class="text-danger">*</span></label>
                    <input type="text" name="no_Telefon" class="form-control"
                           value="<?= e($data["no_Telefon"]) ?>">
                    <?php if (isset($errors["no_Telefon"])): ?>
                        <div class="text-danger small"><?= e($errors["no_Telefon"]) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Umur <span class="text-danger">*</span></label>
                    <input type="text" name="Umur" class="form-control"
                           value="<?= e($data["Umur"]) ?>">
                    <?php if (isset($errors["Umur"])): ?>
                        <div class="text-danger small"><?= e($errors["Umur"]) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tarikh Mula Kerja <span class="text-danger">*</span></label>
                    <input type="date" name="tarikh_mula" class="form-control"
                           value="<?= e($data["tarikh_mula"]) ?>">
                    <?php if (isset($errors["tarikh_mula"])): ?>
                        <div class="text-danger small"><?= e($errors["tarikh_mula"]) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tarikh Akhir Kerja <span class="text-danger">*</span></label>
                    <input type="date" name="tarikh_akhir" class="form-control"
                           value="<?= e($data["tarikh_akhir"]) ?>">
                    <?php if (isset($errors["tarikh_akhir"])): ?>
                        <div class="text-danger small"><?= e($errors["tarikh_akhir"]) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sebab Permohonan <span class="text-danger">*</span></label>
                    <textarea name="sebab" class="form-control" rows="3"><?= e($data["sebab"]) ?></textarea>
                    <?php if (isset($errors["sebab"])): ?>
                        <div class="text-danger small"><?= e($errors["sebab"]) ?></div>
                    <?php endif; ?>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-success px-5">Submit</button>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>