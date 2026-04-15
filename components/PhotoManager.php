<?php

namespace app\components;

use Yii;
use yii\base\Component;
use app\models\File;
use yii\image\ImageDriver;
use app\helpers\FileHelper;
use yii\web\UploadedFile;

class PhotoManager extends Component
{
    /**
     * Photo modifications configuration.
     *
     * Format example:
     *   'avatar' => array(
     *       'small' => array(
     *           'width' => 50,
     *       ),
     *       'medium' => array(
     *           'width' => 100,
     *           'height' => 100,
     *       ),
     *   )
     *
     * @var []
     */
    public $formats = [];

    const NO_FILE_ICON = 'no-file.png';

    /**
     * Creates modification hash
     *
     * @param strin $groupName
     * @param string $formatName
     *
     * @return int modification hash
     */
    public static function resolveModificationHash($groupName, $formatName)
    {
        return crc32($groupName . '_' . $formatName);
    }

    /**
     * Creates photo's copies with different resolutions
     *
     * @param File $file original file record
     * @param string $groupName photo group name
     * @param string $formatName photo format name
     *
     * @return bool whether operation has successfully completed
     */
    public function format(File $file, $groupName, $formatName = null)
    {
        if (!isset($this->formats[$groupName])) {
            return false;
        }
        if (isset($formatName) && !isset($this->formats[$groupName][$formatName])) {
            return false;
        }
        if (isset($formatName)) {
            return $this->createCopyWithFormatting(
                $file, $this->formats[$groupName][$formatName],
                self::resolveModificationHash($groupName, $formatName)
            );
        }
        foreach ($this->formats[$groupName] as $format => $config) {
            if (!$this->createCopyWithFormatting($file, $config, self::resolveModificationHash($groupName, $format))) {
                return false;
            }
        }
        return true;
    }

    /**
     * Creates a photo's copy with specified resolution
     *
     * @param File $file original file record
     * @param ImageDriver $image driver for the image
     * @param array $config formatting configuration
     * @param int $modificationHash modification hash code
     *
     * @return bool whether operation has successfully completed
     */
    public function createCopyWithFormatting(File $file, array $config, $modificationHash)
    {
        if (!empty($file->base64Data)) {
            $path = tempnam(Yii::getAlias('@app') . '/runtime', 'photoManager');
            $resource = fopen($path, 'w');
            if (!fwrite($resource, base64_decode($file->base64Data))) {
                fclose($resource);
                return null;
            }
        } else {
            $path = $file->getPath();
        }

        if (!file_exists($path))
            $path = \Yii::getAlias(Yii::$app->params['imagesDir']) . '/' . self::NO_FILE_ICON;

        $image = Yii::$app->image->load($path);

        if (!$image = $this->resizeImage($image, $config)) {
            if (!empty($file->base64Data)) {
                @unlink($path);
            }
            return false;
        }

        $outputFile = new File();
        if (empty($file->base64Extension)) {
            $outputFile->base64Extension = pathinfo($file->filepath, PATHINFO_EXTENSION);
        } else {
            $outputFile->base64Extension = $file->base64Extension;
        }
        $outputFile->note = $file->note;
        $outputFile->relatedId = $file->relatedId;
        $outputFile->role = $file->role;
        $outputFile->modification = 1; // TODO: calculate modification hash
        $outputFile->base64Data = base64_encode($image);
        $outputFile->modification = $modificationHash;

        if (!empty($file->base64Data)) {
            @unlink($path);
        }

        return $outputFile->save();
    }

    /**
     *
     * @param ImageDriver $image driver for the image
     * @param array $config
     *
     * @return ImageDriver|false resized image object
     */
    protected function resizeImage($image, array $config)
    {
        $scaleX = isset($config['width']) ? $config['width'] / $image->width : null;
        $scaleY = isset($config['height']) ? $config['height'] / $image->height : null;
        $doResize = true;
        if (!isset($scaleX) && !isset($scaleY)) {
            $doResize = false;
        } else if (!isset($scaleX)) {
            $scaleX = $scaleY;
        } else if (!isset($scaleY)) {
            $scaleY = $scaleX;
        }
        if ($doResize) {
            $scale = $scaleX > $scaleY ? $scaleY : $scaleX;
            $newWidth = round($image->width * $scale);
            $newHeight = round($image->height * $scale);
            $image = $image->resize($newWidth, $newHeight);
        }
        return $image ? $image : false;
    }
}