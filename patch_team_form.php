<?php
$file = 'src/Form/TeamType.php';
$content = file_get_contents($file);

$content = str_replace("->add('game', EntityType::class, [", "// ->add('game', EntityType::class, [", $content);
$content = str_replace("'class' => Game::class,", "// 'class' => Game::class,", $content);
$content = str_replace("'choice_label' => 'title',", "// 'choice_label' => 'title',", $content);
$content = str_replace("'label' => 'Thème',", "// 'label' => 'Thème',", $content);
$content = str_replace("'help' => 'Sélectionnez le thème que vous souhaitez',", "// 'help' => 'Sélectionnez le thème que vous souhaitez',", $content);
$content = preg_replace("/\]\)\s*;/s", "]);", $content); // Try to fix trailing bracket

file_put_contents($file, $content);
