<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Datatypes;

use VampireEnergy\Ocpp\Datatype;
use VampireEnergy\Ocpp\V201\Enums\MessageFormat;

class MessageContentType extends Datatype
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    /**
     * Message_ Content. Format. Message_ Format_ Code
     * urn:x-enexis:ecdm:uid:1:570848
     * Format of the message.
     */
    public MessageFormat $format;

    /**
     * Message_ Content. Language. Language_ Code
     * urn:x-enexis:ecdm:uid:1:570849
     * Message language identifier. Contains a language code as defined in <<ref-RFC5646,[RFC5646]>>.
     */
    public ?string $language = null;

    /**
     * Message_ Content. Content. Message
     * urn:x-enexis:ecdm:uid:1:570852
     * Message contents.
     */
    public string $content;

    public function __construct(
        MessageFormat $format,
        string $content,
        ?object $customData = null,
        ?string $language = null,
    ) {
        $this->customData = $customData;
        $this->format = $format;
        $this->language = $language;
        $this->content = $content;
    }
}
