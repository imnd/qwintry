<?php

namespace app\models;

use Yii;
use yii\helpers\Url;
use yii\web\UploadedFile;
use yii\db\ActiveRecord;
use app\components\PhotoManager;
use \app\helpers\FileHelper;

/**
 * This is the model class for table "file".
 *
 * @property integer $id
 * @property string $filepath
 * @property string $role
 * @property integer $relatedId
 * @property string $note
 * @property string $storage
 * @property int $modification
 * @property string $create_time
 * @property string $update_time
 */
class File extends \yii\db\ActiveRecord
{
    /**
     * File name on mass upload with DropZone widget. 
     * @var string
     */
    public $uploadName;

    public $fileUpload;
    public $base64Data; // through api, it's base64 data provided
    public $base64Extension;

    public static $allowedExts = ['gif', 'png', 'jpg', 'jpeg', 'pdf'];
    public static $imageExts = ['gif', 'png', 'jpg', 'jpeg'];

    const ROLE_INVOICE = 'invoice';
    const ROLE_PASSPORT = 'passport';
    const ROLE_PACKAGE_PHOTO = 'package_photo';
    const ROLE_SPEC_REQUEST_OPERATOR = 'spec_request_operator';
    const ROLE_SPEC_REQUEST_CUSTOMER = 'spec_request_customer';

    const PRESET_THUMB = 'thumbnail';

    const STORAGE_FS_PRIVATE = 'private';
    const STORAGE_S3_PRIVATE = 's3_private';

    const PERM_VIEW = 'fileView';

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'file';
    }

    /**
     * (non-PHPdoc)
     * @see \yii\base\Component::behaviors()
     */
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => 'yii\behaviors\TimestampBehavior',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['create_time', 'update_time'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => 'update_time',
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['base64Data', 'base64Extension', 'storage'], 'safe'],
            ['base64Extension', 'in', 'range' => self::$allowedExts],
            ['fileUpload', 'file', 'extensions' => implode(',', self::$allowedExts)],
            [['relatedId'], 'integer'],
            [['filepath', 'note'], 'string', 'max' => 255],
            [['extension'], 'string', 'max' => 4],
            [['role', 'storage'], 'string', 'max' => 100]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'shipment_id' => 'Shipment ID',
            'filepath' => 'Filepath',
            'type' => 'Type',
            'role' => 'Role',
            'note' => 'Note',
            'storage' => 'Storage',
        ];
    }

    /**
     * (non-PHPdoc)
     * @see \yii\db\BaseActiveRecord::beforeSave($insert)
     */
    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {

            if ($object = $this->getRelatedObject()) {
                $this->store_id = $object->store_id;
                $this->hub_id = $object->hub_id;
            }

            if (empty($this->storage))
                $this->storage = self::STORAGE_FS_PRIVATE;

            FileHelper::createDirectory($this->getStorageDir());

            // upload with DropZone
            if ($insert && !empty($this->uploadName)) {
                $uploadedFilePath = $this->getUploadedFilePath();
                if (!file_exists($uploadedFilePath))
                    throw new \Exception("Couldnt save file!");

                $this->extension = FileHelper::getExtension($this->uploadName);
                $this->filepath = $this->role . '/' . $this->resolveBasename() . '.' . $this->extension;
                rename($uploadedFilePath, $this->getStorageFilePath());
            }

            if (empty($this->fileUpload))
                $this->fileUpload = UploadedFile::getInstance($this, 'fileUpload');

            if (!empty($this->fileUpload)) {
                $filename = $this->resolveBasename() . '.' . $this->fileUpload->extension;
                $this->extension = $this->fileUpload->extension;
                $this->filepath = $this->role . '/' . $filename;
                $this->fileUpload->saveAs($this->getStorageFilePath());
            }

            if (!empty($this->base64Data)) {
                $data = base64_decode($this->base64Data);
                if (empty($data))
                    throw new \Exception("Couldnt decode file data!");

                $this->extension = $this->base64Extension;
                $filename = $this->resolveBasename() . '.' . $this->base64Extension;
                $this->filepath = $this->role . '/' . $filename;
                file_put_contents($this->getStorageFilePath(), $data);
            }

            if (!$insert && $this->storage == self::STORAGE_FS_PRIVATE) {
                $changedFields = $this->getDirtyAttributes();
                if (!empty($changedFields['storage']) && File::findOne($this->id)->storage == self::STORAGE_S3_PRIVATE) {
                    // copy from S3 back to filesystem
                    $result = Yii::$app->s3->getObject([
                        'Bucket' => Yii::$app->s3->bucket,
                        'Key' => $this->filepath
                    ]);

                    if (file_put_contents($this->getStorageFilePath(), $result['Body'])) {
                        Yii::$app->s3->deleteObject([
                            'Bucket' => Yii::$app->s3->bucket,
                            'Key' => $this->filepath
                        ]);
                    }
                }
            }

            if ($this->storage == self::STORAGE_S3_PRIVATE) {
                Yii::$app->s3->upload($this->getStorageFilePath(), $this->filepath);
                unlink($this->getStorageFilePath());
            }

            return true;
        }
        return false;
    }

    /**
     * (non-PHPdoc)
     * @see \yii\db\BaseActiveRecord::beforeDelete()
     */
    public function beforeDelete()
    {
        if (parent::beforeDelete()) {
            if (!$this->unlinkFile()) {
                $msg = 'Couldnt delete file ' . $this->filepath . ' from ' . $this->storage;
                Yii::warning($msg);
                Yii::$app->session->addFlash('warning', $msg);
            }
            return true;
        }
    }

    /**
     * Deletes all by condition and triggers events
     * 
     * @param array $where 
     */
    public static function deleteAllByCond($where=[])
    {
        $files = File::find()->where($where)->all();
        foreach ($files as $file) {
            $file->delete();
        }
    }

    /**
     * Returns the path of the uploaded with DropZone file
     * @return string
     */
    public function getUploadedFilePath()
    {
        return $this->getStorageDir() . '/' . $this->uploadName;
    }

    /**
     * Returns the path of the uploaded with DropZone file
     * @return string
     */
    public function getStorageFilePath()
    {
        return $this->getUploadDir() . '/' . $this->filepath;
    }

    /**
     * Returns the directory where the files are uploaded
     * @return string
     */
    public function getStorageDir()
    {
        return $this->getUploadDir() . '/' . $this->role;
    }

    /**
     * @return string
     */
    public function getUploadDir()
    {
        //if ($this->storage == self::STORAGE_FS_PRIVATE) {
        return Yii::getAlias('@privatefiles');
        //}
    }

    /**
     * Returns file system path to current file
     *
     * @return string|boolean
     */
    public function getPath()
    {
        if ($this->storage == self::STORAGE_FS_PRIVATE) {
            return $this->getStorageFilePath();
        }
        return false;
    }

    /**
     * Returns absolute URL to the file download
     *
     * @return string file URL
     */
    public function getUrl()
    {
        //if ($this->storage == self::STORAGE_FS_PRIVATE) {
        return Url::to(['file/download', 'id' => $this->id]);
        //}
    }

    /**
     * Returns related object (object to which this file was attached)
     *
     * @return \yii\db\ActiveRecord
     */
    public function getRelatedObject()
    {
        switch ($this->role) {
            case self::ROLE_SPEC_REQUEST_CUSTOMER:
            case self::ROLE_SPEC_REQUEST_OPERATOR:
                return SpecRequest::findOne($this->relatedId);
            case self::ROLE_PACKAGE_PHOTO:
                return Incoming::findOne($this->relatedId);
            case self::ROLE_INVOICE:
                return ExpectedIncoming::findOne($this->relatedId);
            case self::ROLE_PASSPORT:
                return Outgoing::findOne($this->relatedId);
            default:
                return null;
        }
    }

    /**
     * Gets the last part of class name of the related object
     *
     * @return string
     */
    public function getRelatedClassName()
    {
        $relatedObject = $this->getRelatedObject();
        $classNameParts = explode('\\', get_class($relatedObject));
        return $classNameParts[count($classNameParts) - 1];
    }

    public function getImgPreset($role, $preset)
    {
        $presetModel = self::find()->where(['relatedId' => $this->relatedId, 'modification' => PhotoManager::resolveModificationHash($role, $preset)])->one();

        if ($presetModel) {
            return $presetModel;
        } else {
            Yii::$app->photoManager->format($this, $role, $preset);
            return self::find()->where(['relatedId' => $this->relatedId, 'modification' => PhotoManager::resolveModificationHash($role, $preset)])->one();
        }
    }

    /**
     * Returns file name without foldername
     * 
     * @return string
     */
    public function getFileName()
    {
        $filePathArr = explode('/', $this->filepath);
        if (isset($filePathArr[1]))
            return $filePathArr[1];
    }

    /**
     * Returns type of file
     * 
     * @return string
     */
    public function getFileType()
    {
        $ext = FileHelper::getExtension($this->filepath);
        return (in_array($ext, self::$imageExts) ? 'image' : 'doc');
    }

    /**
     * Resolves basename (filename without extension) that should be used in storage for this file
     *
     * @return string
     */
    protected function resolveBasename()
    {
        return sha1($this->role . $this->relatedId . time()) . '_' . rand(0, 1000000);
    }

    /**
     * @return []
     */
    public static function availableRoles()
    {
        return [
            self::ROLE_INVOICE => 'Invoice',
            self::ROLE_PASSPORT => 'Passport',
            self::ROLE_PACKAGE_PHOTO => 'Package Photo',
            self::ROLE_SPEC_REQUEST_OPERATOR => 'Special Request Operator Attachment',
            self::ROLE_SPEC_REQUEST_CUSTOMER => 'Special Request Customer Attachment',
        ];
    }

    /**
     * @return []
     */
    public static function availableStorages()
    {
        return [
            self::STORAGE_FS_PRIVATE => 'Private filesystem',
            self::STORAGE_S3_PRIVATE => 'Amazon S3',
        ];
    }

    /**
     * Unlinks file from appropriated filesystem
     *
     * @return void
     */
    public function unlinkFile()
    {
        if ($this->storage == self::STORAGE_FS_PRIVATE) {
            $file = $this->getStorageFilePath();
            return @unlink($file);
        }

        if ($this->storage == self::STORAGE_S3_PRIVATE) {
            return Yii::$app->s3->deleteObject([
                'Bucket' => Yii::$app->s3->bucket,
                'Key' => $this->filepath
            ]);
        }
    }

    /**
     * Performs output file's content into PHP standard output stream
     *
     * @return void
     */
    public function outputFile()
    {
        if ($this->storage == File::STORAGE_FS_PRIVATE) {
            //Yii::$app->response->sendFile(Yii::getAlias('@privatefiles/' . $this->filepath));
            $filepath = Yii::getAlias('@privatefiles/' . $this->filepath);

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $type = finfo_file($finfo, $filepath);
            finfo_close($finfo);

            header("Content-Type: $type");
            echo file_get_contents($filepath);

        } elseif ($this->storage == File::STORAGE_S3_PRIVATE) {
            $result = Yii::$app->s3->getObject([
                'Bucket' => Yii::$app->s3->bucket,
                'Key' => $this->filepath
            ]);
            header("Content-Type: {$result['ContentType']}");
            echo $result['Body'];
        }

        exit(); // exit to prevent rewrite of content type..
    }

    /**
     * Copies directory contents
     *
     * @param string $dir path to the directory
     *
     * @return bool whether operation has successfully completed
     */
    public function copyTo($dir)
    {
        if ($this->storage == File::STORAGE_FS_PRIVATE) {
            //Yii::$app->response->sendFile(Yii::getAlias('@privatefiles/' . $this->filepath));
            $filepath = Yii::getAlias('@privatefiles/' . $this->filepath);

            return copy($filepath, Yii::getAlias($dir));

        } elseif ($this->storage == File::STORAGE_S3_PRIVATE) {
            $result = Yii::$app->s3->getObject([
                'Bucket' => Yii::$app->s3->bucket,
                'Key' => $this->filepath
            ]);

            return file_put_contents(Yii::getAlias($dir), $result['Body']);
        }
    }
}
