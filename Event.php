<?php

declare(strict_types=1);

require_once __DIR__ . "/Lecture.php";
require_once __DIR__ . "/Participant.php";

class Event
{
	protected string $name;
	protected string $address;
	protected string $date;
	protected string $startHour;
	protected string $endHour;
	protected array $lectures = [];
	protected array $participants = [];

	public function __construct(string $name, string $address, string $date, string $startHour, string $endHour) 
	{
		$this->name = $name;
		$this->address = $address;
		$this->date = $date;
		$this->startHour = $startHour;
		$this->endHour = $endHour;
	}

	public function addLecture(Lecture $lecture): bool 
	{
		$this->lectures[] = $lecture;
		return true;
	}

	public function getLectures(): array 
	{
		return $this->lectures;
	}

	public function addParticipant(Participant $participant, int ...$lectures): self 
	{
		if (!in_array($participant, $this->participants)) {
			$this->participants[] = $participant;
		}

		foreach ($this->lectures as $key => $lecture) {
			if (!count($lectures)) {
				$lecture->addParticipant($participant);
			} else if (in_array($key, $lectures)) {
				$lecture->addParticipant($participant);
			}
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

	public function getAddress(): string 
	{
		$this->address;
	}

	public function getDate(): string 
	{
		return $this->date;
	}

	public function getStartHour(): string 
	{
		return $this->startHour;
	}

	public function getEndHour(): string 
	{
		return $this->endHour;
	}
}