<?php

function divide(int $x, int $y): float|int
{
    if ($y === 0)
        throw new Exception("cannot divide by 0 !");
    return $x / $y;
}


try {
    echo divide(11, 0);
} catch (Exception $e) {
    echo "Message : " . $e->getMessage() . "\n";
    echo "Trace : " . $e->getTraceAsString() . "\n";
    echo "Line : " . $e->getLine() . "\n";
    echo "File : " . $e->getFile() . "\n";
    // echo "Trace : " . $e->getTrace() . "\n";
} finally {
    echo "The Work is done !";
}

