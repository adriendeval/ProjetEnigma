<?php

namespace App\Controller;

use App\Entity\Enigma;
use App\Entity\Game;
use App\Entity\Team;
use App\Repository\GameRepository;
use App\Repository\EnigmaRepository;
use App\Repository\TeamRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    public function __construct(
        private GameRepository $gameRepository,
        private EnigmaRepository $enigmaRepository,
        private TeamRepository $teamRepository,
        private EntityManagerInterface $em,
    ) {}

    #[Route('', name: 'admin_dashboard')]
    public function dashboard(): Response
    {
        $game = $this->gameRepository->findOneBy([], ['id' => 'DESC']);

        if (!$game) {
            return $this->render('admin/no_game.html.twig');
        }

        $teams = $game->getTeams()->toArray();
        usort($teams, fn($a, $b) => $a->getCreatedAt() <=> $b->getCreatedAt());

        $finishedTeams = array_filter($teams, fn($t) => $t->hasFinished());
        usort($finishedTeams, fn($a, $b) => $a->getPosition() - $b->getPosition());

        return $this->render('admin/dashboard.html.twig', [
            'game' => $game,
            'teams' => $teams,
            'finishedTeams' => $finishedTeams,
            'activeEnigmaCount' => $game->getActiveEnigmas()->count(),
        ]);
    }

    #[Route('/start', name: 'admin_start_game', methods: ['POST'])]
    public function startGame(): Response
    {
        $game = $this->gameRepository->findOneBy([], ['id' => 'DESC']);

        if ($game && !$game->isStarted()) {
            $game->setIsStarted(true);
            $game->setStartedAt(new \DateTimeImmutable());
            $this->em->flush();
            $this->addFlash('success', 'La partie a démarré !');
        }

        return $this->redirectToRoute('admin_dashboard');
    }

    #[Route('/stop', name: 'admin_stop_game', methods: ['POST'])]
    public function stopGame(): Response
    {
        $game = $this->gameRepository->findOneBy([], ['id' => 'DESC']);

        if ($game && $game->isStarted()) {
            $game->setIsStarted(false);
            $this->em->flush();
            $this->addFlash('success', 'La partie a été arrêtée.');
        }

        return $this->redirectToRoute('admin_dashboard');
    }

    #[Route('/reset', name: 'admin_reset_game', methods: ['POST'])]
    public function resetGame(): Response
    {
        $game = $this->gameRepository->findOneBy([], ['id' => 'DESC']);

        if ($game) {
            foreach ($game->getTeams() as $team) {
                $this->em->remove($team);
            }
            $game->setIsStarted(false);
            $game->setStartedAt(null);
            $this->em->flush();
            $this->addFlash('success', 'La session a été réinitialisée.');
        }

        return $this->redirectToRoute('admin_dashboard');
    }

    #[Route('/teams-status', name: 'admin_teams_status')]
    public function teamsStatus(): JsonResponse
    {
        $game = $this->gameRepository->findOneBy([], ['id' => 'DESC']);

        if (!$game) {
            return new JsonResponse(['teams' => [], 'started' => false]);
        }

        $teams = $game->getTeams()->map(fn($team) => [
            'id' => $team->getId(),
            'name' => $team->getName(),
            'avatar' => $team->getAvatar(),
            'currentEnigma' => $team->getCurrentEnigma(),
            'finished' => $team->hasFinished(),
            'position' => $team->getPosition(),
        ])->toArray();

        return new JsonResponse([
            'teams' => array_values($teams),
            'started' => $game->isStarted(),
            'activeEnigmaCount' => $game->getActiveEnigmas()->count(),
        ]);
    }

    #[Route('/settings', name: 'admin_settings')]
    public function settings(): Response
    {
        $game = $this->gameRepository->findOneBy([], ['id' => 'DESC']);

        return $this->render('admin/settings.html.twig', [
            'game' => $game,
        ]);
    }

    #[Route('/settings/save', name: 'admin_settings_save', methods: ['POST'])]
    public function saveSettings(Request $request): Response
    {
        $game = $this->gameRepository->findOneBy([], ['id' => 'DESC']);

        if (!$game) {
            $game = new Game();
            $this->em->persist($game);
        }

        $title = trim($request->request->get('title', ''));
        $welcomeMsg = trim($request->request->get('welcomeMsg', ''));
        $finalCode = trim($request->request->get('finalCode', ''));

        if (empty($title) || empty($welcomeMsg) || empty($finalCode)) {
            $this->addFlash('error', 'Tous les champs sont requis.');
            return $this->redirectToRoute('admin_settings');
        }

        $game->setTitle($title);
        $game->setWelcomeMsg($welcomeMsg);
        $game->setFinalCode($finalCode);
        $this->em->flush();

        $this->addFlash('success', 'Paramètres sauvegardés.');
        return $this->redirectToRoute('admin_dashboard');
    }

    #[Route('/enigmas', name: 'admin_enigmas')]
    public function enigmas(): Response
    {
        $game = $this->gameRepository->findOneBy([], ['id' => 'DESC']);

        if (!$game) {
            return $this->redirectToRoute('admin_settings');
        }

        return $this->render('admin/enigmas/index.html.twig', [
            'game' => $game,
            'enigmas' => $game->getEnigmas(),
        ]);
    }

    #[Route('/enigmas/new', name: 'admin_enigma_new')]
    public function newEnigma(Request $request): Response
    {
        $game = $this->gameRepository->findOneBy([], ['id' => 'DESC']);

        if (!$game) {
            return $this->redirectToRoute('admin_settings');
        }

        $error = null;

        if ($request->isMethod('POST')) {
            $title = trim($request->request->get('title', ''));
            $instruction = trim($request->request->get('instruction', ''));
            $answer = trim($request->request->get('answer', ''));
            $hint = trim($request->request->get('hint', ''));
            $orderNum = (int) $request->request->get('orderNum', 1);

            if (empty($title) || empty($instruction) || empty($answer)) {
                $error = 'Le titre, la consigne et la réponse sont obligatoires.';
            } else {
                $enigma = new Enigma();
                $enigma->setGame($game);
                $enigma->setTitle($title);
                $enigma->setInstruction($instruction);
                $enigma->setAnswer($answer);
                $enigma->setHint($hint ?: null);
                $enigma->setOrderNum($orderNum);
                $enigma->setIsActive(true);

                $this->em->persist($enigma);
                $this->em->flush();

                $this->addFlash('success', 'Énigme créée avec succès.');
                return $this->redirectToRoute('admin_enigmas');
            }
        }

        $maxOrder = $game->getEnigmas()->count() + 1;

        return $this->render('admin/enigmas/form.html.twig', [
            'game' => $game,
            'enigma' => null,
            'maxOrder' => $maxOrder,
            'error' => $error,
        ]);
    }

    #[Route('/enigmas/{id}/edit', name: 'admin_enigma_edit')]
    public function editEnigma(Enigma $enigma, Request $request): Response
    {
        $error = null;

        if ($request->isMethod('POST')) {
            $title = trim($request->request->get('title', ''));
            $instruction = trim($request->request->get('instruction', ''));
            $answer = trim($request->request->get('answer', ''));
            $hint = trim($request->request->get('hint', ''));
            $orderNum = (int) $request->request->get('orderNum', 1);

            if (empty($title) || empty($instruction) || empty($answer)) {
                $error = 'Le titre, la consigne et la réponse sont obligatoires.';
            } else {
                $enigma->setTitle($title);
                $enigma->setInstruction($instruction);
                $enigma->setAnswer($answer);
                $enigma->setHint($hint ?: null);
                $enigma->setOrderNum($orderNum);

                $this->em->flush();

                $this->addFlash('success', 'Énigme mise à jour.');
                return $this->redirectToRoute('admin_enigmas');
            }
        }

        return $this->render('admin/enigmas/form.html.twig', [
            'game' => $enigma->getGame(),
            'enigma' => $enigma,
            'maxOrder' => $enigma->getGame()->getEnigmas()->count(),
            'error' => $error,
        ]);
    }

    #[Route('/enigmas/{id}/toggle', name: 'admin_enigma_toggle', methods: ['POST'])]
    public function toggleEnigma(Enigma $enigma): Response
    {
        $enigma->setIsActive(!$enigma->isActive());
        $this->em->flush();

        $status = $enigma->isActive() ? 'activée' : 'désactivée';
        $this->addFlash('success', "L'énigme a été {$status}.");

        return $this->redirectToRoute('admin_enigmas');
    }

    #[Route('/enigmas/{id}/delete', name: 'admin_enigma_delete', methods: ['POST'])]
    public function deleteEnigma(Enigma $enigma): Response
    {
        $this->em->remove($enigma);
        $this->em->flush();

        $this->addFlash('success', 'Énigme supprimée.');
        return $this->redirectToRoute('admin_enigmas');
    }
}
