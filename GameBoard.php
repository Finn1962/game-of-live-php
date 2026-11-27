<?php
declare(strict_types=1);

require_once __DIR__ . '/Cell.php';

class GameBoard
{
    public $size;
    public $totalCells;
    public $livingCells;

    public function __construct(int $size, array $livingCells)
    {
        $this->size = $size;
        $this->totalCells = $this->size * $this->size;
        $this->livingCells = $livingCells;
    }

    public function renderGameBoard()
    {
        $cells = '';

        for ($i = 0; $i < $this->totalCells; $i++) {
            $currentX = $i % $this->size;
            $currentY = intdiv($i, $this->size);

            $isLiving = array_any(
                $this->livingCells,
                fn($cell) => $cell->x === $currentX && $cell->y === $currentY,
            );

            $stateClass = $isLiving ? 'living-cell' : 'dead-cell';
            $cells .= <<<HTML
            <button type="submit" name="cell" value="{$currentX}/{$currentY}" class='cell {$stateClass}'></button>
            HTML;
        }

        echo <<<HTML
            <form class="game-board" style="grid-template-columns: repeat($this->size, auto); grid-template-rows: repeat($this->size, auto);" method="POST">
                {$cells}
            </form>
        HTML;
    }

    public function nextCycle()
    {
        $survivingCells = $this->getSurvivingCells();
        $revivedCells = $this->getRevivedCells();

        $this->livingCells = array_values([
            ...$survivingCells,
            ...$revivedCells,
        ]);
    }

    private function getSurvivingCells(): array
    {
        return array_filter($this->livingCells, function ($cell) {
            $neighbors = $this->getNeighbors($cell);
            $livingNeighbors = $this->checkNeighbors($neighbors);
            return $livingNeighbors === 2 || $livingNeighbors === 3;
        });
    }

    private function getRevivedCells(): array
    {
        $revivedCells = [];
        foreach ($this->livingCells as $cell) {
            $neighbors = $this->getNeighbors($cell);
            foreach ($neighbors as $neighbor) {
                $isAlreadyRevived = array_any(
                    $revivedCells,
                    fn($revivedCell) => $revivedCell->x === $neighbor->x &&
                        $revivedCell->y === $neighbor->y,
                );

                $isAlreadyAlive = array_any(
                    $this->livingCells,
                    fn($livingCell) => $livingCell->x === $neighbor->x &&
                        $livingCell->y === $neighbor->y,
                );

                if ($isAlreadyRevived || $isAlreadyAlive) {
                    continue;
                }

                $neighborsNeighbors = $this->getNeighbors($neighbor);
                $livingNeighbors = $this->checkNeighbors($neighborsNeighbors);
                if ($livingNeighbors === 3) {
                    $revivedCells[] = $neighbor;
                }
            }
        }
        return $revivedCells;
    }

    private function getNeighbors(object $currentCell): array
    {
        $offsets = [
            ['x' => -1, 'y' => -1],
            ['x' => 0, 'y' => -1],
            ['x' => +1, 'y' => -1],
            ['x' => -1, 'y' => 0],
            ['x' => +1, 'y' => 0],
            ['x' => -1, 'y' => +1],
            ['x' => 0, 'y' => +1],
            ['x' => +1, 'y' => +1],
        ];

        $neighbors = [];

        foreach ($offsets as $offset) {
            $neighbor = new Cell(
                $currentCell->x + $offset['x'],
                $currentCell->y + $offset['y'],
            );

            $isWithInBorders =
                $neighbor->x >= 0 &&
                $neighbor->x < $this->size &&
                $neighbor->y >= 0 &&
                $neighbor->y < $this->size;

            if ($isWithInBorders) {
                $neighbors[] = $neighbor;
            }
        }

        return $neighbors;
    }

    private function checkNeighbors(array $neighbors): int
    {
        $livingNeighbors = 0;
        foreach ($neighbors as $neighbor) {
            if (
                array_any(
                    $this->livingCells,
                    fn($livingCell) => $livingCell->x === $neighbor->x &&
                        $livingCell->y === $neighbor->y,
                )
            ) {
                $livingNeighbors++;
            }
        }
        return $livingNeighbors;
    }
}
