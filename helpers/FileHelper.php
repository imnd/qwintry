<?php
namespace app\helpers;

class FileHelper extends \yii\helpers\BaseFileHelper
{
    public static function createArchive($params)
    {
        $zipArchive = new \ZipArchive();

        if (!$zipArchive->open($params['archivePath'], \ZIPARCHIVE::OVERWRITE))
            throw new Exception("Failed to create archive");

        $zipArchive->addGlob($params['filePath'] . "/*", 0, array('add_path' => 'files/', 'remove_all_path' => TRUE));

        if ($zipArchive->status != \ZIPARCHIVE::ER_OK)
            throw new Exception('Failed to write files to zip');

        return $zipArchive->close();
    }

    public static function recursiveRmdir($dir)
    {
        if (is_dir($dir)) {
            $objects = scandir($dir);
            foreach ($objects as $object) {
                if ($object != "." && $object != "..") {
                    if (filetype($dir . "/" . $object) == "dir") self::recursiveRmdir($dir . "/" . $object); else unlink($dir . "/" . $object);
                }
            }
            reset($objects);
            rmdir($dir);
        }
    }

    public static function getExtension($path)
    {
        return pathinfo($path, PATHINFO_EXTENSION);
    }
}