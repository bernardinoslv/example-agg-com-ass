<?php

declare(strict_types=1);

require_once __DIR__ . "/Lecture.php";

class Minister
{
	protected string $name;
	protected int $lecturesDuration = 0;
	protected int $lecturesCount = 0;

	public function __construct(string $name)
	{
		$this->name = $name;
	}

	public function getName(): string 
	{
		return $this->name;
	}

	public function incrementLecture(Lecture $lecture): self
	{
		$this->lecturesDuration += $lecture->getDuration();
		$this->lecturesCount++;
		return $this;
	}
}