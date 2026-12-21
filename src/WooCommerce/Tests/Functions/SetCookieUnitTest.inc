<?php

setcookie('a', '1');
\setcookie('b', '2');
SetCookie('c', '3');

wc_setcookie('a', '1');
$jar->setcookie('b', '2');
Jar::setcookie('c', '3');
Other\setcookie('d', '4');

class Jar {
    public function setcookie($name, $value) {}
}

function wc_setcookie($name, $value) {
    if ($name) {
        setcookie($name, $value);
    }
}

class CookieJar {
    public function wc_setcookie($name, $value) {
        setcookie($name, $value);
    }
}

use function Vendor\Cookies\setcookie;
setcookie('imported', 'value');
\setcookie('native', 'value');

use function setcookie as send_cookie;
