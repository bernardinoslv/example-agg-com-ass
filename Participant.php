<?php

declare(strict_types=1);

class Participant
{
	protected string $name;
	protected string $phone;
	protected string $email;

	public function __construct(string $name, string $phone, string $email)
	{
		$this->name = $name;
		$this->phone = $phone;
		$this->email = $email;
	}

	public function getName(): string 
	{
		return $this->name;
	}

	public function getPhone(): string 
	{
		return $this->phone;
	}

	public function getEmail(): string 
	{
		return $this->email;
	}
}