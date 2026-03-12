<?php

namespace App\DataFixtures;

use App\Entity\Enigma;
use App\Entity\Game;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher,
    ) {}

    public function load(ObjectManager $manager): void
    {
        $user = new User();
        $user->setEmail('prof@enigma.fr');
        $user->setRoles(['ROLE_ADMIN']);
        $user->setPassword($this->hasher->hashPassword($user, 'prof123'));
        $manager->persist($user);

        $game = new Game();
        $game->setTitle('ProjetEnigma');
        $game->setWelcomeMsg('Bienvenue dans ProjetEnigma ! Vous allez devoir résoudre une série d\'énigmes liées à l\'intelligence artificielle et à la machine Enigma d\'Alan Turing. Bonne chance !');
        $game->setFinalCode('3NiGMA');
        $manager->persist($game);

        $enigmasData = [
            [
                'title' => 'Le père de l\'informatique',
                'instruction' => 'Quel mathématicien britannique est considéré comme le père de l\'informatique et a inventé la machine Enigma pour déchiffrer les messages nazis ?',
                'answer' => 'Turing',
                'hint' => 'Son prénom est Alan.',
                'order' => 1,
            ],
            [
                'title' => 'Le test de l\'intelligence',
                'instruction' => 'Quel test, inventé en 1950, permet de déterminer si une machine peut exhiber une intelligence indiscernable de celle d\'un être humain ?',
                'answer' => 'Test de Turing',
                'hint' => 'Ce test porte le nom de son inventeur.',
                'order' => 2,
            ],
            [
                'title' => 'Le langage des machines',
                'instruction' => 'Quel terme désigne la capacité d\'un ordinateur à apprendre à partir de données sans être explicitement programmé ?',
                'answer' => 'Machine learning',
                'hint' => 'En français, on dit "apprentissage automatique".',
                'order' => 3,
            ],
            [
                'title' => 'Les réseaux de neurones',
                'instruction' => 'Comment appelle-t-on un réseau de neurones artificiels qui s\'inspire du fonctionnement du cerveau humain et qui permet notamment la reconnaissance d\'images ?',
                'answer' => 'Deep learning',
                'hint' => 'En français, "apprentissage profond".',
                'order' => 4,
            ],
            [
                'title' => 'L\'assistant vocal',
                'instruction' => 'Quel est le nom de l\'assistant vocal développé par OpenAI, utilisable via une interface de conversation, lancé en novembre 2022 ?',
                'answer' => 'ChatGPT',
                'hint' => 'GPT signifie Generative Pre-trained Transformer.',
                'order' => 5,
            ],
        ];

        foreach ($enigmasData as $data) {
            $enigma = new Enigma();
            $enigma->setGame($game);
            $enigma->setTitle($data['title']);
            $enigma->setInstruction($data['instruction']);
            $enigma->setAnswer($data['answer']);
            $enigma->setHint($data['hint']);
            $enigma->setOrderNum($data['order']);
            $enigma->setIsActive(true);
            $manager->persist($enigma);
        }

        $manager->flush();
    }
}
