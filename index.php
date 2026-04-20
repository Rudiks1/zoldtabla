<?php
function fetchApiData($url, $postData) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_TIMEOUT, 3);
    $response = curl_exec($ch);
    
    if (curl_errno($ch)) {
        return "Hiba az API csatlakozás során![]Hiba az API csatlakozás során!";
    }
    
    curl_close($ch);
    return $response;
}

if (empty(trim($_GET['megallo'] ?? ''))) {
    include_once "config.php";
    $result = file_get_contents('./data/stops.txt');
    $result = preg_split("/\r\n|\n|\r/", $result);

    $stops = [];
    foreach ($result as $stop) {
        $stop = explode(',', $stop);
        if (isset($stop[0], $stop[1], $stop[2], $stop[3], $stop[4])) {
            $num = $stop[0];
            $name1 = $stop[1];
            $name2 = $stop[2];
            $coord = $stop[3];
            $coord2 = $stop[4];
            $stops[] = [$name1, $name2, $num, $coord, $coord2];
        }
    }

    if (isset($stops[0])) {
        unset($stops[0]);
    }
    asort($stops);
    ?>

    <!DOCTYPE html>
    <html lang="hu">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Zöld Tábla | Megállók</title>
        <link rel="stylesheet" href="./style/style.css">
        <link rel="shortcut icon" href="./img/tablebusico2.png" type="image/x-icon">
        <meta property="og:type" content="website">
        <meta property="og:url" content="https://zoldtabla.hu">
        <meta property="og:title" content="Zöld Tábla | Megállók">
        <meta property="og:description" content="Pécsi Tüke Busz megállók élő monitorozása.">
        <meta name="keywords" content="Pécs, Pecs, megallok, megállók, buszmegálló, Tüke, busz, Tüke Busz, menetrend, közlekedés, közösségi közlekedés, zöld, tábla, Baranya">
        <meta name="author" content="Rudiks">
        <meta property="og:image" content="./img/tablebusico2.png">
        <script src="https://maps.googleapis.com/maps/api/js?key=<?=$googleAPI?>"></script>
    </head>

    <body class="tablebasebody">
        <section class="loader" id="loader">
            <div class="loadingio-spinner-spinner-hqzn2evecz">
                <div class="loadcc">
                    <div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div>
                </div>
            </div>
        </section>

        <header>
            <div class="logoholder" onclick="window.open('./index.php','_parent')">
                <div class="logo"></div>
                <h1 class="headertitle">Zöld Tábla</h1>
                <h2 class="headerver">v2</h2>
            </div>
            <h1 class="intbtn" onclick="window.open('./app.php','_parent')">Integráció&#8599</h1>
        </header>

        <section class="mapholder">
            <h1>Megálló térkép</h1>
            <div id="map" class="map"></div>
        </section>

        <section class="main">
            <h1>Megálló lista</h1>
            <div class="stopsholder">
                <input type="text" name="src" id="src" placeholder="Keresés...">
                <?php foreach ($stops as $stop) {
                    $num = $stop[2];
                    $name = trim($stop[0], '" ');
                    $irany = trim($stop[1], '" ');
                    echo '<a href="./index.php?megallo=' . htmlspecialchars($num) . '">' . htmlspecialchars($name) . ' | ' . htmlspecialchars($irany) . '</a>';
                } ?>
            </div>
            <footer>
                <div onclick="window.open('https://github.com/Rudiks1','_blank')"></div>
                <div onclick="window.open('http://menobusz.tukebusz.hu','_blank')"></div>
            </footer>
        </section>
    </body>

    </html>

    <script>
        const input = document.getElementById('src');
        const itemnames = document.querySelectorAll('a');

        input.addEventListener('keyup', e => {
            itemnames.forEach(itemname => {
                if (itemname.textContent.toLowerCase().includes(e.target.value.toLowerCase())) {
                    itemname.style.display = "flex";
                } else {
                    itemname.style.display = "none";
                }
            })
        })

        function initMap() {
            var myStyles = [
                {
                    featureType: "poi",
                    elementType: "labels",
                    stylers: [
                        { visibility: "off" }
                    ]
                },
                {
                    featureType: "transit.station",
                    stylers: [
                        { visibility: "off" }
                    ]
                }
            ];

            const map = new google.maps.Map(document.getElementById("map"), {
                zoom: 14,
                maxZoom: 18,
                center: { lat: 46.076348, lng: 18.228097 },
                zoomControl: false,
                mapTypeControl: false,
                scaleControl: false,
                streetViewControl: false,
                rotateControl: false,
                fullscreenControl: false,
                mapTypeId: google.maps.MapTypeId.ROADMAP,
                styles: myStyles,
                restriction: {
                    latLngBounds: {
                        east: 18.37,
                        north: 46.16,
                        south: 46,
                        west: 18.11
                    },
                    strictBounds: true
                }
            });

            <?php foreach ($stops as $stop) {
                $num = $stop[2];
                $name = trim($stop[0], '" ');
                $irany = trim($stop[1], '" ');

                if (is_numeric($stop[3]) && is_numeric($stop[4])) {
                    ?>
                    const marker<?= $num ?> = new google.maps.Marker({
                        position: { lat: <?= $stop[3] ?>, lng: <?= $stop[4] ?> },
                        map,
                        icon: "./img/marker.png",
                        title: "<?= $name ?> | <?= $irany ?>",
                        optimized: true
                    });
                    marker<?= $num ?>.addListener("click", () => {
                        window.open('./index.php?megallo=<?= $num ?>', '_parent')
                    });
                <?php }
            } ?>
        }
        window.initMap = initMap;

        window.onload = function () {
            initMap();
            document.getElementById('loader').style.display = "none";
        }
    </script>

    <?php
} elseif (isset($_GET['megallo'])) {
    if (trim($_GET["megallo"]) !== "") {
        $stopnum = trim($_GET["megallo"]);
    } else {
        header('Location: index.php');
        exit();
    }

    $content = http_build_query([
        'id' => 'online_erkezes|' . $stopnum
    ]);

    $result = fetchApiData('http://menobusz.tukebusz.hu/php/sql.php', $content);
    $result = trim($result);
    $result = preg_split("/\r\n|\n|\r/", $result);
    
    if (isset($result[0])) {
        unset($result[0]);
    }

    $result2 = file_get_contents('./data/stops.txt');
    $result2 = preg_split("/\r\n|\n|\r/", $result2);
    $stops = [];

    foreach ($result2 as $stop) {
        $stop = explode(',', $stop);
        $stops[] = $stop;
    }

    $stopname = "N/A";
    $coord = 0;
    $coord2 = 0;

    foreach ($stops as $stop) {
        if (isset($stop[0]) && $stop[0] == $stopnum) {
            $name = trim($stop[1] ?? '', '" ');
            $irany = trim($stop[2] ?? '', '" ');
            $coord = $stop[3] ?? 0;
            $coord2 = $stop[4] ?? 0;
            $stopname = $name . ' | ' . $irany;
            break;
        }
    }

    $nezet = $_GET['nezet'] ?? '';

    if ($nezet === 'tabla') { ?>
        <!DOCTYPE html>
        <html lang="hu">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= htmlspecialchars($stopname) ?> tábla</title>
            <link rel="stylesheet" href="./style/style.css">
            <meta http-equiv="refresh" content="9">
            <link rel="shortcut icon" href="./img/tablebusico.png" type="image/x-icon">
            <meta property="og:type" content="website">
            <meta property="og:url" content="https://zoldtabla.hu">
            <meta property="og:title" content="Zöld Tábla | <?= htmlspecialchars($stopname) ?> tábla">
            <meta property="og:description" content="Pécsi Tüke Busz <?= htmlspecialchars($stopname) ?> megálló információs tábla.">
            <meta name="keywords" content="Pécs, Pecs, megallok, megállók, buszmegálló, Tüke, busz, Tüke Busz, menetrend, közlekedés, közösségi közlekedés, zöld, tábla, Baranya, <?= htmlspecialchars($stopname) ?>">
            <meta name="author" content="Rudiks">
            <meta property="og:image" content="./img/tablebusico2.png">
        </head>

        <body>
            <section class="tableboard">
                <table>
                    <tr>
                        <td>Járat</td>
                        <td>Irány</td>
                        <td>Érkezés</td>
                    </tr>
                    <?php
                    foreach ($result as $line) {
                        $lineParts = explode("|", $line);
                        if (count($lineParts) >= 4) {
                            $routeDetails = explode(" ", $lineParts[2], 2);
                            if (isset($routeDetails[1])) {
                                $routeDetails[1] = trim($routeDetails[1]);
                                $routeDetails[1] = str_replace(' -  - ', ' - ', $routeDetails[1]);
                            } else {
                                $routeDetails[1] = '';
                            }

                            if (intval($lineParts[3]) > 0) {
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($routeDetails[0]) ?></td>
                                    <td><?= htmlspecialchars($routeDetails[1]) ?></td>
                                    <td><?= round(intval($lineParts[3]), 0) . "'" ?></td>
                                </tr>
                            <?php } elseif (intval($lineParts[3]) <= 0) { ?>
                                <tr class="leave">
                                    <td><?= htmlspecialchars($routeDetails[0]) ?></td>
                                    <td><?= htmlspecialchars($routeDetails[1]) ?></td>
                                    <td><img src="./img/tablebus.png" alt="Indul"></td>
                                </tr>
                            <?php }
                        }
                    } ?>
                </table>
            </section>
            <h1 class="tablewarn">Nem elérhető!</h1>
        </body>

        </html>
    <?php } else {

        $content = http_build_query([
            'id' => 'kocsiall_vonalak|' . $stopnum
        ]);

        $result2 = fetchApiData('http://menobusz.tukebusz.hu/php/sql.php', $content);
        $result2 = trim($result2);
        $result2Data = explode('[]', $result2);
        $lines = [];

        foreach ($result2Data as $line) {
            $lineParts = explode('|', $line);
            if (isset($lineParts[0])) {
                $lines[] = $lineParts[0];
            }
        }
        $lines = array_unique($lines);

        $firstElementParts = explode(' ', $result2Data[0] ?? '');
        if (isset($firstElementParts[0]) && $firstElementParts[0] === "Nincs") {
            $nincs = true;
            $stopname = "Nem található!";
        } else {
            $nincs = false;
        } ?>

        <!DOCTYPE html>
        <html lang="hu">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= htmlspecialchars($stopname) ?> információ</title>
            <link rel="stylesheet" href="./style/style.css">
            <meta http-equiv="refresh" content="9">
            <link rel="shortcut icon" href="./img/tablebusico2.png" type="image/x-icon">
            <meta property="og:type" content="website">
            <meta property="og:url" content="https://zoldtabla.hu">
            <meta property="og:title" content="Zöld Tábla | <?= htmlspecialchars($stopname) ?> információ">
            <meta property="og:description" content="Pécsi Tüke Busz <?= htmlspecialchars($stopname) ?> megálló információ.">
            <meta name="keywords" content="Pécs, Pecs, megallok, megállók, buszmegálló, Tüke, busz, Tüke Busz, menetrend, közlekedés, közösségi közlekedés, zöld, tábla, Baranya, <?= htmlspecialchars($stopname) ?>">
            <meta name="author" content="Rudiks">
            <meta property="og:image" content="./img/tablebusico2.png">
            <script src="https://maps.googleapis.com/maps/api/js?key=<?=$googleAPI?>"></script>
        </head>

        <body class="infobody">
            <header>
                <div class="logoholder" onclick="window.open('./index.php','_parent')">
                    <div class="logo"></div>
                    <h1 class="headertitle">Zöld Tábla</h1>
                    <h2 class="headerver">v2</h2>
                </div>
                <h1 class="intbtn" onclick="window.open('./app.php','_parent')">Integráció&#8599</h1>
            </header>

            <section class="loader" id="loader">
                <div class="loadingio-spinner-spinner-hqzn2evecz">
                    <div class="loadcc">
                        <div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div>
                    </div>
                </div>
            </section>

            <section class="infomain">
                <h1 class="infomaintitle"><?= htmlspecialchars($stopname) ?></h1>
                <div id="map" class="map2"></div>
                <div class="allbusholder">
                    <?php
                    if ($nincs === false) {
                        foreach ($lines as $line) { ?>
                            <h1 class="allbustitle" onclick="window.open('https://mobilitas.biokom.hu/vonal/<?= htmlspecialchars(trim($line)) ?>','_blank')">
                                <?= htmlspecialchars(trim($line)) ?>
                            </h1>
                        <?php }
                    } ?>
                </div>
                <h1 class="startitle">Induló járatok <a href="./index.php?megallo=<?= htmlspecialchars($stopnum) ?>&nezet=tabla">[táblanézet]</a></h1>
                <div class="nowbusholder">
                    <?php foreach ($result as $line) {
                        $lineParts = explode("|", $line);
                        if (count($lineParts) >= 4) {
                            if ($nincs === false) {
                                $routeDetails = explode(" ", $lineParts[2], 2);
                                if (isset($routeDetails[1])) {
                                    $routeDetails[1] = trim($routeDetails[1]);
                                    $routeDetails[1] = str_replace(' -  - ', ' - ', $routeDetails[1]);
                                } else {
                                    $routeDetails[1] = '';
                                }
                            }

                            if (intval($lineParts[3]) > 0 && $nincs === false) { ?>
                                <div class="abus">
                                    <h1><?= htmlspecialchars($routeDetails[0]) ?></h1>
                                    <h2><?= htmlspecialchars($routeDetails[1]) ?></h2>
                                    <h2><?= round(intval($lineParts[3]), 0) . "'" ?></h2>
                                </div>
                            <?php } elseif ($nincs === false) { ?>
                                <div class="abus leave">
                                    <h1><?= htmlspecialchars($routeDetails[0]) ?></h1>
                                    <h2><?= htmlspecialchars($routeDetails[1]) ?></h2>
                                    <img src="./img/tablebus2.png" alt="Azonnal">
                                </div>
                            <?php }
                        }
                    } ?>
                </div>
                <footer>
                    <div onclick="window.open('https://github.com/Rudiks1','_blank')"></div>
                    <div onclick="window.open('http://menobusz.tukebusz.hu','_blank')"></div>
                </footer>
            </section>
        </body>

        <script>
            function initMap() {
                var myStyles = [
                    {
                        featureType: "poi",
                        elementType: "labels",
                        stylers: [
                            { visibility: "off" }
                        ]
                    },
                    {
                        featureType: "transit.station",
                        stylers: [
                            { visibility: "off" }
                        ]
                    }
                ];

                const map = new google.maps.Map(document.getElementById("map"), {
                    zoom: 17,
                    maxZoom: 18,
                    minZoom: 13,
                    center: { lat: <?= $coord ?>, lng: <?= $coord2 ?> },
                    zoomControl: false,
                    mapTypeControl: false,
                    scaleControl: false,
                    streetViewControl: false,
                    rotateControl: false,
                    fullscreenControl: false,
                    mapTypeId: google.maps.MapTypeId.ROADMAP,
                    styles: myStyles,
                    restriction: {
                        latLngBounds: {
                            east: 18.37,
                            north: 46.16,
                            south: 46,
                            west: 18.11
                        },
                        strictBounds: true
                    }
                });
                const marker1 = new google.maps.Marker({
                    position: { lat: <?= $coord ?>, lng: <?= $coord2 ?> },
                    map,
                    icon: "./img/marker.png",
                    title: "<?= htmlspecialchars($stopname) ?>",
                    optimized: true
                });
            }

            window.initMap = initMap;

            window.onload = function () {
                initMap();
                document.getElementById('loader').style.display = "none";
            }
        </script>

        </html>
    <?php }
} ?>