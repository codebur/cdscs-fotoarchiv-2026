<?php

use Symfony\Component\Yaml\Yaml;

class GalleryData extends AbstractPicoPlugin
{
    const API_VERSION = 2;

    protected $enabled = true;

    public function onTwigRegistered(\Twig\Environment &$twig)
    {
        $twig->addFunction(
            new \Twig\TwigFunction(
                'gallery_data',
                [$this, 'loadGalleryData']
            )
        );
        $twig->addFunction(
            new \Twig\TwigFunction(
                'gallery_captions',
                [$this, 'loadGalleryCaptions']
            )
        );
    }

    public function loadGalleryData(string $gallery): array
    {
        if (!preg_match('/^[a-zA-Z0-9_-]+$/D', $gallery)) {
            return [];
        }

        $filename = $this->getPico()->getRootDir()
            . 'assets/gallery/'
            . $gallery
            . '/data/images.yaml';

        if (!is_readable($filename)) {
            return [];
        }

        return Yaml::parseFile($filename) ?? [];
    }

    public function loadGalleryCaptions($gallery, $lang = 'de'): array
    {
        if (!preg_match('/^[a-zA-Z0-9_-]+$/D', $gallery)) {
            return [];
        }

        $filename = $this->getPico()->getRootDir()
            . 'assets/gallery/'
            . $gallery
            . '/data/'
            . 'captions.' . $lang . '.yaml'; // echo $filename;

        if (!is_readable($filename)) {
            return [];
        }

        return Yaml::parseFile($filename) ?? [];

    }
}
