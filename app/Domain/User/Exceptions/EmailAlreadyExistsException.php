<?php
namespace App\Domain\User\Exceptions;

class EmailAlreadyExistsException extends \DomainException
{
    public function __construct(string $message = 'Email already exists')
    {
        parent::__construct($message);
    }
}