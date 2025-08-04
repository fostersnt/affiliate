<?php

// $msisdn = htmlspecialchars($_GET['msisdn'] ?? 'N/A');
$msisdn = htmlspecialchars($_POST['msisdn'] ?? 'N/A');

// echo "Your msisdn is: " . $msisdn;

// sleep(20);
$count = strlen($msisdn);

if ($count == 10) {
    file_put_contents('msisdns.csv', $msisdn . "\n", FILE_APPEND);
    header("Location: ./../pages/index.html");
} else {
    exit("ERROR OCCURRED === " . $msisdn);
}
