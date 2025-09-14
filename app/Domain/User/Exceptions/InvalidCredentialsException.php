<?php
namespace App\Domain\User\Exceptions;

class InvalidCredentialsException extends \DomainException
{
    public function __construct(string $message = 'Invalid credentials provided')
    {
        parent::__construct($message);
    }
}