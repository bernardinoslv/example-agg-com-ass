<?php

declare(strict_types=1);

require_once __DIR__ . "/Event.php";
require_once __DIR__ . "/Lecture.php";
require_once __DIR__ . "/Minister.php";
require_once __DIR__ . "/Participant.php";

$event = new Event(
	"Programação web 2026",
	"Rua da tecnologia",
	"2026-01-01",
	"18:00",
	"22:00"
);

$participants = [];

for ($i = 0; $i < 20; $i++) {
	$participants[] = new Participant("Pessoa {$i}", str_pad("", 9, strval($i)), "pessoa{$i}@gmail.com");
}

$minister1 = new Minister("Bernardino Silva");

$event->addLecture(
	new Lecture(
		"Introdução", 
		$event->getDate(), 
		"Noite", 
		60, 
		"Overview sobre web", 
		"Sala com projetor"
	)->setMinister($minister1)
);
$event->addLecture(
	new Lecture(
		"A coisa mais importante",
		$event->getDate(),
		"Noite",
		50,
		"O único caminho para crescer",
		"Sala com palco"
	)->setMinister($minister1)
);

$event->addLecture(
	new Lecture(
		"Como ganhar dinheiro?",
		$event->getDate(),
		"Noite",
		50,
		"5 maneiras de vender tecnologia.",
		"Sala com projetor"
	)->setMinister($minister1)
);

$event->addParticipant($participants[0]);
$event->addParticipant($participants[1]);
$event->addParticipant($participants[2]);
$event->addParticipant($participants[3]);

// apenas na primeira palestra
$event->addParticipant($participants[4], 0);
$event->addParticipant($participants[5], 0);


// apenas na última palestra :)
foreach (array_slice($participants, 9) as $participant) {
	$event->addParticipant($participant, 2);
}

echo "<pre>";
print_r($event);