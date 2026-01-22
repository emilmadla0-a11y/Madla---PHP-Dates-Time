<!-- Madla, Emilson Lio F.
WD-201
/PHP Dates & Time -->

<?php
date_default_timezone_set("Asia/Manila");
$date = date("F d, Y");
$time = date("h:i A");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="styles.css">
    <title>Madla Airline's</title>
</head>
<body>
<div class="container">

    <div class="header">
        <h1>Madla Airlines</h1>
        <p>Flight Schedule's</p>
        <div>
            <?php echo $date . " | " . $time; ?>
        </div>
    </div>

    <!-- DOMESTIC FLIGHTS -->

    <div class="section-title">Domestic Flights</div>
    <div class="grid">

        <div class="card">
            <img src="img/cebu.png" alt="Manila to Cebu">
            <h3>Manila → Cebu</h3>
            <p>08:00 AM – 09:30 AM</p>
        </div>

        <div class="card">
            <img src="img/davao.png" alt="Cebu to Davao">
            <h3>Cebu → Davao</h3>
            <p>10:00 AM – 11:45 AM</p>
        </div>

        <div class="card">
            <img src="img/iloilo.png" alt="Manila to Iloilo">
            <h3>Manila → Iloilo</h3>
            <p>12:30 PM – 01:45 PM</p>
        </div>

        <div class="card">
            <img src="img/bacolod.png" alt="Clark to Bacolod">
            <h3>Clark → Bacolod</h3>
            <p>03:00 PM – 04:15 PM</p>
        </div>

        <div class="card">
            <img src="img/manila.png" alt="Davao to Manila">
            <h3>Davao → Manila</h3>
            <p>06:00 PM – 07:30 PM</p>
        </div>

    </div>

    <!-- INTERNATIONAL FLIGHTS -->

    <div class="section-title">International Flights</div>
    <div class="grid">

        <div class="card">
            <img src="img/tokyo.png" alt="Manila to Tokyo">
            <h3>Manila → Tokyo</h3>
            <p>06:00 AM – 11:30 AM</p>
        </div>

        <div class="card">
            <img src="img/seoul.png" alt="Manila to Seoul">
            <h3>Manila → Seoul</h3>
            <p>08:15 AM – 01:00 PM</p>
        </div>

        <div class="card">
            <img src="img/singapore.png" alt="Manila to Singapore">
            <h3>Manila → Singapore</h3>
            <p>02:00 PM – 06:00 PM</p>
        </div>

        <div class="card">
            <img src="img/dubai.png" alt="Manila to Dubai">
            <h3>Manila → Dubai</h3>
            <p>05:30 PM – 11:45 PM</p>
        </div>

        <div class="card">
            <img src="img/sydney.png" alt="Manila to Sydney">
            <h3>Manila → Sydney</h3>
            <p>09:00 PM – 07:00 AM</p>
        </div>

    </div>

    <!-- BOTTOM BOXES -->

    <div class="bottom-grid">
        <div class="footer-card">
            <h3>Arrivals</h3>
            <p>Live arrival updates</p>
        </div>

        <div class="footer-card">
            <h3>Departures</h3>
            <p>Real-time departure info</p>
        </div>

        <div class="footer-card">
            <h3>Other Time Zones</h3>
            <p>International flight tracking</p>
        </div>
    </div>

</div>

        <!-- FOOTER -->

<footer class="site-footer">
    © <?php echo date("Y"); ?> Madla – All Rights Reserved
</footer>

</body>
</html>
