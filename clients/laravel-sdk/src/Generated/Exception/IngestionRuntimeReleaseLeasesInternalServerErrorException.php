<?php

namespace Logres\Generated\Exception;

class IngestionRuntimeReleaseLeasesInternalServerErrorException extends InternalServerErrorException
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
        parent::__construct('Internal Server Error');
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