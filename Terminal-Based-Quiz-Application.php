<?php


 //  Project 2: Terminal-Based Quiz Application

$questions = [
    ["question" => "what is 2+2", "correct" => "4"],
    ["question" => "what is the capital of bd", "correct" => "dhaka"],
    ["question" => "what is the native language of bd", "correct" => "bangla"]
];

$answers = [];


function evaluateQuiz(array $questions, array $answers): int
{
    $score = 0;
    foreach ($questions as $index => $question) {        
        if (isset($answers[$index]) && strtolower($answers[$index]) === strtolower($question["correct"])) {
            $score++;
        }
    }
       return $score;
}


echo "Welcome to the Quiz!\n\n";

foreach ($questions as $index => $question) {
    echo ($index + 1) . ". " . $question["question"] . "\n";
    $answers[] = trim(readline("Your Answer : "));
}

$score = evaluateQuiz($questions, $answers);
$totalQuestions = count($questions);

echo "\n- - - - - - - - - - - - - -\n";
echo "You Scored $score out of $totalQuestions.\n";
echo "- - - - - - - - - - - - - -\n";


if ($score === $totalQuestions) {
    echo "Excellent Job !\n";
} elseif ($score > 0) { 
    echo "Good Effort !\n";
} else {
    echo "Better Luck Next time !\n";
}

?>