<?php
declare(strict_types=1);

require_once __DIR__ . '/GameBoard.php';
require_once __DIR__ . '/Cell.php';

session_start();

if (!isset($_SESSION['gameBoard'])) {
    $gameBoard = new GameBoard(20, []);
} else {
    $gameBoard = $_SESSION['gameBoard'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch (true) {
        case isset($_POST['next']):
            $gameBoard->nextCycle();
            $_SESSION['gameBoard'] = $gameBoard;
            header("Location: {$_SERVER['REQUEST_URI']}", true, 302);
            exit();

        case isset($_POST['auto-play']):
            if (
                !isset($_SESSION['auto-play']) ||
                $_SESSION['auto-play'] === false
            ) {
                $_SESSION['auto-play'] = true;
                $gameBoard->nextCycle();
                $_SESSION['gameBoard'] = $gameBoard;
            } else {
                $_SESSION['auto-play'] = false;
            }

            header("Location: {$_SERVER['REQUEST_URI']}", true, 302);
            exit();

        case isset($_POST['clear']):
            $_SESSION = [];
            header("Location: {$_SERVER['REQUEST_URI']}", true, 302);
            exit();

        case isset($_POST['cell']):
            $cell = $_POST['cell'];
            [$currentX, $currentY] = sscanf($cell, '%d/%d');

            $cellIndex = array_find_key(
                $gameBoard->livingCells,
                fn($cell) => $cell->x === $currentX && $cell->y === $currentY,
            );

            if (is_null($cellIndex)) {
                $gameBoard->livingCells[] = new Cell($currentX, $currentY);
            } else {
                array_splice($gameBoard->livingCells, $cellIndex, 1);
            }

            $_SESSION['gameBoard'] = $gameBoard;
            header("Location: {$_SERVER['REQUEST_URI']}", true, 302);
            exit();
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="./reset.css" />
    <link rel="stylesheet" href="./styles.css" />
  </head>
  <body>
    <div class="page-wrapper">
      <?php $gameBoard->renderGameBoard(); ?>
      <form method="POST">
        <button type="submit" name="next">NEXT</button>
        <button type="submit" name="auto-play">AUTO PLAY</button>
        <button type="submit" name="clear">CLEAR</button>
      </form>
    </div>

    <script src="/index.js" data-auto-play="
    <?php echo json_encode(
        isset($_SESSION['auto-play']) && $_SESSION['auto-play'] === true,
    ); ?>
    "></script>
  </body>
</html>
