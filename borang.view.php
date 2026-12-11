<!DOCTYPE html>
<html>
<head>
    <title>Borang Permohonan Kerja Hutan</title>

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">

    <div class="text-end mb-3">
        <a href="index.php?jenis=session">[Session]</a>
        <a href="index.php?jenis=cookies">[Cookies]</a>
        <a href="index.php?jenis=mysql">[MySQL]</a>
    </div>

    <h2 class="mb-4">Borang Permohonan Kerja Hutan</h2>

    <?php if($success != '') { ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
        </div>
    <?php } ?>

    <form action="proses.php" method="POST">

        <div class="mb-3">
            <label>Nama</label>

            <input type="text"
                   name="nama"
                   class="form-control"
                   value="<?php echo $nama; ?>">

            <small class="text-danger">
                <?php echo $error['nama'] ?? ''; ?>
            </small>
        </div>

        <div class="mb-3">
            <label>No Telefon</label>

            <input type="text"
                   name="telefon"
                   class="form-control"
                   value="<?php echo $telefon; ?>">

            <small class="text-danger">
                <?php echo $error['telefon'] ?? ''; ?>
            </small>
        </div>

        <div class="mb-3">
            <label>Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="<?php echo $email; ?>">

            <small class="text-danger">
                <?php echo $error['email'] ?? ''; ?>
            </small>
        </div>

        <div class="mb-3">
            <label>Jawatan Yang Dimohon</label>

            <input type="text"
                   name="jawatan"
                   class="form-control"
                   value="<?php echo $jawatan; ?>">

            <small class="text-danger">
                <?php echo $error['jawatan'] ?? ''; ?>
            </small>
        </div>

        <div class="mb-3">
            <label>Kelayakan Akademik</label>

            <select name="kelayakan" class="form-select">

                <option value="">Pilih</option>

                <option value="SPM"
                <?php if($kelayakan=="SPM") echo "selected"; ?>>
                    SPM
                </option>

                <option value="Diploma"
                <?php if($kelayakan=="Diploma") echo "selected"; ?>>
                    Diploma
                </option>

                <option value="Ijazah"
                <?php if($kelayakan=="Ijazah") echo "selected"; ?>>
                    Ijazah
                </option>

            </select>

            <small class="text-danger">
                <?php echo $error['kelayakan'] ?? ''; ?>
            </small>
        </div>

        <button type="submit"
        class="btn btn-primary w-100">
            Hantar Permohonan
        </button>

    </form>

    <hr>

    <p><b>Session:</b> Data hilang selepas tutup browser.</p>
    <p><b>Cookies:</b> Data hilang selepas 5 minit.</p>
    <p><b>MySQL:</b> Data kekal dalam database.</p>

</div>

</body>
</html>