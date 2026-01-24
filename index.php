<!-- Madla, Emilson Lio F.
WD-201
/PHP Dates & Time -->

<?php
date_default_timezone_set("Asia/Manila");

$now = new DateTime("now", new DateTimeZone("Asia/Manila"));

$domesticFlights = [
    [
        "flightNo" => "PR 101",
        "airline" => "Philippine Airlines",
        "from" => "Manila",
        "to" => "Cebu",
        "tz" => "Asia/Manila",
        "dep" => "2026-01-25 08:00",
        "duration" => 90,
        "img" => "img/cebu.png"
    ],
    [
        "flightNo" => "5J 210",
        "airline" => "Cebu Pacific",
        "from" => "Cebu",
        "to" => "Davao",
        "tz" => "Asia/Manila",
        "dep" => "2026-01-25 10:00",
        "duration" => 105,
        "img" => "img/davao.png"
    ],
    [
        "flightNo" => "PR 334",
        "airline" => "Philippine Airlines",
        "from" => "Manila",
        "to" => "Iloilo",
        "tz" => "Asia/Manila",
        "dep" => "2026-01-25 12:30",
        "duration" => 75,
        "img" => "img/iloilo.png"
    ],
    [
        "flightNo" => "5J 455",
        "airline" => "Cebu Pacific",
        "from" => "Clark",
        "to" => "Bacolod",
        "tz" => "Asia/Manila",
        "dep" => "2026-01-25 15:00",
        "duration" => 75,
        "img" => "img/bacolod.png"
    ],
    [
        "flightNo" => "PR 512",
        "airline" => "Philippine Airlines",
        "from" => "Davao",
        "to" => "Manila",
        "tz" => "Asia/Manila",
        "dep" => "2026-01-25 18:00",
        "duration" => 90,
        "img" => "img/manila.png"
    ]
];

$internationalFlights = [
    [
        "flightNo" => "PR 427",
        "airline" => "Philippine Airlines",
        "from" => "Manila",
        "to" => "Tokyo",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Tokyo",
        "dep" => "2026-01-25 06:00",
        "duration" => 270,
        "img" => "img/tokyo.png"
    ],
    [
        "flightNo" => "5J 602",
        "airline" => "Cebu Pacific",
        "from" => "Manila",
        "to" => "Seoul",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Seoul",
        "dep" => "2026-01-25 08:15",
        "duration" => 285,
        "img" => "img/seoul.png"
    ],
    [
        "flightNo" => "PR 508",
        "airline" => "Philippine Airlines",
        "from" => "Manila",
        "to" => "Singapore",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Singapore",
        "dep" => "2026-01-25 14:00",
        "duration" => 240,
        "img" => "img/singapore.png"
    ],
    [
        "flightNo" => "EK 337",
        "airline" => "Emirates",
        "from" => "Manila",
        "to" => "Dubai",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Dubai",
        "dep" => "2026-01-25 17:30",
        "duration" => 510,
        "img" => "img/dubai.png"
    ],
    [
        "flightNo" => "QF 20",
        "airline" => "Qantas",
        "from" => "Manila",
        "to" => "Sydney",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Australia/Sydney",
        "dep" => "2026-01-25 21:00",
        "duration" => 480,
        "img" => "img/sydney.png"
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Madla Airlines</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h1>Madla Airlines</h1>
            <p>Flight Schedules</p>
        </div>
        <div>
            <?php echo $now->format("F d, Y | h:i A"); ?>
        </div>
    </div>

    <div class="section-title">Domestic Flights</div>
    <div class="grid">
        <?php foreach ($domesticFlights as $flight): ?>
            <?php
            $dep = new DateTime($flight["dep"], new DateTimeZone($flight["tz"]));
            $arr = clone $dep;
            $arr->add(new DateInterval("PT{$flight['duration']}M"));
            $dur = $dep->diff($arr);
            ?>
            <div class="card">
                <img src="<?php echo $flight['img']; ?>">
                <h3><?php echo $flight['from']; ?> → <?php echo $flight['to']; ?></h3>
                <p><?php echo $flight['flightNo']; ?> | <?php echo $flight['airline']; ?></p>
                <p><?php echo $dep->format("h:i A"); ?> – <?php echo $arr->format("h:i A"); ?></p>
                <p><?php echo $dur->h; ?>h <?php echo $dur->i; ?>m | <?php echo $flight['tz']; ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="section-title">International Flights</div>
    <div class="grid">
        <?php foreach ($internationalFlights as $flight): ?>
            <?php
            $dep = new DateTime($flight["dep"], new DateTimeZone($flight["originTZ"]));
            $arr = clone $dep;
            $arr->add(new DateInterval("PT{$flight['duration']}M"));
            $arr->setTimezone(new DateTimeZone($flight["destTZ"]));
            $dur = $dep->diff($arr);
            ?>
            <div class="card">
                <img src="<?php echo $flight['img']; ?>">
                <h3><?php echo $flight['from']; ?> → <?php echo $flight['to']; ?></h3>
                <p><?php echo $flight['flightNo']; ?> | <?php echo $flight['airline']; ?></p>
                <p><?php echo $dep->format("h:i A"); ?> – <?php echo $arr->format("h:i A"); ?></p>
                <p><?php echo $dur->h; ?>h <?php echo $dur->i; ?>m</p>
                <p><?php echo $flight['originTZ']; ?> → <?php echo $flight['destTZ']; ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="section-title">Other Time Zones</div>
    <div class="bottom-grid">
        <div class="footer-card"><?php echo (new DateTime("now", new DateTimeZone("Asia/Tokyo")))->format("h:i A"); ?><br>Asia/Tokyo</div>
        <div class="footer-card"><?php echo (new DateTime("now", new DateTimeZone("Asia/Singapore")))->format("h:i A"); ?><br>Asia/Singapore</div>
        <div class="footer-card"><?php echo (new DateTime("now", new DateTimeZone("Australia/Sydney")))->format("h:i A"); ?><br>Australia/Sydney</div>
    </div>
</div>

<footer class="site-footer">
    © <?php echo date("Y"); ?> Madla – All Rights Reserved
</footer>

</body>
</html>


