<?php

namespace WhatsAppPHP\Entity;

use InvalidArgumentException;
use WhatsAppPHP\Client;
use WhatsAppPHP\Exception\DownloadMediaException;
use WhatsAppPHP\Util;

/**
 * WhatsApp PHP Profile entity.
 * @author Gabriel Silva
 * @license MIT
 */
class Profile
{
    /**
     * Profile number.
     * @var string
     */
    private $number;

    /**
     * Profile public name.
     * @var string
     */
    private $name;

    /**
     * Profile saved contact name, if any.
     * @var string|null
     */
    private $contactName;

    /**
     * Profile short name, if any.
     * @var string|null
     */
    private $shortname;

    /**
     * Profile picture URL, if available.
     * @var string|null
     */
    private $profilePicture;

    /**
     * User status, if available.
     * @var string|null
     */
    private $status;

    /**
     * Is user saved in my contacts?
     * @var bool
     */
    private $isSaved = false;

    /**
     * Is user blocked?
     * @var bool
     */
    private $isBlocked = false;

    /**
     * Is user a business account?
     * @var bool
     */
    private $isBusiness = false;

    /**
     * Is user an enterprise account?
     * @var bool
     */
    private $isEnterprise = false;

    /**
     * Is user myself?
     * @var bool
     */
    private $isMe = false;

    /**
     * Is a valid WA user?
     * @var bool
     */
    private $isValid = false;

    /**
     * Create Profile entity.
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
     * Gets the profile phone number.
     * @return string Profile number.
     */
    public function getNumber()
    {
        return $this->number;
    }

    /**
     * Gets the profile public name.
     * @return string Public name.
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Gets the profile saved contact name, if any.
     * @return string|null Contact name.
     */
    public function getContactName()
    {
        return $this->contactName;
    }

    /**
     * Gets the profile short name, if any.
     * @return string|null Profile short name.
     */
    public function getShortName()
    {
        return $this->shortname;
    }

    /**
     * Gets the profile picture URL, if available.
     * @return string|null Profile picture URL.
     */
    public function getProfilePictureUrl()
    {
        return $this->profilePicture;
    }

    /**
     * Gets the profile status, if available.
     * @return string|null User status.
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * Gets if the user is saved in your phone contacts.
     * @return bool Is user saved in my contacts?
     */
    public function isSaved()
    {
        return $this->isSaved;
    }

    /**
     * Gets if the user was blocked by me.
     * @return bool Is user blocked?
     */
    public function isBlocked()
    {
        return $this->isBlocked;
    }

    /**
     * Gets if the profile is a business account.
     * @return bool Is user a business account?
     */
    public function isBusiness()
    {
        return $this->isBusiness;
    }

    /**
     * Gets if the profile is an enterprise account.
     * @return bool Is user an enterprise account?
     */
    public function isEnterprise()
    {
        return $this->isEnterprise;
    }

    /**
     * Gets if the profile is from the currently logged in user.
     * @return bool Is user myself?
     */
    public function isMe()
    {
        return $this->isMe;
    }

    /**
     * Gets if the user is a valid WhatsApp account.
     * @return bool Is a valid WA user?
     */
    public function isValid()
    {
        return $this->isValid;
    }

    /**
     * Gets the messages from this profile.
     * @param int|null $limit (Optional) Maximum number of messages to fetch. Leave blank to get as many as possible.
     * @return Message[] Returns a list of messages.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function getMessages(?int $limit = null)
    {
        return Client::getInstance()->getMessages($this->getNumber(), $limit);
    }

    /**
     * Sends a text message to this profile.
     * @param string|Message $message Message body or a message instance created from `Message::create()` method.
     * @return bool Returns true on success, false on failure.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function sendMessage($message)
    {
        if ($message instanceof Message) {
            return $message->send($this->getNumber());
        }

        if (is_null($message)) {
            throw new InvalidArgumentException('Message body cannot be null');
        }

        return Client::getInstance()->sendMessage($this->getNumber(), $message);
    }

    /**
     * Sends a location pin to this profile.
     * @param int $latitude Latitude coordinates.
     * @param int $longitude Longitude coordinates.
     * @param string|null $address (Optional) Address name to include in the message.
     * @param string|null $url (Optional) URL to include in the message.
     * @return bool Returns true on success, false on failure.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function sendLocation(int $latitude, int $longitude, ?string $address = null, ?string $url = null)
    {
        return Client::getInstance()->sendLocation($this->getNumber(), $latitude, $longitude, $address, $url);
    }

    /**
     * Sends a media message to this profile.
     * @param string $file File location path or remote URL.
     * @param string|null $message (Optional) Caption to send with the media.
     * @param bool $viewOnce (Optional) Send the media as view once.
     * @param bool $asDocument (Optional) Send the media as a document.
     * @param bool $asVoice (Optional) Send audio media as a voice.
     * @param bool $asGif (Optional) Send video media as a GIF.
     * @param bool $asSticker (Optional) Send image media as a sticker.
     * @return bool Returns true on success, false on failure.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function sendMedia(string $file, ?string $message = null, bool $viewOnce = false, bool $asDocument = false, bool $asVoice = false, bool $asGif = false, bool $asSticker = false)
    {
        return Client::getInstance()->sendMedia($this->getNumber(), $file, $message, $viewOnce, $asDocument, $asVoice, $asGif, $asSticker);
    }

    /**
     * Sends a sticker to this profile.
     * @param string $file Sticker image file location path or remote URL.
     * @return bool Returns true on success, false on failure.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function sendSticker(string $file)
    {
        return $this->sendMedia($file, null, false, false, false, false, true);
    }

    /**
     * Sends a voice message to this profile.
     * @param string $file Audio file location path or remote URL.
     * @param bool $viewOnce (Optional) Send the audio as view once.
     * @return bool Returns true on success, false on failure.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function sendVoice(string $file, bool $viewOnce = false)
    {
        return $this->sendMedia($file, null, $viewOnce, false, true);
    }

    /**
     * Downloads the profile picture, if available, to the local disk.
     * @param string $path Location folder in where to salve the file.
     * @param string $filename (Optional) Custom filename to set, leave blank to use the original filename.
     * @return string|null Returns the downloaded file location.
     * @throws DownloadMediaException Throws an exception if the download fails.
     */
    public function downloadProfilePicture(string $path, ?string $filename = null)
    {
        if (is_null($this->getProfilePictureUrl())) {
            return null;
        }

        return Util::downloadFile($this->getProfilePictureUrl(), $path, $filename);
    }

    /**
     * Searches for a message in this profile.
     * @param string $query Query string to search.
     * @param int|null $limit (Optional) Maximum number of messages to fetch.
     * @param int|null $page (Optional) Results page number.
     * @return Message[] Returns a list of messages.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function searchMessages(string $query, ?int $limit = null, ?int $page = null)
    {
        return Client::getInstance()->searchMessages($query, $this->getNumber(), $limit, $page);
    }
}
