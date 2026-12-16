<?php

namespace Logres\Generated\Exception;

class IngestionRuntimeReleaseLeasesUnprocessableEntityException extends UnprocessableEntityException
{
    /**
     * @var \Logres\Generated\Model\ErrorModel
     */
    private $errorModel;
    /**
     * @var \Psr\Http\Message\ResponseInterface
     */
    private $response;
    public function __construct(\Logres\Generated\Model\ErrorModel $errorModel, \Psr\Http\Message\ResponseInterface $response)
    {
        parent::__construct('Unprocessable Entity');
        $this->errorModel = $errorModel;
        $this->response = $response;
    }
    public function getErrorModel(): \Logres\Generated\Model\ErrorModel
    {
        return $this->errorModel;
    }
    public function getResponse(): \Psr\Http\Message\ResponseInterface
    {
        return $this->response;
    }
}