<?php
$file = 'src/Controller/PlayController.php';
$content = file_get_contents($file);

$new_methods = <<<EOT
    #[Route('/end', name: 'app_play_end', methods: ['GET', 'POST'])]
    public function end(Request \$request, EntityManagerInterface \$entityManager): Response
    {
        \$teamId = \$request->getSession()->get('team_id');
        if (!\$teamId) return \$this->redirectToRoute('app_play_join');

        \$team = \$entityManager->getRepository(Team::class)->find(\$teamId);
        if (!\$team) return \$this->redirectToRoute('app_play_join');

        // Check if team has really finished
        \$enigmas = \$entityManager->getRepository(\App\Entity\Enigma::class)->findBy(
            ['game' => \$team->getGame()],
            ['order_number' => 'ASC']
        );

        if (count(\$enigmas) > 0 && (\$team->getPosition() ?? 0) < count(\$enigmas)) {
            return \$this->redirectToRoute('app_play_enigma');
        }

        // Expected full code
        \$expectedCode = '';
        foreach (\$enigmas as \$e) {
            \$expectedCode .= trim(\$e->getSecretCode());
        }

        if (\$request->isMethod('POST')) {
            \$userCode = trim(\$request->request->get('final_code'));

            if (strtolower(\$userCode) === strtolower(\$expectedCode)) {
                // Team officially finished!
                if (!\$team->getFinishedAt()) {
                    \$team->setFinishedAt(new \DateTimeImmutable());
                    \$entityManager->flush();
                }
                return \$this->redirectToRoute('app_play_podium');
            } else {
                \$this->addFlash('error', 'Le code secret est incorrect.');
            }
        }

        return \$this->render('play/end.html.twig', [
            'team' => \$team,
        ]);
    }

    #[Route('/podium', name: 'app_play_podium', methods: ['GET'])]
    public function podium(Request \$request, EntityManagerInterface \$entityManager): Response
    {
        \$teamId = \$request->getSession()->get('team_id');
        if (!\$teamId) return \$this->redirectToRoute('app_play_join');

        \$currentTeam = \$entityManager->getRepository(Team::class)->find(\$teamId);
        if (!\$currentTeam) return \$this->redirectToRoute('app_play_join');

        \$game = \$currentTeam->getGame();

        // Get all finished teams sorted by finished_at ASC (fastest first)
        // Note: For a strictly accurate duration, we assume started_at is the same for everyone in the game
        \$qb = \$entityManager->getRepository(Team::class)->createQueryBuilder('t');
        \$teams = \$qb->where('t.game = :game')
                   ->andWhere('t.finished_at IS NOT NULL')
                   ->setParameter('game', \$game)
                   ->orderBy('t.finished_at', 'ASC')
                   ->getQuery()
                   ->getResult();

        return \$this->render('play/podium.html.twig', [
            'team' => \$currentTeam,
            'game' => \$game,
            'teams' => \$teams,
        ]);
    }
}
EOT;

$content = preg_replace('/}\s*$/', "\n$new_methods", $content);
file_put_contents($file, $content);
