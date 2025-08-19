<?php

namespace WhatsAppPHP\Entity;

use WhatsAppPHP\Util;

/**
 * WhatsApp PHP Location entity.
 * @author Gabriel Silva
 * @license MIT
 */
class Location
{
    /**
     * Latitude coordinates.
     * @var int
     */
    private $latitude;

    /**
     * Longitude coordinates.
     * @var int
     */
    private $longitude;

    /**
     * Location name, if any.
     * @var string|null
     */
    private $name;

    /**
     * Location address, if any.
     * @var string|null
     */
    private $address;

    /**
     * Location URL, if any.
     * @var string|null
     */
    private $url;

    /**
     * Create Location entity.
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
     * Gets the location latitude coordinates.
     * @return int Latitude coordinates.
     */
    public function getLatitude()
    {
        return $this->latitude;
    }

    /**
     * Sets the location latitude coordinates.
     * @param int Latitude coordinates.
     * @return $this Returns the current instance for nested calls.
     */
    public function setLatitude(int $latitude)
    {
        $this->latitude = $latitude;
        return $this;
    }

    /**
     * Gets the location longitude coordinates.
     * @return int Longitude coordinates.
     */
    public function getLongitude()
    {
        return $this->longitude;
    }

    /**
     * Sets the location longitude coordinates.
     * @param int Longitude coordinates.
     * @return $this Returns the current instance for nested calls.
     */
    public function setLongitude(int $longitude)
    {
        $this->longitude = $longitude;
        return $this;
    }

    /**
     * Gets the location name, if any.
     * @return string|null Location name.
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Gets the location address, if any.
     * @return string|null Location address.
     */
    public function getAddress()
    {
        return $this->address;
    }

    /**
     * Sets the location address.
     * @param string|null Location address.
     * @return $this Returns the current instance for nested calls.
     */
    public function withAddress(?string $address)
    {
        $this->address = $address;
        return $this;
    }

    /**
     * Gets the location URL, if any.
     * @return string|null Location URL.
     */
    public function getURL()
    {
        return $this->url;
    }

    /**
     * Sets the location URL.
     * @param string|null Location URL.
     * @return $this Returns the current instance for nested calls.
     */
    public function withURL(?string $url)
    {
        $this->url = $url;
        return $this;
    }

    /**
     * Converts the location to a Google Maps link.
     * @return string Returns the URL.
     */
    public function toGoogleMaps()
    {
        return sprintf('https://www.google.com/maps?q=%s,%s', $this->getLatitude(), $this->getLongitude());
    }

    /**
     * Converts the location to an Apple Maps link.
     * @return string Returns the URL.
     */
    public function toAppleMaps()
    {
        return sprintf('https://maps.apple.com/?ll=%s,%s', $this->getLatitude(), $this->getLongitude());
    }

    /**
     * Converts the location to a Waze link.
     * @return string Returns the URL.
     */
    public function toWaze()
    {
        return sprintf('https://www.waze.com/ul?ll=%s,%s&navigate=yes', $this->getLatitude(), $this->getLongitude());
    }

    /**
     * Creates a new location.
     * @param integer $latitude Latitude coordinates.
     * @param integer $longitude Longitude coordinates.
     * @return Location Returns a new Location instance.
     */
    public static function create(int $latitude, int $longitude)
    {
        $location = new self;
        $location->setLatitude($latitude);
        $location->setLongitude($longitude);
        return $location;
    }
}
