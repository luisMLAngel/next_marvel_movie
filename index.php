<?php
const API_URL = "https://whenisthenextmcufilm.com/api";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, API_URL);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);
$data = json_decode($result, true);
$ch = null;
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Próxima película de Marvel Studios</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <main>
        <section class="w-[500px] mx-auto flex flex-col gap-4 justify-center items-center mt-[100px]">
            <div>
                <h1 class="text-lg text-gray-500 font-light text-center">No te pierdas la próxima película de Marvel</h1>
                <h2 class="text-2xl text-gray-700 font-semibold text-center"><?= $data['title'] ?></h2>
            </div>
            <div class="w-[200px] h-[300px] rounded-lg overflow-hidden shadow-lg">
                <img class="w-full h-full cover rounded-lg" src="<?= $data['poster_url'] ?>" alt="spiderman">
            </div>
            <div>
                <p class="text-gray-500 font-light text-center">Fecha de estreno: <?= $data['release_date'] ?></p>
            </div>
        </section>
    </main>
</body>
</html>
