<?php

namespace App\Controller;

use App\Entity\Team;
use App\Repository\GameRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    public function __construct(
        private GameRepository $gameRepository,
        private EntityManagerInterface $em,
    ) {}

    #[Route('/', name: 'app_home')]
    public function index(Request $request, SessionInterface $session): Response
    {
        $game = $this->gameRepository->findOneBy([], ['id' => 'DESC']);

        if (!$game) {
            return $this->render('home/no_game.html.twig');
        }

        if ($session->has('team_id')) {
            $team = $this->em->find(Team::class, $session->get('team_id'));
            if ($team && $team->getGame() === $game) {
                return $this->redirectToRoute($game->isStarted() ? 'app_play' : 'app_waiting');
            }
            $session->remove('team_id');
        }

        $error = null;

        if ($request->isMethod('POST')) {
            $name = trim($request->request->get('name', ''));
            $avatar = $request->request->get('avatar', '🤖');

            if (strlen($name) < 2 || strlen($name) > 50) {
                $error = 'Le nom de l\'équipe doit contenir entre 2 et 50 caractères.';
            } elseif (!array_key_exists($avatar, Team::AVATARS)) {
                $error = 'Veuillez choisir un avatar.';
            } else {
                $team = new Team();
                $team->setGame($game);
                $team->setName($name);
                $team->setAvatar($avatar);

                $this->em->persist($team);
                $this->em->flush();

                $session->set('team_id', $team->getId());

                return $this->redirectToRoute('app_waiting');
            }
        }

        return $this->render('home/index.html.twig', [
            'game' => $game,
            'avatars' => Team::AVATARS,
            'error' => $error,
        ]);
    }

    #[Route('/waiting', name: 'app_waiting')]
    public function waiting(SessionInterface $session): Response
    {
        $team = $this->getTeamFromSession($session);

        if (!$team) {
            return $this->redirectToRoute('app_home');
        }

        if ($team->getGame()->isStarted()) {
            return $this->redirectToRoute('app_play');
        }

        return $this->render('home/waiting.html.twig', [
            'team' => $team,
            'game' => $team->getGame(),
        ]);
    }

    #[Route('/check-started', name: 'app_check_started')]
    public function checkStarted(SessionInterface $session): JsonResponse
    {
        $team = $this->getTeamFromSession($session);

        if (!$team) {
            return new JsonResponse(['started' => false]);
        }

        return new JsonResponse(['started' => $team->getGame()->isStarted()]);
    }

    #[Route('/play', name: 'app_play')]
    public function play(SessionInterface $session): Response
    {
        $team = $this->getTeamFromSession($session);

        if (!$team) {
            return $this->redirectToRoute('app_home');
        }

        $game = $team->getGame();

        if (!$game->isStarted()) {
            return $this->redirectToRoute('app_waiting');
        }

        if ($team->hasFinished()) {
            return $this->redirectToRoute('app_congratulations');
        }

        $activeEnigmas = $game->getActiveEnigmas()->getValues();
        $totalEnigmas = count($activeEnigmas);

        if ($totalEnigmas === 0) {
            return $this->render('play/no_enigmas.html.twig');
        }

        $currentIndex = $team->getCurrentEnigma() - 1;

        if ($currentIndex >= $totalEnigmas) {
            return $this->redirectToRoute('app_finish');
        }

        $enigma = $activeEnigmas[$currentIndex];

        return $this->render('play/enigma.html.twig', [
            'team' => $team,
            'game' => $game,
            'enigma' => $enigma,
            'enigmaNumber' => $team->getCurrentEnigma(),
            'totalEnigmas' => $totalEnigmas,
            'answerError' => null,
        ]);
    }

    #[Route('/play/validate', name: 'app_validate_enigma', methods: ['POST'])]
    public function validateEnigma(Request $request, SessionInterface $session): Response
    {
        $team = $this->getTeamFromSession($session);

        if (!$team || !$team->getGame()->isStarted() || $team->hasFinished()) {
            return $this->redirectToRoute('app_home');
        }

        $game = $team->getGame();
        $activeEnigmas = $game->getActiveEnigmas()->getValues();
        $totalEnigmas = count($activeEnigmas);
        $currentIndex = $team->getCurrentEnigma() - 1;

        if ($currentIndex >= $totalEnigmas) {
            return $this->redirectToRoute('app_finish');
        }

        $enigma = $activeEnigmas[$currentIndex];
        $answer = trim($request->request->get('answer', ''));

        if (strtolower($answer) === strtolower($enigma->getAnswer())) {
            $team->setCurrentEnigma($team->getCurrentEnigma() + 1);
            $this->em->flush();

            if ($team->getCurrentEnigma() > $totalEnigmas) {
                return $this->redirectToRoute('app_finish');
            }

            return $this->redirectToRoute('app_play');
        }

        return $this->render('play/enigma.html.twig', [
            'team' => $team,
            'game' => $game,
            'enigma' => $enigma,
            'enigmaNumber' => $team->getCurrentEnigma(),
            'totalEnigmas' => $totalEnigmas,
            'answerError' => 'Mauvaise réponse, réessaie !',
        ]);
    }

    #[Route('/finish', name: 'app_finish')]
    public function finish(SessionInterface $session): Response
    {
        $team = $this->getTeamFromSession($session);

        if (!$team || !$team->getGame()->isStarted()) {
            return $this->redirectToRoute('app_home');
        }

        if ($team->hasFinished()) {
            return $this->redirectToRoute('app_congratulations');
        }

        $game = $team->getGame();
        $activeEnigmas = $game->getActiveEnigmas()->getValues();

        if ($team->getCurrentEnigma() <= count($activeEnigmas)) {
            return $this->redirectToRoute('app_play');
        }

        return $this->render('play/finish.html.twig', [
            'team' => $team,
            'game' => $game,
            'codeError' => null,
        ]);
    }

    #[Route('/finish/validate', name: 'app_validate_final_code', methods: ['POST'])]
    public function validateFinalCode(Request $request, SessionInterface $session): Response
    {
        $team = $this->getTeamFromSession($session);

        if (!$team || !$team->getGame()->isStarted() || $team->hasFinished()) {
            return $this->redirectToRoute('app_home');
        }

        $game = $team->getGame();
        $code = trim($request->request->get('code', ''));

        if (strtolower($code) === strtolower($game->getFinalCode())) {
            $finishedTeams = $game->getTeams()->filter(fn($t) => $t->hasFinished())->count();
            $team->setPosition($finishedTeams + 1);
            $team->setFinishedAt(new \DateTimeImmutable());
            $this->em->flush();

            return $this->redirectToRoute('app_congratulations');
        }

        return $this->render('play/finish.html.twig', [
            'team' => $team,
            'game' => $game,
            'codeError' => 'Code incorrect ! Vérifiez votre réponse.',
        ]);
    }

    #[Route('/congratulations', name: 'app_congratulations')]
    public function congratulations(SessionInterface $session): Response
    {
        $team = $this->getTeamFromSession($session);

        if (!$team || !$team->hasFinished()) {
            return $this->redirectToRoute('app_home');
        }

        $finishedTeams = $team->getGame()->getTeams()
            ->filter(fn($t) => $t->hasFinished())
            ->toArray();
        usort($finishedTeams, fn($a, $b) => $a->getPosition() - $b->getPosition());

        return $this->render('play/congratulations.html.twig', [
            'team' => $team,
            'game' => $team->getGame(),
            'finishedTeams' => $finishedTeams,
        ]);
    }

    private function getTeamFromSession(SessionInterface $session): ?Team
    {
        if (!$session->has('team_id')) {
            return null;
        }

        return $this->em->find(Team::class, $session->get('team_id'));
    }
}
