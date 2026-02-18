<?php
    function dbLink(){
        $dbHost = 'localhost';
        $dbUser = 'mri';
        $dbPass = 'password';
        $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $db);

        if ($mysqli -> connect_errno) {
            echo 'Failed to connect to MYSQL: '.$mysqli -> connect_error;
        }

        return $mysqli;
    }

    ?>
