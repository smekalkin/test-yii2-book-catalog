<?php

namespace app\models;

use yii\db\ActiveRecord;
use yii\web\UploadedFile; // used in uploadCover()

/**
 * This is the model class for table "book".
 *
 * @property int $id
 * @property string $title
 * @property int $year
 * @property string $description
 * @property string $isbn
 * @property string $cover_image
 *
 * @property AuthorBook[] $authorBooks
 * @property Author[] $authors
 */
class Book extends ActiveRecord
{
    public $imageFile = null;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'book';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'year', 'description', 'isbn'], 'required'],
            [['year'], 'integer'],
            [['description'], 'string'],
            [['isbn'], 'string', 'max' => 20],
            [['title'], 'string', 'max' => 255],
            [['cover_image'], 'string', 'max' => 255],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'jpg,jpeg,png,gif,webp', 'maxSize' => 5 * 1024 * 1024, 'checkExtensionByMimeType' => false],
        ];
    }

    public function uploadCover(): bool
    {
        if (!($this->imageFile instanceof UploadedFile)) {
            return true;
        }

        $dir = \Yii::getAlias('@webroot/uploads/covers');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = uniqid('cover_') . '.' . $this->imageFile->extension;
        if (!$this->imageFile->saveAs($dir . '/' . $filename)) {
            return false;
        }

        $this->cover_image = '/uploads/covers/' . $filename;
        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Название',
            'year' => 'Год издания',
            'description' => 'Описание',
            'isbn' => 'ISBN',
            'cover_image' => 'Обложка',
            'imageFile' => 'Обложка',
        ];
    }

    /**
     * Gets query for [[AuthorBooks]].
     */
    public function getAuthorBooks()
    {
        return $this->hasMany(AuthorBook::class, ['book_id' => 'id']);
    }

    /**
     * Gets query for [[Authors]].
     */
    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])->viaTable('author_book', ['book_id' => 'id']);
    }
}