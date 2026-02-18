<?php
    include_once('../functions/function.php');
    session_start();
    error_reporting(0);
    $dbConnect = dbLink();
    if($dbConnect) {
        echo '<!-- Connection Established -->';
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> JW</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="header">
        <h1>Overview </h1>

    </div>

    <div class="nav">
        <a href="../index.php">Index    </a>
        <a href="overview.php">Overview  </a>
        <a href="movies.php">Movies   </a>
        <a href="cast.php">Cast  </a>

    </div>


    <div class="content">
        <div class="jw-ov">
            <p><br>John Wick (Keanu Reeves) was born Jardani Jovonovich in Belarus. He was an orphan who was taken in by the Ruska Roma crime syndicate, where he was raised as an assassin, eventually rising to become the top enforcer of the Russian Mafia and known as "Baba Yaga" ("the one you sent to kill [the] Boogeyman") under crime boss Viggo Tarasov (Michael Nyqvist), who deemed him so ruthless that many came to respect and fear him. At the beginning of the first film, Wick has been retired from being a hitman for five years after undertaking an "impossible task" for Tarasov, wiping out all other organized crime syndicates in New York City in order to be allowed to leave to marry Helen (Bridget Moynahan) before her eventual death from cancer, leaving him known as a legend in the assassin underworld worldwide.<br><br></p>

            <img src="../images/overview.png" alt="jw-ov" style="width: 30vw;">
            <br><br>

            <p>Every assassin in the world sticks to a strict code for conducting "business", revolving around the Continental hotel chain, which serves as neutral ground for the underworld, where all "business" is strictly forbidden on all its properties, with each manager—including Winston Scott (Ian McShane), Sofia Al-Azwar (Halle Berry), Julius (Franco Nero), and Shimazu Koji (Hiroyuki Sanada)—swearing their fealty to the High Table, a council of twelve high-level leaders of world society, while paying for services within the underworld with specialized gold coins,[107] used as both fiscal currency to acquire goods and services and ethical currency for honor-bound favors —a specific variety of which, a "marker", binds one's soul to an unbreakable blood oath between two individuals in exchange for a specific task undertaken by each party for the other, for which one serves as the "bearer" until the day on which they intend to claim the favor owed. Every assassin is bound to follow two rules, or risk being made "excommunicado" if broken—1. No business is to be conducted on Continental grounds. 2. Every marker must be honored.</p>
        </div>
    </div>

    <div class="footer">
        John Wick
            <div>
    
</body>
</html>