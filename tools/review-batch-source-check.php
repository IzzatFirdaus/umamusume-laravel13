<?php

declare(strict_types=1);

// N2.8 isolated action controls. Array query doubles only. No autoloader or database.

namespace Illuminate\Validation {
    class ValidationException extends \RuntimeException
    {
        public static function withMessages(array $messages): self
        {
            return new self(reset($messages));
        }
    }
}

namespace App\Models {
    final class MatchCandidate
    {
        public static array $rows = [];

        public static bool $interrupt = false;

        private array $ids = [];

        private ?string $expected = null;

        public static function query(): self
        {
            return new self;
        }

        public function whereIn(string $key, array $ids): self
        {
            if ($key !== 'id') {
                throw new \LogicException($key);
            }
            $this->ids = $ids;

            return $this;
        }

        public function where(string $key, string $value): self
        {
            if ($key !== 'status') {
                throw new \LogicException($key);
            }
            $this->expected = $value;

            return $this;
        }

        public function update(array $values): int
        {
            $count = 0;
            foreach (self::$rows as $id => $status) {
                if (in_array($id, $this->ids) && ($this->expected === null || $this->expected === $status)) {
                    if (self::$interrupt && $count === 1) {
                        throw new \OverflowException;
                    }
                    self::$rows[$id] = $values['status'];
                    $count++;
                }
            }

            return $count;
        }
    }
}

namespace Illuminate\Support\Facades {
    use App\Models\MatchCandidate;

    final class DB
    {
        public static function transaction(callable $work): mixed
        {
            $before = MatchCandidate::$rows;
            try {
                return $work();
            } catch (\Throwable $failure) {
                MatchCandidate::$rows = $before;
                throw $failure;
            }
        }
    }
}

namespace App\Actions {
    use App\Models\MatchCandidate;
    use Illuminate\Validation\ValidationException;

    final class PromoteMatchedRecord {}

    require __DIR__.'/../app/Enums/CandidateStatus.php';
    require __DIR__.'/../app/Actions/ResolveMatchCandidate.php';

    $action = new ResolveMatchCandidate(new PromoteMatchedRecord);
    $checks = 0;
    $check = static function (array $rows, array $ids, ?int $expected, bool $interrupt = false) use ($action, &$checks): void {
        MatchCandidate::$rows = $rows;
        MatchCandidate::$interrupt = $interrupt;
        try {
            $actual = $action->rejectBatch($ids);
        } catch (ValidationException|\OverflowException $e) {
            if (($e instanceof \OverflowException) !== $interrupt) {
                throw $e;
            }
            $actual = null;
        }
        if ($expected !== null) {
            foreach ($ids as $id) {
                $rows[$id] = 'Rejected';
            }
        }
        if ($actual !== $expected || MatchCandidate::$rows !== $rows) {
            throw new \LogicException('Unexpected result or state on case '.($checks + 1));
        }
        $checks++;
    };
    $rows = [7 => 'Pending', 8 => 'Pending', 9 => 'Pending'];
    $check($rows, [7], 1);
    $check($rows, [8, 7], 2);
    foreach ([[], [7, 7], [7, '7'], [7, 10]] as $ids) {
        $check($rows, $ids, null);
    }
    foreach (['Confirmed', 'Aliased', 'Rejected'] as $status) {
        $check([8 => $status] + $rows, [7, 8], null);
    }
    $check($rows, [7, 8], null, true);
    $check(array_fill(1, 501, 'Pending'), range(1, 500), 500);
    $check(array_fill(1, 501, 'Pending'), range(1, 501), null);
    echo $checks." array-only action controls passed.\n";
}
