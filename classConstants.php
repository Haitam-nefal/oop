<?php


class GodBy{
    const MESSAGE = "GODBY HAITAM, SEE YOU LATER !" ;

    public function echoMessage(){
        echo self::MESSAGE . " From the function echoMessage \n" ;
    }
}

echo GodBy::MESSAGE . "\n" ;
$firstObject = new GodBy() ;
$firstObject->echoMessage() ;