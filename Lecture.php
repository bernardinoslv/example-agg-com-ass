<?php

declare(strict_types=1);

require_once __DIR__ . "/Minister.php";

class Lecture 
{
	protected string $name;
	protected string $date;
	protected string $shift;
	protected int $duration;
	protected string $topic;
	protected string $class;
	protected Minister $minister;
	protected array $participants = [];

	public function __construct(
		string $name,
		string $date,
		string $shift,
		int $duration,
		string $topic,
		string $class
	) {
		$this->name = $name;
		$this->date = $date;
		$this->shift = $shift;
		$this->duration = $duration;
		$this->topic = $topic;
		$this->class = $class;
	}

	public function setMinister(Minister $minister): self
	{
		$this->minister = $minister;
		$this->minister->incrementLecture($this);
		return $this;
	}

	public function getMinister(): Minister
	{
		return $this->minister;
	}

	public function addParticipant(Participant $participant): self
	{
		if (!in_array($participant, $this->participants)) {
			$this->participants[] = $participant;
		}
		return $this;
	}

	public function getParticipants(): array 
	{
		return array_merge($this->participants, []);
	}

	public function getName(): string 
	{
		return $this->name;
	}

	public function getDate(): string 
	{
		return $this->date;
	}

	public function getShift(): string
	{
		return $this->shift;
	}

	public function getDuration(): int 
	{
		return $this->duration;
	}

	public function getTopic(): string 
	{
		return $this->topic;
	}

	public function getClass(): string 
	{
		return $this->class;
	}
}