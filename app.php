<?php
if (!isset($_GET['stoppart1']) || $_GET['stoppart1'] === '') {
    $result = file('./data/stops.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (is_array($result)) {
        array_shift($result);
    } else {
        $result = [];
    }

    $stops2 = [];

    foreach ($result as $stopLine) {
        $stop = explode(',', $stopLine);
        if (count($stop) >= 3) {
            $name = trim($stop[1], '"');
            $irany = trim($stop[2], '"');
            $stops2[] = [$name, $irany, trim($stop[0], '"')];
        }
    }
    asort($stops2);

    ?>
    <!DOCTYPE html>
    <html lang="hu">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Zöld Tábla | Integráció</title>
        <link rel="shortcut icon" href="./img/tablebusico2.png" type="image/x-icon">
        <meta property="og:type" content="website">
        <meta property="og:url" content="https://zoldtabla.hu">
        <meta property="og:title" content="Zöld Tábla | Integráció">
        <meta property="og:description" content="Pécsi Tüke Busz több megálló információit összefonó integráció.">
        <meta name="keywords"
            content="Pécs, Pecs, megallok, megállók, buszmegálló, Tüke, busz, Tüke Busz, menetrend, közlekedés, közösségi közlekedés, zöld, tábla, Baranya">
        <meta name="author" content="Rudiks">
        <meta property="og:image" content="./img/tablebusico2.png">
        <link rel="stylesheet" href="./style/style2.css">
    </head>

    <body>
        <header>
            <div class="logoholder" onclick="window.open('./index.php','_parent')">
                <div class="logo"></div>
                <h1 class="headertitle">Zöld Tábla</h1>
                <h2 class="headerver">v2</h2>
            </div>
            <div class="moreholder">
                <div onclick="window.open('https://github.com/Rudiks1','_blank')"></div>
                <div onclick="window.open('http://menobusz.tukebusz.hu','_blank')"></div>
            </div>
        </header>
        <section class="main">
            <h1>Válassz megállókat!</h1>
            <i>2 megálló esetén a 10-10 legközelebbi busz fog megjelenni, 4 megálló esetén 5-5 busz.</i>
            <form action="./app.php" method="get" id="stopsform">
                <select id="stoppart1" name="stoppart1" form="stopsform">
                    <option value="-">-</option>
                    <?php foreach ($stops2 as $stop) { ?>
                        <option value="<?= htmlspecialchars($stop[2]) ?>">
                            <?= htmlspecialchars($stop[0] . ' | ' . $stop[1]) ?>
                        </option>
                    <?php } ?>
                </select>
                <select id="stoppart2" name="stoppart2" form="stopsform">
                    <option value="-">-</option>
                    <?php foreach ($stops2 as $stop) { ?>
                        <option value="<?= htmlspecialchars($stop[2]) ?>">
                            <?= htmlspecialchars($stop[0] . ' | ' . $stop[1]) ?>
                        </option>
                    <?php } ?>
                </select>
                <select id="stoppart3" name="stoppart3" form="stopsform">
                    <option value="-">-</option>
                    <?php foreach ($stops2 as $stop) { ?>
                        <option value="<?= htmlspecialchars($stop[2]) ?>">
                            <?= htmlspecialchars($stop[0] . ' | ' . $stop[1]) ?>
                        </option>
                    <?php } ?>
                </select>
                <select id="stoppart4" name="stoppart4" form="stopsform">
                    <option value="-">-</option>
                    <?php foreach ($stops2 as $stop) { ?>
                        <option value="<?= htmlspecialchars($stop[2]) ?>">
                            <?= htmlspecialchars($stop[0] . ' | ' . $stop[1]) ?>
                        </option>
                    <?php } ?>
                </select>
                <input type="submit" value="Kész">
            </form>
        </section>
        <h1 class="tablewarn">Nem elérhető!</h1>
    </body>

    </html>
    <?php
} elseif (isset($_GET['stoppart1'], $_GET['stoppart2'], $_GET['stoppart3'], $_GET['stoppart4'])) {
    $busesinp = [$_GET['stoppart1'], $_GET['stoppart2'], $_GET['stoppart3'], $_GET['stoppart4']];
    $buses = [];

    foreach ($busesinp as $bus) {
        if (is_numeric($bus)) {
            $buses[] = (int)$bus;
        }
    }

    if (count($buses) !== 2 && count($buses) !== 4) {
        header('Location: app.php');
        exit();
    }

    ?>
    <!DOCTYPE html>
    <html lang="hu">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Zöld Tábla | Integráció</title>
        <meta http-equiv="refresh" content="20">
        <link rel="shortcut icon" href="./img/tablebusico2.png" type="image/x-icon">
        <meta property="og:type" content="website">
        <meta property="og:url" content="https://zoldtabla.hu">
        <meta property="og:title" content="Zöld Tábla | Integráció">
        <meta property="og:description" content="Pécsi Tüke Busz több megálló információit összefonó integráció.">
        <meta name="keywords"
            content="Pécs, Pecs, megallok, megállók, buszmegálló, Tüke, busz, Tüke Busz, menetrend, közlekedés, közösségi közlekedés, zöld, tábla, Baranya, integráció">
        <meta name="author" content="Rudiks">
        <meta property="og:image" content="./img/tablebusico2.png">
        <link rel="stylesheet" href="./style/style2bus.css">
    </head>

    <body>
        <header>
            <div class="logoholder" onclick="window.open('./index.php','_parent')">
                <div class="logo"></div>
                <h1 class="headertitle">Zöld Tábla</h1>
                <h2 class="headerver">v2</h2>
            </div>
            <div class="moreholder">
                <div onclick="window.open('https://github.com/Rudiks1','_blank')"></div>
                <div onclick="window.open('http://menobusz.tukebusz.hu','_blank')"></div>
            </div>
        </header>
        <section class="loader" id="loader">
            <div class="loadingio-spinner-spinner-hqzn2evecz">
                <div class="loadcc">
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                    <div></div>
                </div>
            </div>
        </section>
        <script>
            window.onload = function () {
                document.getElementById('loader').style.display = "none";
            }
        </script>
        <section class="tablaholder">
            <?php
            foreach ($buses as $bus) {
                $stopnum = $bus;
                $postData = http_build_query(['id' => 'online_erkezes|' . $stopnum]);

                $ch = curl_init('http://menobusz.tukebusz.hu/php/sql.php');
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
                curl_setopt($ch, CURLOPT_TIMEOUT, 3);

                $apiResult = curl_exec($ch);

                if (curl_errno($ch)) {
                    curl_close($ch);
                    echo "<h1>Hiba az API csatlakozás során!</h1>";
                    exit();
                }
                curl_close($ch);

                $apiResult = trim($apiResult);
                $resultLines = preg_split("/\r\n|\n|\r/", $apiResult);
                if (is_array($resultLines) && !empty($resultLines)) {
                    array_shift($resultLines);
                } else {
                    $resultLines = [];
                }

                $stopsFile = file('./data/stops.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                $stops = [];

                if (is_array($stopsFile)) {
                    foreach ($stopsFile as $stopLine) {
                        $stops[] = explode(',', $stopLine);
                    }
                }

                $name = "N/A";
                $irany = "N/A";

                foreach ($stops as $stop) {
                    if (isset($stop[0]) && $stop[0] == $stopnum) {
                        $name = isset($stop[1]) ? trim($stop[1], '"') : "N/A";
                        $irany = isset($stop[2]) ? trim($stop[2], '"') : "N/A";
                        break;
                    }
                }
                ?>
                <div class="atabla">
                    <div class="stopnameholder">
                        <h1>
                            <?= htmlspecialchars($name) ?>
                        </h1>
                        <h2>
                            <?= htmlspecialchars($irany) ?>
                        </h2>
                    </div>
                    <table>
                        <tr>
                            <td>Járat</td>
                            <td>Irány</td>
                            <td>Érkezés</td>
                        </tr>
                        <?php
                        $i = 0;
                        $busCount = count($buses);
                        foreach ($resultLines as $line) {
                            if (empty($line)) continue;
                            
                            $lineParts = explode("|", $line);
                            if (!isset($lineParts[2], $lineParts[3])) continue;

                            $routeInfo = explode(" ", $lineParts[2], 2);
                            $routeName = htmlspecialchars($routeInfo[0]);
                            $routeDirection = isset($routeInfo[1]) ? str_replace(' -  - ', ' - ', trim($routeInfo[1])) : '';
                            $arrivalTime = (int)$lineParts[3];

                            if (($busCount === 2 && $i >= 10) || ($busCount === 4 && $i >= 5)) {
                                break;
                            }

                            if ($arrivalTime > 0 && $arrivalTime < 100) {
                                $i++; ?>
                                <tr>
                                    <td>
                                        <h1>
                                            <?= $routeName ?>
                                        </h1>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($routeDirection) ?>
                                    </td>
                                    <td>
                                        <?= round($arrivalTime, 0) . "'" ?>
                                    </td>
                                </tr>
                            <?php } elseif ($arrivalTime <= 0) {
                                $i++; ?>
                                <tr class="leave">
                                    <td>
                                        <h1>
                                            <?= $routeName ?>
                                        </h1>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($routeDirection) ?>
                                    </td>
                                    <td>
                                        <img src="./img/tablebus3.png" alt="Indul">
                                    </td>
                                </tr>
                            <?php }
                        } ?>
                    </table>
                </div>
            <?php } ?>
        </section>
        <h1 class="tablewarn">Nem elérhető!</h1>
    </body>

    </html>
<?php } ?>