<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Datatype;

class EVSEType extends Datatype
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Identified_ Object. MRID. Numeric_ Identifier
     * urn:x-enexis:ecdm:uid:1:569198
     * EVSE Identifier. This contains a number (> 0) designating an EVSE of the Charging Station.
     */
    public int $id;

    /**
     * An id to designate a specific connector (on an EVSE) by connector index number.
     */
    public ?int $connectorId = null;

    public function __construct(int $id, ?object $customData = null, ?int $connectorId = null)
    {
        $this->customData = $customData;
        $this->id = $id;
        $this->connectorId = $connectorId;
    }
}
