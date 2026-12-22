<?php

namespace Logres\Generated\Exception;

class IngestionRuntimeReleaseLeasesConflictException extends ConflictException
{
    public function __construct(
        /**
         * @var \Logres\Generated\Model\ErrorModel
         */
        private readonly \Logres\Generated\Model\ErrorModel $errorModel,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Conflict');
    }
    public function getErrorModel(): \Logres\Generated\Model\ErrorModel
    {
        return $this->errorModel;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}