<?php

declare(strict_types=1);

// Standalone CLI only. No framework autoload, Eloquent, filesystem database or HTTP.

namespace App\Models {
    use App\Enums\TraineeGoalType;

    final class Skill
    {
        public function __construct(public int $id, public int $export_id, public ?int $sp_cost, public string $name = 'Fixture') {}

        public static function query(): self
        {
            return new self(0, 0, null);
        }

        public function availableOnGlobal(): self
        {
            return $this;
        }

        public function whereIn(string $key, array $ids): self
        {
            return $this;
        }

        public function get(): self
        {
            return $this;
        }

        public function keyBy(string $key): object
        {
            return new class
            {
                public function get(int $id): ?Skill
                {
                    return $GLOBALS['catalog'][$id] ?? null;
                }
            };
        }
    }

    final class TrainingRun
    {
        public const TURNS_PER_YEAR = 24;

        public function __construct(public string $import_source, public object $characterCard, public object $raceEntries, public int $umamusume_id = 1, public string $scenario = 'unity_cup') {}

        public function scenarioKey(): string
        {
            return $this->scenario;
        }

        public function loadMissing(string $relation): void
        {
            if (! isset($this->{$relation})) {
                throw new \LogicException($relation);
            }
        }
    }

    final class TraineeGoal
    {
        public bool $global_unreleased = false;

        public int $umamusume_id = 1;

        public string $source_url = 'fixture';

        public function __construct(public int $turn, public int $career_year, public int $race_catalog_slot_id, public object $raceCatalogSlot, public int $required_placement, public TraineeGoalType $goal_type) {}
    }
}

namespace {
    use App\Enums\TraineeGoalType;
    use App\Models\Skill;
    use App\Models\TraineeGoal;
    use App\Models\TrainingRun;
    use App\Services\Career\CareerGoalEvidence;
    use App\Services\Career\RunSkillInventory;

    if (PHP_SAPI !== 'cli') {
        exit(1);
    }

    foreach (['Enums/HasLabel', 'Enums/SkillAcquisition', 'Enums/TraineeGoalType', 'Services/HintDiscount', 'Services/Career/ImportedRunEvidence', 'Services/Career/RunSkillInventory', 'Services/Career/CareerGoalEvidence'] as $file) {
        require __DIR__.'/../app/'.$file.'.php';
    }

    function config(string $key): array
    {
        return match ($key) {
            'uma.skills.hint_discount' => [1 => 10, 2 => 20, 3 => 30, 4 => 35, 'max' => 40],
            'imported_run_evidence' => require __DIR__.'/../config/imported_run_evidence.php',
        };
    }

    $failures = [];
    $checks = 0;
    function verify(bool $ok, string $label): void
    {
        global $failures, $checks;
        $checks++;
        if (! $ok) {
            $failures[] = $label;
        }
    }

    // Inject only the read-model records. The query double supplies synthetic Global ids.
    $class = new ReflectionClass(RunSkillInventory::class);
    $inventory = $class->newInstanceWithoutConstructor();
    $class->getProperty('imported')->setValue($inventory, []);
    $catalog = [];
    $records = [];
    foreach ([1 => 170, 2 => 153, 3 => 100, 4 => null, 5 => 0, 6 => 180] as $id => $base) {
        $skill = $catalog[$id] = new Skill($id, $id, $base);
        $records['export:'.$id] = [
            'skill' => $skill, 'name' => 'Fixture '.$id, 'status' => 'Suggested',
            'available' => $id !== 3, 'hint_level' => null, 'base_cost' => $base, 'manual_hint' => false,
            'evidence' => $id === 2 ? ['observed_cost' => 323, 'prerequisite_export_id' => 1, 'observed_prerequisite_cost' => 170] : null,
        ];
    }
    $set = static fn (array $rows) => $class->getProperty('records')->setValue($inventory, $rows);
    $set($records);
    $buy = static fn (int $id): array => ['skill_id' => $id, 'status' => 'Acquired', 'purchase' => true];
    foreach ([[1, 2], [2, 1], [2]] as $ids) {
        foreach ([0, 173, 322, 323, 324, 500] as $sp) {
            $quote = $inventory->quote(array_map($buy, $ids), $sp);
            verify($quote['total'] === 323 && $quote['remaining'] === $sp - 323 && ($quote['refusal'] === null) === ($sp >= 323), json_encode([$ids, $sp]));
            verify($inventory->rows() === array_values($records), 'quote mutated records');
        }
    }
    foreach ([1 => 162, 2 => 144, 3 => 126, 4 => 117, 5 => 108] as $hint => $price) {
        $hinted = $records;
        $hinted['export:6']['hint_level'] = $hint;
        $set($hinted);
        verify($inventory->quote([$buy(6)], $price)['remaining'] === 0, 'hint '.$hint);
    }
    $set($records);
    verify($inventory->budgetRefusal([$buy(3)], 150) !== null, 'unconfirmed purchase');
    verify($inventory->budgetRefusal([$buy(1)], null) !== null, 'unknown balance purchase');
    verify($inventory->budgetRefusal([$buy(1), $buy(1)], 500) !== null, 'duplicate');
    verify($inventory->budgetRefusal([$buy(5)], 0) === null, 'zero');
    verify($inventory->budgetRefusal([$buy(4)], 500) !== null, 'unpriced');
    verify($inventory->budgetRefusal([['skill_id' => 3, 'status' => 'Acquired']], null) === null, 'manual recording');
    $edit = ['skill_id' => 1, 'status' => 'Suggested', 'hint_only' => true, 'previous_hint' => null, 'hint_level' => 2];
    verify($inventory->budgetRefusal([$edit], 0) === null, 'existing suggested hint');
    // A projected change to the prerequisite reprices the gold skill once in either order.
    // 170 at hint 2 costs 136. Its dependent unit costs 153.
    foreach ([[$edit, $buy(2)], [$buy(2), $edit]] as $batch) {
        verify($inventory->quote($batch, 289) === ['total' => 289, 'remaining' => 0, 'refusal' => null], 'prerequisite hint');
        verify($inventory->budgetRefusal($batch, 288) !== null, 'prerequisite hint shortfall');
        verify($inventory->quote([$buy(2)], 323)['total'] === 323, 'no hint mutation');
    }
    $changed = $records;
    $changed['export:1']['hint_level'] = 1;
    $set($changed);
    verify($inventory->budgetRefusal([$edit], 500) !== null, 'stale hint');
    $changed['export:1']['status'] = 'Available';
    $set($changed);
    $reset = array_replace($edit, ['previous_hint' => 1, 'hint_level' => null]);
    verify($inventory->budgetRefusal([$reset], 0) === null, 'imported hint reset');
    $changed['export:1']['status'] = 'Skipped';
    $set($changed);
    verify($inventory->budgetRefusal([$reset], 500) !== null, 'stale skipped hint');
    $records['export:1']['status'] = 'Acquired';
    $set($records);
    verify($inventory->budgetRefusal([$edit], 500) !== null, 'stale acquired hint');
    verify($inventory->budgetRefusal([['skill_id' => 1, 'status' => 'Suggested', 'add_only' => true]], 500) !== null, 'stale add');
    verify($inventory->quote([$buy(2)], 323)['remaining'] === 0, 'already acquired prerequisite');
    $records['export:1']['evidence'] = ['status' => 'Acquired'];
    $set($records);
    verify($inventory->quote([$buy(2)], 153)['remaining'] === 0, 'snapshot exemption');

    $snapshot = config('imported_run_evidence')['rice_shower_unity_cup'];
    verify(count($snapshot['skills']) === 44, 'skill count');
    $empty = new class
    {
        public function where(string $key, int $id): self
        {
            return $this;
        }

        public function contains(callable $predicate): bool
        {
            return false;
        }
    };
    $run = new TrainingRun(implode('/', $snapshot['source_path']).' (Run '.$snapshot['run_label'].')', (object) ['card_id' => 103001], $empty);
    $negative = 0;
    foreach ($snapshot['goals'] as $turn => $expected) {
        $local = ($turn - 1) % 24 + 1;
        $year = intdiv($turn - 1, 24) + 1;
        $slot = (object) [
            'id' => $turn, 'race_id' => $expected['race_id'], 'title' => $expected['title'],
            'scenario_key' => null, 'year' => $year, 'turn' => $local,
            'month' => intdiv($local + 1, 2), 'half' => $local % 2 ? 'Early' : 'Late',
        ];
        $goal = new TraineeGoal($turn, $year, $turn, $slot, $expected['placement'], $turn === 12 ? TraineeGoalType::Participate : TraineeGoalType::Placement);
        $kind = CareerGoalEvidence::forGoal($run, $goal)['kind'] ?? null;
        verify($kind === match ($turn) {
            12, 30, 34, 44 => 'inferred', 54, 56, 60 => 'reported', 72 => null,
        }, 'turn '.$turn);
        if ($turn === 72) {
            continue;
        }
        foreach ([
            [$slot, ['id' => -1, 'race_id' => -1, 'title' => 'Other', 'scenario_key' => 'foreign', 'year' => 0, 'turn' => 0, 'month' => 0, 'half' => 'Other']],
            [$goal, ['career_year' => 0, 'required_placement' => 99, 'goal_type' => TraineeGoalType::Fan, 'global_unreleased' => true, 'umamusume_id' => 2]],
            [$run, ['import_source' => 'other', 'scenario' => 'other']],
            [$run->characterCard, ['card_id' => 0]],
        ] as [$target, $changes]) {
            foreach ($changes as $field => $value) {
                $old = $target->{$field};
                $target->{$field} = $value;
                verify(CareerGoalEvidence::forGoal($run, $goal) === null, $turn.' '.$field);
                $target->{$field} = $old;
                $negative++;
            }
        }
    }
    echo json_encode(compact('checks', 'negative', 'failures')).PHP_EOL;
    exit((int) ($failures !== []));
}
