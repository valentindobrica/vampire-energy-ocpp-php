<?php

declare(strict_types=1);

namespace VampireEnergy\Ocpp\V201\Calls;

use VampireEnergy\Ocpp\Messages\Call;
use VampireEnergy\Ocpp\V201\Datatypes\CertificateHashDataType;
use VampireEnergy\Ocpp\V201\Datatypes\IdTokenType;

class CustomerInformation extends Call
{
    /**
     * This class does not get 'AdditionalProperties = false' in the schema generation, so it can be extended with arbitrary JSON properties to allow adding custom data.
     */
    public ?object $customData = null;

    public ?CertificateHashDataType $customerCertificate = null;

    /**
     * Contains a case insensitive identifier to use for the authorization and the type of authorization to support multiple forms of identifiers.
     */
    public ?IdTokenType $idToken = null;

    /**
     * The Id of the request.
     */
    public int $requestId;

    /**
     * Flag indicating whether the Charging Station should return NotifyCustomerInformationRequest messages containing information about the customer referred to.
     */
    public bool $report;

    /**
     * Flag indicating whether the Charging Station should clear all information about the customer referred to.
     */
    public bool $clear;

    /**
     * A (e.g. vendor specific) identifier of the customer this request refers to. This field contains a custom identifier other than IdToken and Certificate.
     * One of the possible identifiers (customerIdentifier, customerIdToken or customerCertificate) should be in the request message.
     */
    public ?string $customerIdentifier = null;

    public function __construct(
        int $requestId,
        bool $report,
        bool $clear,
        ?object $customData = null,
        ?CertificateHashDataType $customerCertificate = null,
        ?IdTokenType $idToken = null,
        ?string $customerIdentifier = null,
        ?string $uniqueId = null,
    ) {
        parent::__construct($uniqueId);

        $this->customData = $customData;
        $this->customerCertificate = $customerCertificate;
        $this->idToken = $idToken;
        $this->requestId = $requestId;
        $this->report = $report;
        $this->clear = $clear;
        $this->customerIdentifier = $customerIdentifier;
    }
}
