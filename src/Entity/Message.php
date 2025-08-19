<?php

namespace WhatsAppPHP\Entity;

use DateTime;
use InvalidArgumentException;
use WhatsAppPHP\Client;
use WhatsAppPHP\Enums\MessageType;
use WhatsAppPHP\Util;

/**
 * WhatsApp PHP Message entity.
 * @author Gabriel Silva
 * @license MIT
 */
class Message
{
    /**
     * Message ID.
     * @var string
     */
    private $id;

    /**
     * Message type.
     * @var string
     */
    private $type;

    /**
     * Message from number.
     * @var string
     */
    private $from;

    /**
     * Message to number.
     * @var string
     */
    private $to;

    /**
     * Message body.
     * @var string|null
     */
    private $body;

    /**
     * Message date.
     * @var DateTime|string
     */
    private $date;

    /**
     * Is message temporary?
     * @var bool
     */
    private $isTemporary = false;

    /**
     * Is forwarded message?
     * @var bool
     */
    private $isForwarded = false;

    /**
     * Was the message sent by me?
     * @var bool
     */
    private $isMine = false;

    /**
     * Is message from a broadcast?
     * @var bool
     */
    private $isBroadcast = false;

    /**
     * Message media, if any.
     * @var Media|null
     */
    private $media;

    /**
     * Message location, if any.
     * @var Location|null
     */
    private $location;

    /**
     * Message reply to ID.
     * @var string|null
     */
    private $replyTo;

    /**
     * If the message is pending a media send.
     * @var bool
     */
    private $_isPendingMediaSend = false;

    /**
     * If the message is pending a location send.
     * @var bool
     */
    private $_isPendingLocationSend = false;

    /**
     * Message from profile.
     * @var Profile|null
     */
    private $_fromProfile;

    /**
     * Message to profile
     * @var Profile|null
     */
    private $_toProfile;

    /**
     * Create Message entity.
     * @param array $data (Optional) Associative array of data to populate.
     */
    public function __construct(array $data = [])
    {
        foreach ($data as $key => $value) {
            if (is_null($value)) {
                continue;
            }

            if ($key === 'media') {
                $this->withMedia(new Media($value));
            } else if ($key === 'location') {
                $this->withLocation(new Location($value));
            } else if ($key === 'timestamp') {
                $this->date = new DateTime("@$value");
            } else {
                $key = Util::snakeToCamelCase($key);
                $this->{$key} = $value;
            }
        }

        if (!is_null($this->media)) {
            switch ($this->getType()) {
                case MessageType::VOICE:
                    $this->media->asVoice();
                    break;
                case MessageType::DOCUMENT:
                    $this->media->asDocument();
                    break;
                default:
                    break;
            }
        }
    }

    /**
     * Gets the phone number of the message sender.
     * @return string Phone number.
     */
    public function getFrom()
    {
        return $this->from;
    }

    /**
     * Gets the profile of the message sender.
     * @return Profile|null Returns the profile if found.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function getFromProfile()
    {
        if (!is_null($this->_fromProfile)) {
            return $this->_fromProfile;
        }

        $this->_fromProfile = Client::getInstance()->getProfile($this->getFrom());
        return $this->_fromProfile;
    }

    /**
     * Gets the phone number of the message receiver.
     * @return string Phone number.
     */
    public function getTo()
    {
        return $this->to;
    }

    /**
     * Gets the profile of the message receiver.
     * @return Profile|null Returns the profile if found.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function getToProfile()
    {
        if (!is_null($this->_toProfile)) {
            return $this->_toProfile;
        }

        $this->_toProfile = Client::getInstance()->getProfile($this->getTo());
        return $this->_toProfile;
    }

    /**
     * Replies the message back to the sender.
     * @param string|Message $message Message body or another Message instance created from `Message::create()` method.
     * @return bool Returns true on success, false on failure.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function reply($message)
    {
        if ($message instanceof self) {
            $message = $message->to($this->getFrom())
                ->replyingTo($this->getId())
                ->send();
        }

        return Client::getInstance()->sendMessage($this->getFrom(), $message, $this->getId());
    }

    /**
     * Gets the current message ID.
     * @return string Message ID.
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Gets the current message type.
     * @return string Message type.
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Gets the current message body.
     * @return string|null Message body.
     */
    public function getBody()
    {
        return $this->body;
    }

    /**
     * Gets the message date.
     * @param string|null $format (Optional) Format the date instance to a date string.
     * @return DateTime|string Message date.
     */
    public function getDate(?string $format = null)
    {
        if (!is_null($format)) {
            return $this->date->format($format);
        }

        return $this->date;
    }

    /**
     * Gets if the message is temporary.
     * @return boolean Is message temporary?
     */
    public function isTemporary()
    {
        return $this->isTemporary;
    }

    /**
     * Gets if the message was forwarded.
     * @return boolean Is forwarded message?
     */
    public function isForwarded()
    {
        return $this->isForwarded;
    }

    /**
     * Gets if the message was sent by me.
     * @return boolean Was the message sent by me?
     */
    public function isMine()
    {
        return $this->isMine;
    }

    /**
     * Gets if the message is from a broadcast.
     * @return boolean Is message from a broadcast?
     */
    public function isBroadcast()
    {
        return $this->isBroadcast;
    }

    /**
     * Gets the message media, if any.
     * @return Media|null Message media or null if empty.
     */
    public function getMedia()
    {
        return $this->media;
    }

    /**
     * Gets the message location, if any.
     * @return Location|null Message location or null if empty.
     */
    public function getLocation()
    {
        return $this->location;
    }

    /**
     * Sets the current message body.
     * @param string|null $message Message body.
     * @return $this Returns the current instance for nested calls.
     */
    public function setBody(?string $message)
    {
        $this->body = $message;
        return $this;
    }

    /**
     * Sets the current message target phone number.
     * @param string $message Phone number.
     * @return $this Returns the current instance for nested calls.
     */
    public function to(string $number)
    {
        $this->to = $number;
        return $this;
    }

    /**
     * Sets a media to be sent with the current message.
     * @param Media $media Media instance created from `Media::create()` method.
     * @return $this Returns the current instance for nested calls.
     */
    public function withMedia(Media $media)
    {
        $this->media = $media;
        $this->_isPendingMediaSend = true;
        return $this;
    }

    /**
     * Removes the current message media.
     * @return $this Returns the current instance for nested calls.
     */
    public function removeMedia()
    {
        $this->media = null;
        $this->_isPendingMediaSend = false;
        return $this;
    }

    /**
     * Sets the current message as temporary.
     * @param boolean $option True or false to set as temporary.
     * @return $this Returns the current instance for nested calls.
     */
    public function asTemporary(bool $option = true)
    {
        $this->isTemporary = $option;
        return $this;
    }

    /**
     * Sets a location to be sent with the current message.
     * @param Location $location Location instance created from `Location::create()` method.
     * @return $this Returns the current instance for nested calls.
     */
    public function withLocation(Location $location)
    {
        $this->location = $location;
        $this->_isPendingLocationSend = true;
        return $this;
    }

    /**
     * Removes the current message location.
     * @return $this Returns the current instance for nested calls.
     */
    public function removeLocation()
    {
        $this->location = null;
        $this->_isPendingLocationSend = false;
        return $this;
    }

    /**
     * Gets the message Reply To ID.
     * @return string|null Reply To ID, if any.
     */
    public function getReplyTo()
    {
        return $this->replyTo;
    }

    /**
     * Sets a message Reply To ID.
     * @param string $id Reply To ID to set.
     * @return $this Returns the current instance for nested calls.
     */
    public function replyingTo(string $id)
    {
        $this->replyTo = $id;
        return $this;
    }

    /**
     * Removes the message Reply To ID.
     * @return $this Returns the current instance for nested calls.
     */
    public function removeReplyTo()
    {
        $this->replyTo = null;
        return $this;
    }

    /**
     * Sends the current message.
     * @param string|null $number Target phone number to send message. If empty, will use the "To" number.
     * @return bool Returns true on success, false on failure.
     * @throws RequestException Throws an exception if the request fails.
     */
    public function send(?string $number = null)
    {
        if (!is_null($number)) {
            $this->to($number);
        }

        if (is_null($this->getTo())) {
            throw new InvalidArgumentException('Message "To" number cannot be null');
        }

        if ($this->_isPendingMediaSend && !is_null($this->getMedia())) {
            return Client::getInstance()->sendMedia($this->getTo(), $this->getMedia()->getURL(), $this->getBody(), $this->isTemporary(), $this->getMedia()->isDocument(), $this->getMedia()->isVoice(), false, false, $this->getReplyTo());
        }

        if ($this->_isPendingLocationSend && !is_null($this->location)) {
            return Client::getInstance()->sendLocation($this->getTo(), $this->location->getLatitude(), $this->location->getLongitude(), $this->location->getAddress(), $this->location->getURL(), $this->getReplyTo());
        }

        if (is_null($this->getBody())) {
            throw new InvalidArgumentException('Message body cannot be null');
        }

        return Client::getInstance()->sendMessage($this->getTo(), $this->getBody(), $this->getReplyTo());
    }

    /**
     * Creates a new message.
     * @param string|null $body (Optional) Message body.
     * @return Message Returns a new Message instance.
     */
    public static function create(?string $body = null)
    {
        $message = new self;
        $message->setBody($body);
        return $message;
    }

    /**
     * Gets the message body as string.
     * @return string Message body.
     */
    public function __toString()
    {
        return $this->body;
    }
}
