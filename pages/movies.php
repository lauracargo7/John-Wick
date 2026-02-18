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
    <title>JW</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="header">
        <h1>John Wick Movies</h1>
    </div>

    <div class="nav">
        <a href="../index.php">Home</a>
        <a href="pages/overview.php">Overview  </a>
        <a href="movies.php">Movies  </a>
        <a href="cast.php">Cast </a>
    </div>

    <div class="content">
        

        <div class="movies">
        <?php
            listMovies($dbConnect);
        ?>
        </div>

        <div class="jw-movies">
                    <h2> John Wick 1</h2>
                    <p><br>"John Wick" is a 2014 action thriller directed by Chad Stahelski and written by Derek Kolstad. Starring Keanu Reeves as the titular hitman, the film follows John Wick as he seeks vengeance against those who killed his dog, a final gift from his deceased wife. With a budget of $20–$30 million, the film emphasized long, choreographed action sequences over rapid cuts. Despite initial skepticism from distributors, the movie was released by Lionsgate and became a success, grossing $86 million worldwide and receiving positive reviews for its style and action.<br>The film sparked a successful franchise, including three sequels, a prequel TV series, and a spin-off film. Praised for revitalizing the action genre with its unique style and detailed choreography, "John Wick" has been celebrated as one of the best action films of its time, influencing both cinema and popular culture.<br></p>
     
        </div>

        <br><img src="../images/jw1.jpg" alt="first-movie" style="width: 10vw;">
            <br><br>

            <h2> John Wick 2</h2>
            <p>John Wick: Chapter 2" is a 2017 neo-noir action-thriller directed by Chad Stahelski and written by Derek Kolstad. The sequel to the 2014 film "John Wick," it stars Keanu Reeves as the eponymous hitman who is drawn back into the criminal underworld to honor a blood oath to crime lord Santino D'Antonio. The film features a strong supporting cast including Common, Laurence Fishburne, and Ruby Rose.<br>
            Following the success of the first film, production for the sequel began in early 2015. Filming took place across several locations, including Montreal and Rome, and the film premiered in January 2017. Released by Lionsgate, "John Wick: Chapter 2" was well-received for its action sequences, direction, and visual style, earning $174.3 million worldwide and becoming the highest-grossing film in the franchise at that time. It was followed by "John Wick: Chapter 3 – Parabellum" in 2019.
        <br><hr></p>

        <br><img src="../images/jwc2.png" alt="jw-chapter2" style="width: 10vw;">
                <br><br>

                <h2> John Wick 3</h2>
            <p>"John Wick: Chapter 3 – Parabellum" is a 2019 neo-noir action thriller directed by Chad Stahelski, continuing the story from "John Wick: Chapter 2" (2017). Starring Keanu Reeves, the film features a strong supporting cast, including Halle Berry, Laurence Fishburne, and Mark Dacascos. It follows John Wick as he goes on the run from an army of hitmen after a bounty is placed on his head.

            The film was officially announced in June 2017, with filming taking place in New York City and Casablanca. It premiered on May 9, 2019, and was released in the U.S. on May 17. "John Wick: Chapter 3 – Parabellum" received acclaim for its action scenes and Reeves's performance, grossing $327.7 million worldwide, becoming the highest-grossing film in the franchise within just 10 days. It was followed by "John Wick: Chapter 4" in 2023 and a spin-off, "John Wick Presents: Ballerina," scheduled for 2025.
        <br><hr></p>

        <br><img src="../images/jwc3png.png" alt="jw-chapter3" style="width: 10vw;">
                <br><br>


                <h2> John Wick 4</h2>
            <p>"John Wick: Chapter 4" is a 2023 neo-noir action thriller directed by Chad Stahelski and co-written by Shay Hatten and Michael Finch. The film continues the story from "John Wick: Chapter 3 – Parabellum" (2019) and features Keanu Reeves in the title role. Joining him are Donnie Yen, Bill Skarsgård, Laurence Fishburne, and others. The plot follows John Wick's quest for revenge against the High Table and those who betrayed him.<br>
            Announced in May 2019, this installment is the first in the franchise not written by Derek Kolstad, with Hatten and Finch joining the writing team later. Filming occurred between June and October 2021 across various locations, including France and Japan. The release, originally set for May 2021, was delayed due to the COVID-19 pandemic and premiered on March 6, 2023, in London. The film has been praised for its action, direction, and performances, grossing $440.1 million worldwide, making it the highest-grossing film in the series. A prequel spin-off, "John Wick Presents: Ballerina," is scheduled for June 2025, with a fifth film in development.
        <br><hr></p>

        <br><img src="../images/jwc4.jpg" alt="jw-chapter4" style="width: 10vw;">
                <br><br>
            
    </div>

    <div class="footer">
        John Wick
</div>
    
</body>
</html>