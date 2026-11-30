<?php

class Cookie extends AbstractPicoPlugin
{

    const API_VERSION = 2;
    protected $enabled = true;

    public function onPageRendering(&$Twig, &$TwigVars)
    {
        $TwigVars['Cookie'] = $this;
    }

    public function test($path = null)
    {
        return $path;
    }

    public function isCookie($name)
    {
        $result = false;

        if (array_key_exists($name, $_COOKIE)) {
            $result = true;
        }
        return $result;
    }

    public function getCookie($name)
    {
        $result = '';
        if (array_key_exists('name', $_COOKIE)) {
            $result = $_COOKIE['name'];
        }
        return $result;
    }
}
