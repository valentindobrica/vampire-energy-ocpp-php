<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V21\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V21\Enums\MessageFormat;

class MessageContentType extends Datatype
{
    /**
     * Format of the message.
     */
    public MessageFormat $format;

    /**
     * Message language identifier. Contains a language code as defined in <<ref-RFC5646,[RFC5646]>>.
     */
    public ?string $language = null;

    /**
     * *(2.1)* Required. Message contents. +
     * Maximum length supported by Charging Station is given in OCPPCommCtrlr.FieldLength["MessageContentType.content"].
     *     Maximum length defaults to 1024.
     */
    public string $content;

    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public function __construct(
        MessageFormat $format,
        string $content,
        ?string $language = null,
        ?object $customData = null,
    ) {
        $this->format = $format;
        $this->language = $language;
        $this->content = $content;
        $this->customData = $customData;
    }
}
