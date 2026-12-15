<?php

declare(strict_types=1);

/**
 * Observations from the imported Rice Shower report, never synthetic turn or reward records.
 * Skill keys are source export IDs from skills.609afe88.json, including nested gene_version IDs.
 * Support/source channels identify possibilities; they do not prove a particular event occurred.
 */
return [
    'rice_shower_unity_cup' => [
        // Exact import identity, kept separate from the Trainer-facing source label.
        'source_path' => ['docs', '[Rosy_Dreams]Rice_Shower_Unity-Cup.md'],
        'run_label' => 'Rosy Dreams Rice Shower',
        'character_card_id' => 103001,
        'scenario' => 'unity_cup',
        'snapshot_turn' => 67,
        // char_id 1030 in ura-objectives.ead4bbfe.json, linked to race_instances.json.
        // The shared debut has no details.id. Zero denotes participation.
        'goals' => [
            12 => ['title' => 'Junior Make Debut', 'race_id' => null, 'placement' => 0],
            30 => ['title' => 'Spring Stakes', 'race_id' => 201001, 'placement' => 5],
            34 => ['title' => 'Tokyo Yushun (Japanese Derby)', 'race_id' => 101001, 'placement' => 5],
            44 => ['title' => 'Kikuka Sho', 'race_id' => 101501, 'placement' => 3],
            54 => ['title' => 'Nikkei Sho', 'race_id' => 201101, 'placement' => 3],
            56 => ['title' => 'Tenno Sho (Spring)', 'race_id' => 100601, 'placement' => 1],
            60 => ['title' => 'Takarazuka Kinen', 'race_id' => 101201, 'placement' => 3],
            72 => ['title' => 'Arima Kinen', 'race_id' => 102301, 'placement' => 1],
        ],
        'cleared_goal_turns' => [54, 56, 60],
        'active_goal_turn' => 72,
        'won_round_turns' => [24, 36, 48, 60],
        'source_label' => 'Rice Shower Unity Cup screenshot report',
        'source_section' => 'Rice Shower report: run identity, owned skills, Unity Cup state, Learn screen and skill-pool notes', // §§1.1, 1.3, 1.6, 1.13, 1.15 and 2.1-2.2
        'skills' => [
            100301 => [
                'name' => 'Blue Rose Closer',
                'status' => 'Acquired',
                'hint_level' => null,
                'observed_cost' => null,
                'current_level' => 3,
                'source_section' => 'Rice Shower report: Skills owned', // §1.3
                'provenance' => 'observed',
                'source_channels' => ['trainee'],
                'conflict' => null,
            ],
            900041 => [
                'name' => 'Red Shift/LP1211-M',
                'status' => 'Acquired',
                'hint_level' => null,
                'observed_cost' => null,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Skills owned', // §1.3
                'provenance' => 'observed',
                'source_channels' => ['inheritance'],
                'conflict' => null,
                'legacy_seed_export_id' => 100041,
            ],
            200332 => [
                'name' => 'Corner Adept ○',
                'status' => 'Acquired',
                'hint_level' => null,
                'observed_cost' => null,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Skills owned', // §1.3
                'provenance' => 'observed',
                'source_channels' => ['inheritance'],
                'conflict' => null,
            ],
            200351 => [
                'name' => 'Swinging Maestro',
                'status' => 'Acquired',
                'hint_level' => null,
                'observed_cost' => null,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Skills owned', // §1.3
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
            ],
            200492 => [
                'name' => 'Nimble Navigator',
                'status' => 'Acquired',
                'hint_level' => null,
                'observed_cost' => null,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Skills owned', // §1.3
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
            ],
            200732 => [
                'name' => 'Steadfast',
                'status' => 'Acquired',
                'hint_level' => null,
                'observed_cost' => null,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Skills owned', // §1.3
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
            ],
            200742 => [
                'name' => 'Deep Breaths',
                'status' => 'Acquired',
                'hint_level' => null,
                'observed_cost' => null,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Skills owned', // §1.3
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
            ],
            200762 => [
                'name' => 'Extra Tank',
                'status' => 'Acquired',
                'hint_level' => null,
                'observed_cost' => null,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Skills owned', // §1.3
                'provenance' => 'observed',
                'source_channels' => ['inheritance'],
                'conflict' => null,
            ],
            201312 => [
                'name' => 'Pace Chaser Straightaways ○',
                'status' => 'Acquired',
                'hint_level' => null,
                'observed_cost' => null,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Skills owned', // §1.3
                'provenance' => 'observed',
                'source_channels' => ['support', 'inheritance'],
                'conflict' => null,
            ],
            201332 => [
                'name' => 'Shrewd Step',
                'status' => 'Acquired',
                'hint_level' => null,
                'observed_cost' => null,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Skills owned', // §1.3
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
            ],
            200352 => [
                'name' => 'Corner Recovery ○',
                'status' => 'Acquired',
                'hint_level' => null,
                'observed_cost' => null,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Skills owned', // §1.3
                'provenance' => 'observed',
                'source_channels' => ['support', 'inheritance'],
                'conflict' => null,
            ],
            210012 => [
                'name' => 'Ignited Spirit SPD',
                'status' => 'Available',
                'hint_level' => 1,
                'observed_cost' => 180,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['scenario'],
                'conflict' => null,
            ],
            210022 => [
                'name' => 'Ignited Spirit STA',
                'status' => 'Available',
                'hint_level' => 3,
                'observed_cost' => 140,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['scenario'],
                'conflict' => null,
            ],
            210032 => [
                'name' => 'Ignited Spirit PWR',
                'status' => 'Available',
                'hint_level' => 1,
                'observed_cost' => 180,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['scenario'],
                'conflict' => null,
            ],
            210042 => [
                'name' => 'Ignited Spirit GUTS',
                'status' => 'Available',
                'hint_level' => 4,
                'observed_cost' => 130,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['scenario'],
                'conflict' => null,
            ],
            201342 => [
                'name' => 'Straight Descent',
                'status' => 'Available',
                'hint_level' => null,
                'observed_cost' => 120,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['trainee'],
                'conflict' => null,
            ],
            201581 => [
                'name' => 'Highlander',
                'status' => 'Available',
                'hint_level' => null,
                'observed_cost' => 160,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['trainee'],
                'conflict' => null,
            ],
            201252 => [
                'name' => 'Front Runner Corners ○',
                'status' => 'Available',
                'hint_level' => 3,
                'observed_cost' => 91,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => [],
                'conflict' => null,
            ],
            201311 => [
                'name' => 'Pace Chaser Straightaways ◎',
                'status' => 'Available',
                'hint_level' => 4,
                'observed_cost' => 91,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['support', 'inheritance'],
                'conflict' => 'The Learn-screen transcription prints ○; the report\'s skill-pool notes identify the learnable ◎ upgrade above owned ○.',
            ],
            201322 => [
                'name' => 'Pace Chaser Corners ○',
                'status' => 'Available',
                'hint_level' => 4,
                'observed_cost' => 84,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
            ],
            200991 => [
                'name' => 'Plan X',
                'status' => 'Available',
                'hint_level' => 1,
                'observed_cost' => 272,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
                'prerequisite_export_id' => 200992,
                'observed_prerequisite_cost' => 128,
            ],
            200992 => [
                'name' => 'Countermeasure',
                'status' => 'Available',
                'hint_level' => 2,
                'observed_cost' => 128,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
            ],
            201142 => [
                'name' => 'Soft Step',
                'status' => 'Available',
                'hint_level' => 5,
                'observed_cost' => 96,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['support', 'inheritance'],
                'conflict' => null,
            ],
            200831 => [
                'name' => 'Subdued Front Runners',
                'status' => 'Available',
                'hint_level' => 1,
                'observed_cost' => 117,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
            ],
            200861 => [
                'name' => 'Subdued Pace Chasers',
                'status' => 'Available',
                'hint_level' => null,
                'observed_cost' => 130,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['trainee'],
                'conflict' => 'The Learn-screen transcription says Hint Lv1; the skill-pool notes say no hint. The observed price is 130 SP; the hint level remains unconfirmed.',
            ],
            200881 => [
                'name' => 'Hesitant Pace Chasers',
                'status' => 'Available',
                'hint_level' => 2,
                'observed_cost' => 104,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
            ],
            200612 => [
                'name' => 'Outer Swell',
                'status' => 'Available',
                'hint_level' => 1,
                'observed_cost' => 162,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => [],
                'conflict' => null,
            ],
            200672 => [
                'name' => 'Gap Closer',
                'status' => 'Available',
                'hint_level' => 1,
                'observed_cost' => 144,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
            ],
            200682 => [
                'name' => 'Productive Plan',
                'status' => 'Available',
                'hint_level' => 3,
                'observed_cost' => 112,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['support', 'inheritance'],
                'conflict' => null,
            ],
            200482 => [
                'name' => 'Calm in a Crowd',
                'status' => 'Available',
                'hint_level' => null,
                'observed_cost' => 170,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
            ],
            200462 => [
                'name' => 'Ramp Up',
                'status' => 'Available',
                'hint_level' => null,
                'observed_cost' => 170,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
            ],
            200372 => [
                'name' => 'Straightaway Acceleration',
                'status' => 'Available',
                'hint_level' => null,
                'observed_cost' => 170,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
            ],
            200461 => [
                'name' => 'It\'s On!',
                'status' => 'Available',
                'hint_level' => 3,
                'observed_cost' => 289,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => [],
                'conflict' => null,
                'prerequisite_export_id' => 200462,
                'observed_prerequisite_cost' => 170,
            ],
            200481 => [
                'name' => 'Unruffled',
                'status' => 'Available',
                'hint_level' => 4,
                'observed_cost' => 280,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
                'prerequisite_export_id' => 200482,
                'observed_prerequisite_cost' => 170,
            ],
            200371 => [
                'name' => 'Rushing Gale!',
                'status' => 'Available',
                'hint_level' => 1,
                'observed_cost' => 323,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
                'prerequisite_export_id' => 200372,
                'observed_prerequisite_cost' => 170,
            ],
            200302 => [
                'name' => 'Long Shot ○',
                'status' => 'Available',
                'hint_level' => 1,
                'observed_cost' => 81,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
            ],
            200152 => [
                'name' => 'Firm Conditions ○',
                'status' => 'Available',
                'hint_level' => 1,
                'observed_cost' => 81,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
            ],
            200212 => [
                'name' => 'Sunny Days ○',
                'status' => 'Available',
                'hint_level' => 1,
                'observed_cost' => 81,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => [],
                'conflict' => null,
            ],
            200252 => [
                'name' => 'Inner Post Proficiency ○',
                'status' => 'Available',
                'hint_level' => 1,
                'observed_cost' => 81,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => [],
                'conflict' => null,
            ],
            200062 => [
                'name' => 'Kyoto Racecourse ○',
                'status' => 'Available',
                'hint_level' => 1,
                'observed_cost' => 81,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => [],
                'conflict' => null,
            ],
            200092 => [
                'name' => 'Hakodate Racecourse ○',
                'status' => 'Available',
                'hint_level' => 2,
                'observed_cost' => 56,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => [],
                'conflict' => null,
            ],
            900081 => [
                'name' => 'Cut and Drive!',
                'status' => 'Available',
                'hint_level' => 2,
                'observed_cost' => 160,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['inheritance'],
                'conflict' => null,
                'base_cost' => 200,
            ],
            900091 => [
                'name' => 'Resplendent Red Ace',
                'status' => 'Available',
                'hint_level' => 1,
                'observed_cost' => 180,
                'current_level' => null,
                'source_section' => 'Rice Shower report: Learn screen and skill-pool notes', // §§1.13 and 2.1-2.2
                'provenance' => 'observed',
                'source_channels' => ['inheritance'],
                'conflict' => null,
                'base_cost' => 200,
            ],
            200662 => [
                'name' => 'Wait-and-See',
                'status' => 'Available',
                'hint_level' => null,
                'observed_cost' => null,
                'current_level' => null,
                'source_section' => 'Rice Shower report: support-card details', // §1.4
                'provenance' => 'observed',
                'source_channels' => ['support'],
                'conflict' => null,
            ],
        ],
    ],
];
