<?php
$gep_nev = php_uname('n');
$kernel_verzio = php_uname('r');
$aktualis_datum = date('Y-m-d H:i:s');
$teljes_byte = disk_total_space('/');
$szabad_byte = disk_free_space('/');
$foglalt_byte = $teljes_byte - $szabad_byte;
$teljes_gb = round($teljes_byte / (1024 ** 3), 1);
$foglalt_gb = round($foglalt_byte / (1024 ** 3), 1);
$foglalt_szazalek = $teljes_byte > 0 ? round(($foglalt_byte / $teljes_byte) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NexaCore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
    
</head>
<body>
    <div class="container">
        <header class="row">
            <div class="col-8"><h3><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#ffc107" class="bi bi-hdd-stack-fill" viewBox="0 0 16 16">
  <path d="M2 9a2 2 0 0 0-2 2v1a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-1a2 2 0 0 0-2-2zm.5 3a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1m2 0a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1M2 2a2 2 0 0 0-2 2v1a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zm.5 3a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1m2 0a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1"/>
</svg> Státusz</h3></div>
            <div class="col-4"><a href="../index.php" class="nav-link border rounded p-2"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8"/>
</svg> Vissza a főoldalra</a></div>
            <hr>
        </header>
        <main class="row">
            <p><strong>Gép neve:</strong> <?php echo $gep_nev; ?></p>
            <p><strong>Kernel verzió:</strong> <?php echo $kernel_verzio; ?></p>
            <p><strong>Aktuális dátum:</strong> <?php echo $aktualis_datum; ?></p>
            <div style="max-width: 450px; font-family: sans-serif;">
            <p style="margin-bottom: 4px;">
            <strong>Lemezterület (foglalt / teljes):</strong>
            <?php echo $foglalt_gb . " GB / " . $teljes_gb . " GB (" . $foglalt_szazalek . "%)"; ?>
            </p>
            <div style="background: #e0e0e0; border-radius: 6px; overflow: hidden; height: 22px;">
            <div style="width: <?php echo $foglalt_szazalek; ?>%; background: #e67e22; height: 100%;"></div>
            </div>
</div>
        </main>
    </div>
    

</body>
</html>
