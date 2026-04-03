<?php

namespace App\Controller;

use App\Entity\Team;
use App\Entity\Game;
use App\Form\TeamType;
use App\Repository\GameRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/play')]
final class PlayController extends AbstractController
{
    #[Route('/join', name: 'app_play_join', methods: ['GET', 'POST'])]
    public function join(Request $request, GameRepository $gameRepository, EntityManagerInterface $entityManager): Response
    {
        $game = $gameRepository->findOneBy(['status' => ['waiting', 'playing']]);
        if (!$game) {
            return $this->redirectToRoute('app_index');
        }

        $team = new Team();
        $team->setGame($game);
        $team->setPosition(0);

        $form = $this->createForm(TeamType::class, $team);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($team);
            $entityManager->flush();

            $request->getSession()->set('team_id', $team->getId());

            return $this->redirectToRoute('app_play_wait');
        }

        return $this->render('play/join.html.twig', [
            'game' => $game,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/wait', name: 'app_play_wait', methods: ['GET'])]
    public function wait(Request $request, EntityManagerInterface $entityManager): Response
    {
        $teamId = $request->getSession()->get('team_id');
        if (!$teamId) {
            return $this->redirectToRoute('app_play_join');
        }

        $team = $entityManager->getRepository(Team::class)->find($teamId);
        if (!$team) {
            return $this->redirectToRoute('app_play_join');
        }

        if ($team->getGame()->getStatus() === 'playing') {
            return $this->redirectToRoute('app_play_enigma');
        }

        return $this->render('play/wait.html.twig', [
            'team' => $team,
            'game' => $team->getGame(),
        ]);
    }

    #[Route('/enigma', name: 'app_play_enigma', methods: ['GET', 'POST'])]
    public function enigma(Request $request, EntityManagerInterface $entityManager): Response
    {
        $teamId = $request->getSession()->get('team_id');
        if (!$teamId) return $this->redirectToRoute('app_play_join');

        $team = $entityManager->getRepository(Team::class)->find($teamId);
        if (!$team || $team->getGame()->getStatus() !== 'playing') {
            return $this->redirectToRoute('app_play_join');
        }

        // Get all enigmas for the game ordered by order_number
        $enigmas = $entityManager->getRepository(\App\Entity\Enigma::class)->findBy(
            ['game' => $team->getGame()],
            ['order_number' => 'ASC']
        );

        $currentPosition = $team->getPosition() ?? 0;

        // If team has finished all enigmas, go to end screen
        if ($currentPosition >= count($enigmas)) {
            return $this->redirectToRoute('app_play_end');
        }

        $currentEnigma = $enigmas[$currentPosition];
        $type = $currentEnigma->getType() ? strtolower($currentEnigma->getType()->getLabel()) : 'texte';

        if ($request->isMethod('POST')) {
            $answer = $request->request->get('answer');
            $content = $currentEnigma->getContent() ?? [];
            $correctAnswer = $content['correct_answer'] ?? null;

            $isCorrect = false;

            if ($type === 'qcm' || $type === 'vrai_faux') {
                $isCorrect = ($answer === $correctAnswer);
            } elseif ($type === 'ordre') {
                // expecting a JSON array of sorted IDs
                $isCorrect = ($answer === json_encode($correctAnswer));
            } else {
                // Text input
                $isCorrect = (trim(strtolower($answer)) === trim(strtolower($correctAnswer)));
            }

            if ($isCorrect) {
                // Show success screen with secret code
                $request->getSession()->set('solved_enigma_id', $currentEnigma->getId());
                return $this->redirectToRoute('app_play_success');
            } else {
                $this->addFlash('error', 'Mauvaise réponse, essayez encore !');
            }
        }

        // Map generic type label to our 4 types for template rendering
        $templateName = 'texte';
        if (str_contains($type, 'qcm')) $templateName = 'qcm';
        if (str_contains($type, 'vrai') || str_contains($type, 'faux')) $templateName = 'vrai_faux';
        if (str_contains($type, 'ordre')) $templateName = 'ordre';

        return $this->render("play/enigma/$templateName.html.twig", [
            'team' => $team,
            'enigma' => $currentEnigma,
        ]);
    }

    #[Route('/success', name: 'app_play_success', methods: ['GET', 'POST'])]
    public function success(Request $request, EntityManagerInterface $entityManager): Response
    {
        $teamId = $request->getSession()->get('team_id');
        $solvedId = $request->getSession()->get('solved_enigma_id');

        if (!$teamId || !$solvedId) return $this->redirectToRoute('app_play_join');

        $team = $entityManager->getRepository(Team::class)->find($teamId);
        $enigma = $entityManager->getRepository(\App\Entity\Enigma::class)->find($solvedId);

        if ($request->isMethod('POST')) {
            // Proceed to next enigma
            $team->setPosition(($team->getPosition() ?? 0) + 1);
            $entityManager->flush();
            $request->getSession()->remove('solved_enigma_id');
            return $this->redirectToRoute('app_play_enigma');
        }

        return $this->render('play/success.html.twig', [
            'team' => $team,
            'enigma' => $enigma,
        ]);
    }

    #[Route('/end', name: 'app_play_end', methods: ['GET', 'POST'])]
    public function end(Request $request, EntityManagerInterface $entityManager): Response
    {
        $teamId = $request->getSession()->get('team_id');
        if (!$teamId) return $this->redirectToRoute('app_play_join');

        $team = $entityManager->getRepository(Team::class)->find($teamId);
        if (!$team) return $this->redirectToRoute('app_play_join');

        // Check if team has really finished
        $enigmas = $entityManager->getRepository(\App\Entity\Enigma::class)->findBy(
            ['game' => $team->getGame()],
            ['order_number' => 'ASC']
        );

        if (count($enigmas) > 0 && ($team->getPosition() ?? 0) < count($enigmas)) {
            return $this->redirectToRoute('app_play_enigma');
        }

        // Expected full code
        $expectedCode = '';
        foreach ($enigmas as $e) {
            $expectedCode .= trim($e->getSecretCode());
        }

        if ($request->isMethod('POST')) {
            $userCode = trim($request->request->get('final_code'));

            if (strtolower($userCode) === strtolower($expectedCode)) {
                // Team officially finished!
                if (!$team->getFinishedAt()) {
                    $team->setFinishedAt(new \DateTimeImmutable());
                    $entityManager->flush();
                }
                return $this->redirectToRoute('app_play_podium');
            } else {
                $this->addFlash('error', 'Le code secret est incorrect.');
            }
        }

        return $this->render('play/end.html.twig', [
            'team' => $team,
        ]);
    }

    #[Route('/podium', name: 'app_play_podium', methods: ['GET'])]
    public function podium(Request $request, EntityManagerInterface $entityManager): Response
    {
        $teamId = $request->getSession()->get('team_id');
        if (!$teamId) return $this->redirectToRoute('app_play_join');

        $currentTeam = $entityManager->getRepository(Team::class)->find($teamId);
        if (!$currentTeam) return $this->redirectToRoute('app_play_join');

        $game = $currentTeam->getGame();

        // Get all finished teams sorted by finished_at ASC (fastest first)
        // Note: For a strictly accurate duration, we assume started_at is the same for everyone in the game
        $qb = $entityManager->getRepository(Team::class)->createQueryBuilder('t');
        $teams = $qb->where('t.game = :game')
                   ->andWhere('t.finished_at IS NOT NULL')
                   ->setParameter('game', $game)
                   ->orderBy('t.finished_at', 'ASC')
                   ->getQuery()
                   ->getResult();

        return $this->render('play/podium.html.twig', [
            'team' => $currentTeam,
            'game' => $game,
            'teams' => $teams,
        ]);
    }
}