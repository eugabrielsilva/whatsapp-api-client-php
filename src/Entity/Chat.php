<?php

namespace WhatsAppPHP\Entity;

use DateTime;
use InvalidArgumentException;
use WhatsAppPHP\Client;
use WhatsAppPHP\Util;

/**
 * WhatsApp PHP Chat entity.
 * @author Gabriel Silva
 * @license MIT
 */
class Chat
{
    /**
     * Chat ID / number.
     * @var string
     */
    private $id;

    /**
     * Contact name.
     * @var string
     */
    private $name;

    /**
     * Last message date.
     * @var DateTime|string
     */
    private $date;

    /**
     * Number of unread messages.
     * @var int
     */
    private $unreadMessages = 0;

    /**
     * Is the chat a group?
     * @var bool
     */
    private $isGroup = false;

    /**
     * Is the chat muted?
     * @var bool
     */
    private $isMuted = false;

    /**
     * Is the chat read-only?
     * @var bool
     */
    private $isReadonly = false;

    /**
     * Is the chat archived?
     * @var bool
     */
    private $isArchived = false;

    /**
     * Is the chat pinned?
     * @var bool
     */
    private $isPinned = false;

    /**
     * Chat profile.
     * @var Profile|null
     */
    private $_profile;

    /**
     * Create Chat entity.
     * @param array $data (Optional) Associative array of data to populate.
     */
    public function __construct(array $data = [])
    {
        foreach ($data as $key => $value) {
            if ($key === 'timestamp') {
                $this->date = new DateTime("@$value");
            } else {
                $key = Util::snakeToCamelCase($key);
                $this->{$key} = $value;
            }
        }
    }

    /**
     * Gets the current chat ID.
     * @return string Chat ID.
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Gets the chat contact name.
     * @return string Contact name.
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Gets the chat last message date.
     * @param string|null $format (Optional) Format the date instance to a date string.
     * @return DateTime|string Chat last message date.
     */
    public function getDate(?string $format = null)
    {
        if (!is_null($format)) {
            return $this->date->format($format);
        }

        return $this->date;
    }

    /**
     * Gets the number of unread messages.
     * @return int Unread messages.
     */
    public function getUnreadMessages()
    {
        return $this->unreadMessages;
    }

    /**
     * Gets if the chat is a group.
     * @return bool Is the chat a group?
     */
    public function isGroup()
    {
        return $this->isGroup;
    }

    /**
     * Gets if the chat is muted.
     * @return bool Is the chat muted?
     */
    public function isMuted()
    {
        return $this->isMuted;
    }

    /**
     * Gets if the chat is read-only.
     * @return bool Is the chat read-only?
     */
    public function isReadOnly()
    {
        return $this->isReadonly;
    }

    /**
     * Gets if the chat is archived.
     * @return bool Is the chat archived?
     */
    public function isArchived()
    {
        return $this->isArchived;
    }

    /**
     * Gets if the chat is pinned.
     * @return bool Is the chat pinned?
     */
    public function isPinned()
    {
        return $this->isPinned;
    }

    /**
     * Gets the profile associated with this chat.
     * @return Profile|null Returns the profile if found.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function getProfile()
    {
        if (!is_null($this->_profile)) {
            return $this->_profile;
        }

        $this->_profile = Client::getInstance()->getProfile($this->getId());
        return $this->_profile;
    }

    /**
     * Gets the messages from this chat.
     * @param int|null $limit (Optional) Maximum number of messages to fetch. Leave blank to get as many as possible.
     * @return Message[] Returns a list of messages.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function getMessages(?int $limit = null)
    {
        return Client::getInstance()->getMessages($this->getId(), $limit);
    }

    /**
     * Sends a text message to this chat.
     * @param string|Message $message Message body or a message instance created from `Message::create()` method.
     * @return bool Returns true on success, false on failure.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function sendMessage($message)
    {
        if ($message instanceof Message) {
            return $message->send($this->getId());
        }

        if (is_null($message)) {
            throw new InvalidArgumentException('Message body cannot be null');
        }

        return Client::getInstance()->sendMessage($this->getId(), $message);
    }

    /**
     * Sends a location pin to this chat.
     * @param int $latitude Latitude coordinates.
     * @param int $longitude Longitude coordinates.
     * @param string|null $address (Optional) Address name to include in the message.
     * @param string|null $url (Optional) URL to include in the message.
     * @return bool Returns true on success, false on failure.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function sendLocation(int $latitude, int $longitude, ?string $address = null, ?string $url = null)
    {
        return Client::getInstance()->sendLocation($this->getId(), $latitude, $longitude, $address, $url);
    }

    /**
     * Sends a media message to this chat.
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
        return Client::getInstance()->sendMedia($this->getId(), $file, $message, $viewOnce, $asDocument, $asVoice, $asGif, $asSticker);
    }

    /**
     * Sends a sticker to this chat.
     * @param string $file Sticker image file location path or remote URL.
     * @return bool Returns true on success, false on failure.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function sendSticker(string $file)
    {
        return $this->sendMedia($file, null, false, false, false, false, true);
    }

    /**
     * Sends a voice message to this chat.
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
     * Searches for a message in this chat.
     * @param string $query Query string to search.
     * @param int|null $limit (Optional) Maximum number of messages to fetch.
     * @param int|null $page (Optional) Results page number.
     * @return Message[] Returns a list of messages.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function searchMessages(string $query, ?int $limit = null, ?int $page = null)
    {
        return Client::getInstance()->searchMessages($query, $this->getId(), $limit, $page);
    }
}
