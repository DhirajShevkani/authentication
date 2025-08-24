<?php

class ErrorHandler {
    protected array $errorBag;//A bag for errors to keep all the errors

    public function __construct() {
        $this->errorBag = array();
    }

    public function addError(string $key, string $errorMessage): void {
        $this->errorBag[$key][] = $errorMessage;//A multi dimen array that stores key as name or error at and what errors inside that name. ex.All username errors at [0]
    }

    public function hasErrors(): bool {
        return count($this->errorBag);//if errorbag has atleast 1 error returns true
    }

    public function has(string $key): bool {
        return isset($this->errorBag[$key]);//checks if the errorname exists in the error bag
    }

    public function all(string $key=null): mixed {
        return $key === null ? $this->errorBag : $this->errorBag[$key];//returns all errors 
    }

    public function first(string $key): string|false {
        return isset($this->errorBag[$key]) ? $this->errorBag[$key][0] : false;//returns the first error of a specific errorname
    }
}
?>