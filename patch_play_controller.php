<?php
$file = 'src/Controller/PlayController.php';
$content = file_get_contents($file);

$new_methods = <<<EOT
    #[Route('/enigma', name: 'app_play_enigma', methods: ['GET', 'POST'])]
    public function enigma(Request \$request, EntityManagerInterface \$entityManager): Response
    {
        \$teamId = \$request->getSession()->get('team_id');
        if (!\$teamId) return \$this->redirectToRoute('app_play_join');

        \$team = \$entityManager->getRepository(Team::class)->find(\$teamId);
        if (!\$team || \$team->getGame()->getStatus() !== 'playing') {
            return \$this->redirectToRoute('app_play_join');
        }

        // Get all enigmas for the game ordered by order_number
        \$enigmas = \$entityManager->getRepository(\App\Entity\Enigma::class)->findBy(
            ['game' => \$team->getGame()],
            ['order_number' => 'ASC']
        );

        \$currentPosition = \$team->getPosition() ?? 0;

        // If team has finished all enigmas, go to end screen
        if (\$currentPosition >= count(\$enigmas)) {
            return \$this->redirectToRoute('app_play_end');
        }

        \$currentEnigma = \$enigmas[\$currentPosition];
        \$type = \$currentEnigma->getType() ? strtolower(\$currentEnigma->getType()->getLabel()) : 'texte';

        if (\$request->isMethod('POST')) {
            \$answer = \$request->request->get('answer');
            \$content = \$currentEnigma->getContent() ?? [];
            \$correctAnswer = \$content['correct_answer'] ?? null;

            \$isCorrect = false;

            if (\$type === 'qcm' || \$type === 'vrai_faux') {
                \$isCorrect = (\$answer === \$correctAnswer);
            } elseif (\$type === 'ordre') {
                // expecting a JSON array of sorted IDs
                \$isCorrect = (\$answer === json_encode(\$correctAnswer));
            } else {
                // Text input
                \$isCorrect = (trim(strtolower(\$answer)) === trim(strtolower(\$correctAnswer)));
            }

            if (\$isCorrect) {
                // Show success screen with secret code
                \$request->getSession()->set('solved_enigma_id', \$currentEnigma->getId());
                return \$this->redirectToRoute('app_play_success');
            } else {
                \$this->addFlash('error', 'Mauvaise réponse, essayez encore !');
            }
        }

        // Map generic type label to our 4 types for template rendering
        \$templateName = 'texte';
        if (str_contains(\$type, 'qcm')) \$templateName = 'qcm';
        if (str_contains(\$type, 'vrai') || str_contains(\$type, 'faux')) \$templateName = 'vrai_faux';
        if (str_contains(\$type, 'ordre')) \$templateName = 'ordre';

        return \$this->render("play/enigma/\$templateName.html.twig", [
            'team' => \$team,
            'enigma' => \$currentEnigma,
        ]);
    }

    #[Route('/success', name: 'app_play_success', methods: ['GET', 'POST'])]
    public function success(Request \$request, EntityManagerInterface \$entityManager): Response
    {
        \$teamId = \$request->getSession()->get('team_id');
        \$solvedId = \$request->getSession()->get('solved_enigma_id');

        if (!\$teamId || !\$solvedId) return \$this->redirectToRoute('app_play_join');

        \$team = \$entityManager->getRepository(Team::class)->find(\$teamId);
        \$enigma = \$entityManager->getRepository(\App\Entity\Enigma::class)->find(\$solvedId);

        if (\$request->isMethod('POST')) {
            // Proceed to next enigma
            \$team->setPosition((\$team->getPosition() ?? 0) + 1);
            \$entityManager->flush();
            \$request->getSession()->remove('solved_enigma_id');
            return \$this->redirectToRoute('app_play_enigma');
        }

        return \$this->render('play/success.html.twig', [
            'team' => \$team,
            'enigma' => \$enigma,
        ]);
    }
}
EOT;

$content = preg_replace('/}\s*$/', "\n$new_methods", $content);
file_put_contents($file, $content);
