<?php

class GalleryImages extends AbstractPicoPlugin
{

    const API_VERSION = 2;
    protected $enabled = true;

    public function onPageRendering(&$Twig, &$TwigVars)
    {
        $TwigVars['GalleryImages'] = $this;
    }

    public function test($path = null)
    {
        return $path;
    }

    public function get($path = null)
    {
        $result = [];
        $path = $_SERVER['DOCUMENT_ROOT'] . '/' . $path;
        if (is_dir($path)) {
            if ($dh = opendir($path)) {
                while (($file = readdir($dh)) !== false) {
                    if (filetype($path . $file) == 'file' && substr($file, 0, 1) != '.') {
                        $result[] = [
                            'image' => $file,
                            'thumb' => 'thumbnails/' . pathinfo($file, PATHINFO_FILENAME) . '.jpg'
                        ];
                    }
                }
                closedir($dh);
            }
        }
        return $result;
    }

    public function get_yaml($path = null)
    {
        $result = 'bla';
    }
}


