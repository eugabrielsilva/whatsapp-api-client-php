<?php

namespace WhatsAppPHP\Entity;

use WhatsAppPHP\Exception\DownloadMediaException;
use WhatsAppPHP\Util;

/**
 * WhatsApp PHP Media entity.
 * @author Gabriel Silva
 * @license MIT
 */
class Media
{
    /**
     * Media URL.
     * @var string
     */
    private $url;

    /**
     * Media mime type, if any.
     * @var string|null
     */
    private $type;

    /**
     * Media extension.
     * @var string|null
     */
    private $extension;

    /**
     * Media custom filename, if any.
     * @var string|null
     */
    private $filename;

    /**
     * Is the media a document?
     * @var bool
     */
    private $isDocument = false;

    /**
     * Is the media a voice note?
     * @var bool
     */
    private $isVoice = false;

    /**
     * Create Media entity.
     * @param array $data (Optional) Associative array of data to populate.
     */
    public function __construct(array $data = [])
    {
        foreach ($data as $key => $value) {
            $key = Util::snakeToCamelCase($key);
            $this->{$key} = $value;
        }
    }

    /**
     * Gets the media URL.
     * @return string Media URL.
     */
    public function getURL()
    {
        return $this->url;
    }

    /**
     * Sets the media URL.
     * @param string $url Media URL to set.
     * @return $this Returns the current instance for nested calls.
     */
    public function setURL(string $url)
    {
        $this->url = $url;
        return $this;
    }

    /**
     * Gets the media mime type, if any.
     * @return string|null Media mime type.
     */
    public function getType()
    {
        if (!is_null($this->type)) {
            return $this->type;
        }

        if (!is_null($this->getURL())) {
            return mime_content_type($this->getURL());
        }

        return null;
    }

    /**
     * Gets the media extension.
     * @return string|null Media extension.
     */
    public function getExtension()
    {
        if (!is_null($this->extension)) {
            return $this->extension;
        }

        if (!is_null($this->getURL())) {
            return pathinfo($this->getURL(), PATHINFO_EXTENSION);
        }

        return null;
    }

    /**
     * Gets the media custom filename, if any.
     * @return string|null Media filename.
     */
    public function getFilename()
    {
        if (!is_null($this->filename)) {
            return $this->filename;
        }

        if (!is_null($this->getURL())) {
            return pathinfo($this->getURL(), PATHINFO_BASENAME);
        }

        return null;
    }

    /**
     * Gets if the media is a document.
     * @return bool Is the media a document?
     */
    public function isDocument()
    {
        return $this->isDocument;
    }

    /**
     * Gets if the media is a voice note.
     * @return bool Is the media a voice note?
     */
    public function isVoice()
    {
        return $this->isVoice;
    }

    /**
     * Sets the media as a document.
     * @param boolean $option (Optional) Option to set.
     * @return $this Returns the current instance for nested calls.
     */
    public function asDocument(bool $option = true)
    {
        $this->isDocument = $option;
        return $this;
    }

    /**
     * Sets the media as a voice note.
     * @param boolean $option (Optional) Option to set.
     * @return $this Returns the current instance for nested calls.
     */
    public function asVoice(bool $option = true)
    {
        $this->isVoice = $option;
        return $this;
    }

    /**
     * Downloads the media file, if available, to the local disk.
     * @param string $path Location folder in where to salve the file.
     * @param string $filename (Optional) Custom filename to set, leave blank to use the original filename.
     * @return string Returns the downloaded file location.
     * @throws DownloadMediaException Throws an exception if the download is not available or the download fails.
     */
    public function downloadFile(string $path, ?string $filename = null)
    {
        if (is_null($this->getURL())) {
            throw new DownloadMediaException("Media is not available for download.");
        }

        return Util::downloadFile($this->getURL(), $path, $filename);
    }

    /**
     * Creates a new media.
     * @param string $url Path to the new media.
     * @return Media Returns a new Media instance.
     */
    public static function create(string $url)
    {
        $media = new self;
        $media->setURL($url);
        return $media;
    }
}
