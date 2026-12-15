<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Permohonan Kerja Swasta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow p-4">

                <div class="d-flex justify-content-end gap-2 mb-3">
                    <button type="submit" form="borang" name="papar" value="session" formnovalidate class="btn btn-primary">
                        Session
                    </button>
                    <button type="submit" form="borang" name="papar" value="cookies" formnovalidate class="btn btn-success">
                        Cookies
                    </button>
                    <button type="submit" form="borang" name="papar" value="mysql" formnovalidate class="btn btn-dark">
                        MySQL
                    </button>
                </div>

                <h2 class="text-center mb-4">Borang Permohonan Kerja Swasta</h2>

                <?php if ($message !== ''): ?>
                    <div class="alert alert-info">
                        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <?php endif; ?>

                <form id="borang" action="proses.php" method="POST" novalidate>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Full Name <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">:</span>
                            <input
                                type="text"
                                name="name"
                                class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>"
                                placeholder="Enter your full name"
                                value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"
                            >
                        </div>
                        <?php if (isset($errors['name'])): ?>
                            <div class="text-danger small mt-1">
                                <?php echo htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Identity Card Number <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">:</span>
                            <input
                                type="text"
                                name="ic"
                                class="form-control <?php echo isset($errors['ic']) ? 'is-invalid' : ''; ?>"
                                placeholder="Example: 030512025543"
                                value="<?php echo htmlspecialchars($ic, ENT_QUOTES, 'UTF-8'); ?>"
                            >
                        </div>
                        <?php if (isset($errors['ic'])): ?>
                            <div class="text-danger small mt-1">
                                <?php echo htmlspecialchars($errors['ic'], ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Email <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">:</span>
                            <input
                                type="text"
                                name="emel"
                                class="form-control <?php echo isset($errors['emel']) ? 'is-invalid' : ''; ?>"
                                placeholder="Example: name@gmail.com"
                                value="<?php echo htmlspecialchars($emel, ENT_QUOTES, 'UTF-8'); ?>"
                            >
                        </div>
                        <?php if (isset($errors['emel'])): ?>
                            <div class="text-danger small mt-1">
                                <?php echo htmlspecialchars($errors['emel'], ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" name="submit" class="btn btn-primary w-100">
                        Submit
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>

</body>
</html>