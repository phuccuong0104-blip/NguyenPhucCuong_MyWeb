<?php

class User
{
    public ?int $id = null;
    public string $fullname;
    public string $username;
    public string $email;
    public string $passwordHash;
    public ?string $phone = null;
    public ?string $address = null;
    public ?string $avatar = null;
    public string $role = 'customer';
    public int $status = 1;
    public ?string $createdAt = null;
    public ?string $updatedAt = null;

    public function __construct(
        string $fullname = '',
        string $username = '',
        string $email = '',
        string $passwordHash = ''
    ) {
        $this->fullname = $fullname;
        $this->username = $username;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
    }
}