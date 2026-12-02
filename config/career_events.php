<?php

declare(strict_types=1);

/*
 * A bounded, source-backed catalog, not a history of occurrences. Internal keys identify
 * catalog rows; they are never matched to a Trainer's free-text event names.
 * Names and chain order were checked against the linked Global GameTora pages on 2026-12-03.
 * The committed training_events__char.json confirms Rice's event groups, but its encoded
 * title/reward dictionaries and the scenario story list are incomplete in this repository.
 * Do not turn eligibility, a reward possibility, or a passed date into an observed choice.
 */
return [
    'verified_at' => '2026-12-03',

    'trainees' => [
        103001 => [
            'owner' => 'Rice Shower [Rosy Dreams]',
            'scenarios' => ['ura_finale', 'unity_cup'],
            'common_group' => 'standard_career',
            'source_url' => 'https://gametora.com/umamusume/characters/103001-rice-shower',
            'source_section' => 'Career Timeline and Training Events; Rice Shower training-event catalog',
            'events' => [
                ['key' => 'yodo', 'name' => 'The Flower that Blooms in Yodo', 'kind' => 'fixed', 'turn' => 3],
                ['key' => 'rival', 'name' => "A Rival's Misfortune", 'kind' => 'fixed', 'turn' => 47],
                ['key' => 'bloom', 'name' => "You Can't Bloom Alone", 'kind' => 'fixed', 'turn' => 55],
                ['key' => 'chance', 'name' => 'One in a Million Chance', 'kind' => 'fixed', 'turn' => 59],
                ['key' => 'rose', 'name' => 'An Unyielding Rose', 'kind' => 'fixed', 'turn' => 60],
                ['key' => 'heart', 'name' => 'A Tale That Blooms from the Heart', 'kind' => 'conditional', 'turn' => 72, 'note' => 'The outcome depends on the number of Kyoto wins. Those wins are not reconstructed from a cleared goal alone.'],
                ['key' => 'enough-question', 'name' => 'Am I Enough?', 'kind' => 'outfit'],
                ['key' => 'joy', 'name' => 'Sweet & Lively Joy', 'kind' => 'outfit'],
                ['key' => 'enough', 'name' => 'I Am Enough', 'kind' => 'outfit'],
                ['key' => 'inspiration', 'name' => 'Training Inspiration', 'kind' => 'random'],
                ['key' => 'worlds', 'name' => 'Wonderful New Worlds', 'kind' => 'random'],
                ['key' => 'bright-side', 'name' => 'Looking on the Bright Side', 'kind' => 'random', 'skills' => [200152], 'signal' => 'possible', 'note' => 'Firm Conditions can also come from support and teammate hints.'],
                ['key' => 'goddesses', 'name' => 'A Wish to the Goddesses', 'kind' => 'random', 'note' => 'May occur more than once; an eligible catalog row does not count occurrences.'],
                ['key' => 'apples', 'name' => 'A Page about Apples', 'kind' => 'random'],
                ['key' => 'dance', 'name' => 'Dance Lesson', 'kind' => 'random'],
                ['key' => 'new-year', 'name' => "New Year's Resolutions", 'kind' => 'fixed', 'turn' => 25],
                ['key' => 'ladybugs', 'name' => 'Even When the Ladybugs Are Gone', 'kind' => 'recreation'],
                ['key' => 'clouds', 'name' => 'Even When Clouds Cover the Sky', 'kind' => 'recreation'],
                ['key' => 'sun', 'name' => 'My Sun', 'kind' => 'recreation'],
                ['key' => 'got-this', 'name' => "I've Got This!", 'kind' => 'recreation'],
                ['key' => 'sunsets', 'name' => 'A Page about Sunsets', 'kind' => 'recreation'],
                ['key' => 'master', 'name' => 'Master Trainer', 'kind' => 'random'],
                ['key' => 'once', 'name' => 'Once upon a Time', 'kind' => 'random'],
                ['key' => 'slip', 'name' => 'An Unfortunate Slip', 'kind' => 'random'],
                ['key' => 'tenacity', 'name' => 'A Page about Tenacity', 'kind' => 'random'],
                ['key' => 'sketching', 'name' => 'A Page about Sketching', 'kind' => 'random'],
                ['key' => 'back-page', 'name' => 'The Back of the Page', 'kind' => 'random'],
                ['key' => 'books', 'name' => 'A Page about Books', 'kind' => 'random'],
            ],
        ],
    ],

    'common' => [
        'standard_career' => [
            'owner' => 'Common career events',
            'source_url' => 'https://gametora.com/umamusume/characters/103001-rice-shower',
            'source_section' => 'Training Events: Show common events; shared Special Events and After a Race templates also captured at GameTora character 100301. Calendar dates: URA Finale reference, Full Fixed Event Calendar. Unity applicability: GameTora Unity Cup, Differences and Unique Skill Level-ups; uma.guide Career Mechanics and Unity Cup Career Guide.',
            'events' => [
                ['key' => 'start-bonus', 'name' => 'Career-start bonus', 'kind' => 'fixed', 'turn' => 1, 'note' => 'Descriptive label for the common Bonus at start template. Starting gains are not reconstructed.'],
                ['key' => 'inheritance-junior', 'name' => 'Inspiration (1st)', 'kind' => 'fixed', 'turn' => 1, 'note' => 'Career-start inheritance. The exact activated sparks and gains are unknown.'],
                ['key' => 'inheritance-classic', 'name' => 'Inspiration (2nd)', 'kind' => 'fixed', 'turn' => 31, 'note' => 'Classic Early April inheritance. Received skills do not establish the full set of activated sparks.'],
                ['key' => 'inheritance-senior', 'name' => 'Inspiration (3rd)', 'kind' => 'fixed', 'turn' => 55, 'note' => 'Senior Early April inheritance. Received skills do not establish the full set of activated sparks.'],
                ['key' => 'shrine', 'name' => "New Year's Shrine Visit", 'kind' => 'fixed', 'turn' => 49, 'note' => 'At the start of Senior Early January. The chosen option and reward are not recorded.'],
                ['key' => 'raffle', 'name' => 'Raffle Time!', 'kind' => 'fixed', 'turn' => 49, 'note' => 'After Senior Early January training, before Late January. The prize is unknown; passing this date does not establish a hot-spring ticket.', 'source_url' => 'https://uma.guide/guides/career-mechanics', 'source_section' => 'Other Career Events: New Years Event and Raffle Time!; URA Finale reference, Senior Year.'],
                ['key' => 'valentine', 'name' => "Valentine's Day", 'kind' => 'conditional', 'turn' => 51, 'note' => 'The unique-skill upgrade requires 60,000 fans at the Senior Early February check for Rice Shower. A later fan total or current unique level does not prove the result.', 'source_url' => 'https://gametora.com/umamusume/unity-cup', 'source_section' => 'Unique Skill Level-ups; URA Finale reference, Senior Year.'],
                ['key' => 'fan-fest', 'name' => 'Fan Fest', 'kind' => 'conditional', 'turn' => 55, 'note' => 'The unique-skill upgrade requires 70,000 fans at the Senior Early April check for Rice Shower. Unity Cup needs no Director bond; URA Finale also requires a green Director bond. Historical conditions and the result remain unknown.', 'source_url' => 'https://gametora.com/umamusume/unity-cup', 'source_section' => 'Unique Skill Level-ups; URA Finale reference, Senior Year.'],
                ['key' => 'holiday', 'name' => 'Holiday Season', 'kind' => 'conditional', 'turn' => 72, 'note' => 'The Christmas unique-skill upgrade requires 120,000 fans at the Senior Late December check for Rice Shower. No successful upgrade is inferred.', 'source_url' => 'https://gametora.com/umamusume/unity-cup', 'source_section' => 'Unique Skill Level-ups; URA Finale reference, Senior Year.'],
                ['key' => 'camp-classic-begins', 'name' => 'Summer Camp (Year 2) Begins!', 'kind' => 'fixed', 'turn' => 37, 'note' => 'Classic Early July starts the four-turn summer window. Individual training decisions and rewards are unknown.', 'source_url' => 'https://uma.guide/guides/career-mechanics', 'source_section' => 'Summer Camp; URA Finale reference, Classic Year.'],
                ['key' => 'camp-classic-choice', 'name' => 'At Summer Camp (Year 2)', 'kind' => 'fixed', 'turn' => 39, 'note' => 'The Classic summer choice event occurs before Late August. Its selected option and gains are not reconstructed.', 'source_url' => 'https://uma.guide/guides/career-mechanics', 'source_section' => 'Summer Camp; GameTora shared Special Events template.'],
                ['key' => 'camp-classic-ends', 'name' => 'Summer Camp (Year 2) Ends', 'kind' => 'fixed', 'turn' => 40, 'note' => 'Classic Late August ends the summer window. The random reward allocation is unknown.', 'source_url' => 'https://uma.guide/guides/career-mechanics', 'source_section' => 'Summer Camp; URA Finale reference, Classic Year.'],
                ['key' => 'camp-senior-begins', 'name' => 'Summer Camp (Year 3) Begins!', 'kind' => 'fixed', 'turn' => 61, 'note' => 'Senior Early July starts the four-turn summer window. Individual training decisions and rewards are unknown.', 'source_url' => 'https://uma.guide/guides/career-mechanics', 'source_section' => 'Summer Camp; URA Finale reference, Senior Year.'],
                ['key' => 'camp-senior-ends', 'name' => 'Summer Camp (Year 3) Ends', 'kind' => 'fixed', 'turn' => 64, 'note' => 'Senior Late August ends the summer window. The random reward allocation is unknown.', 'source_url' => 'https://uma.guide/guides/career-mechanics', 'source_section' => 'Summer Camp; URA Finale reference, Senior Year.'],
                ['key' => 'extra-training', 'name' => 'Extra Training', 'kind' => 'conditional', 'note' => 'Possible post-training event. Neither occurrence nor acceptance of extra training is established.'],
                ['key' => 'get-well', 'name' => 'Get Well Soon!', 'kind' => 'conditional', 'note' => 'Possible failed-training event. A failure, selected option and recovery outcome must be recorded separately.'],
                ['key' => 'dont-overdo', 'name' => "Don't Overdo It!", 'kind' => 'conditional', 'note' => 'Possible failed-training event. Catalog eligibility does not establish a training failure.'],
                ['key' => 'fan-letter', 'name' => 'Fan Letter', 'kind' => 'random', 'note' => 'Possible shared trainee event; no occurrence or reward is inferred from the career position.'],
                ['key' => 'acupuncture', 'name' => 'Just an Acupuncturist, No Worries! ☆', 'kind' => 'random', 'note' => 'Possible acupuncture event. The option, success or failure, skills and conditions are unknown.'],
                ['key' => 'victory', 'name' => 'Victory!', 'kind' => 'conditional', 'note' => 'Shared post-race template for first place. A cleared top-three or top-five goal does not establish this branch.'],
                ['key' => 'solid-showing', 'name' => 'Solid Showing', 'kind' => 'conditional', 'note' => 'Shared post-race template for second through fifth place. It is not attributed to a race without a recorded result.'],
                ['key' => 'defeat', 'name' => 'Defeat', 'kind' => 'conditional', 'note' => 'Shared post-race template for sixth place or worse. This row does not assert that Rice lost a race.'],
                ['key' => 'elated-coverage', 'name' => "Etsuko's Elated Coverage", 'kind' => 'conditional', 'note' => 'Possible reporter follow-up to a race. The exact trigger and result are not established by the current snapshot.'],
                ['key' => 'exhaustive-coverage', 'name' => "Etsuko's Exhaustive Coverage", 'kind' => 'conditional', 'note' => 'Possible reporter follow-up to a race. The exact trigger and result are not established by the current snapshot.'],
                ['key' => 'hot-spring', 'name' => 'Hot-spring trip after the finals', 'kind' => 'conditional', 'note' => 'Descriptive label. Requires a hot-spring ticket from the raffle and winning the URA Finals. Neither condition is reconstructed from reaching Senior October.', 'source_url' => 'https://gametora.com/umamusume/nicknames', 'source_section' => 'Steamy Solidarity conditions; no exact Global event title is asserted.'],
            ],
        ],
    ],

    'supports' => [
        30003 => [
            'owner' => 'Tokai Teio [Dream Big!]',
            'source_url' => 'https://gametora.com/umamusume/supports/30003-tokai-teio',
            'source_section' => 'Training Events',
            'events' => [
                ['key' => 'chain-1', 'name' => 'Premonitions of a Performer', 'kind' => 'chain', 'stage' => 1],
                ['key' => 'chain-2', 'name' => 'Short Interlude', 'kind' => 'chain', 'stage' => 2],
                ['key' => 'chain-3', 'name' => 'Legendary Act', 'kind' => 'chain', 'stage' => 3, 'skills' => [200371], 'signal' => 'exclusive'],
                ['key' => 'my-way', 'name' => 'My Way, Or...', 'kind' => 'random'],
                ['key' => 'weapon', 'name' => 'My Weapon', 'kind' => 'random', 'skills' => [201312], 'signal' => 'possible', 'note' => 'Pace Chaser Straightaways can also come from inheritance and other hints; it does not uniquely establish this event.'],
            ],
        ],
        30018 => [
            'owner' => 'Nishino Flower [Even the Littlest Bud]',
            'source_url' => 'https://gametora.com/umamusume/supports/30018-nishino-flower',
            'source_section' => 'Training Events',
            'events' => [
                ['key' => 'chain-1', 'name' => 'How I Can Help', 'kind' => 'chain', 'stage' => 1, 'skills' => [200992], 'signal' => 'possible', 'note' => 'Countermeasure is also the prerequisite exposed by Plan X. Its availability alone does not establish this stage.'],
                ['key' => 'chain-2', 'name' => 'Aspiring to Adulthood', 'kind' => 'chain', 'stage' => 2],
                ['key' => 'chain-3', 'name' => "What's Important!", 'kind' => 'chain', 'stage' => 3, 'skills' => [200361, 200362], 'signal' => 'possible', 'note' => 'The final event can give Beeline Burst or Straightaway Adept; the latter also has other hint sources.'],
                ['key' => 'lunch', 'name' => 'Warmth, Love, and Lunch', 'kind' => 'random'],
                ['key' => 'beautifully', 'name' => "Let's Bloom Beautifully ♪", 'kind' => 'random'],
            ],
        ],
        30020 => [
            'owner' => 'Biko Pegasus [Double Carrot Punch!]',
            'source_url' => 'https://gametora.com/umamusume/supports/30020-biko-pegasus',
            'source_section' => 'Training Events',
            'events' => [
                ['key' => 'chain-1', 'name' => 'Passionate Promises, Heroic Ambitions!', 'kind' => 'chain', 'stage' => 1],
                ['key' => 'chain-2', 'name' => 'Brace Yourself: Training with Carrot Ranger!', 'kind' => 'chain', 'stage' => 2],
                ['key' => 'chain-3', 'name' => 'Showdown! Glorious Victory!', 'kind' => 'chain', 'stage' => 3, 'skills' => [200991], 'signal' => 'exclusive'],
                ['key' => 'woes', 'name' => "A Hero's Woes", 'kind' => 'random'],
                ['key' => 'move', 'name' => 'Preparing My Special Move!', 'kind' => 'random', 'skills' => [201112], 'signal' => 'possible', 'note' => 'Sprint Straightaways can also be received from teammate hints.'],
            ],
        ],
        30016 => [
            'owner' => 'Super Creek [Piece of Mind]',
            'source_url' => 'https://gametora.com/umamusume/supports/30016-super-creek',
            'source_section' => 'Training Events',
            'events' => [
                ['key' => 'chain-1', 'name' => 'Freshly Made in Ample Amounts', 'kind' => 'chain', 'stage' => 1],
                ['key' => 'chain-2', 'name' => 'The Taste of Warmth', 'kind' => 'chain', 'stage' => 2],
                ['key' => 'chain-3', 'name' => 'Have a Second Helping!', 'kind' => 'chain', 'stage' => 3, 'skills' => [200351], 'signal' => 'exclusive'],
                ['key' => 'help', 'name' => 'Leave it to Me to Help Out! ♪', 'kind' => 'random'],
                ['key' => 'considerate', 'name' => 'Leave it to Me to Be Considerate! ♪', 'kind' => 'random', 'skills' => [200742], 'signal' => 'possible', 'note' => 'Deep Breaths is also in Matikanetannhauser\'s training hint pool.'],
            ],
        ],
        30030 => [
            'owner' => 'Matikanetannhauser [Just Keep Going]',
            'source_url' => 'https://gametora.com/umamusume/supports/30030-matikanetannhauser',
            'source_section' => 'Training Events',
            'events' => [
                ['key' => 'chain-1', 'name' => 'Seeking Uniqueness!', 'kind' => 'chain', 'stage' => 1],
                ['key' => 'chain-2', 'name' => 'Becoming a Prankster', 'kind' => 'chain', 'stage' => 2],
                ['key' => 'chain-3', 'name' => 'Unique Running?', 'kind' => 'chain', 'stage' => 3, 'skills' => [200481, 200482], 'signal' => 'possible', 'note' => 'Unruffled is shared with Haru Urara. A level-four hint is consistent with both chains but does not identify either one uniquely; Calm in a Crowd has other sources.'],
                ['key' => 'hard-work', 'name' => 'Just Your Typical Hard Work!', 'kind' => 'random'],
                ['key' => 'accident', 'name' => 'Just A Typical Accident?!', 'kind' => 'random', 'skills' => [200831], 'signal' => 'possible'],
            ],
        ],
        30019 => [
            'owner' => "Haru Urara [Urara's Day Off!]",
            'source_url' => 'https://gametora.com/umamusume/supports/30019-haru-urara',
            'source_section' => 'Training Events',
            'events' => [
                ['key' => 'chain-1', 'name' => 'Trying Hard with Rice!', 'kind' => 'chain', 'stage' => 1],
                ['key' => 'chain-2', 'name' => 'Trying Hard with King!', 'kind' => 'chain', 'stage' => 2],
                ['key' => 'chain-3', 'name' => "Trying Hard with Everyone's Support!", 'kind' => 'chain', 'stage' => 3, 'skills' => [200481], 'signal' => 'possible', 'note' => 'Unruffled is shared with Matikanetannhauser. Its hint level alone does not prove which chain completed.'],
                ['key' => 'study', 'name' => "Urara's ☆ Study Review", 'kind' => 'random'],
                ['key' => 'long-shot', 'name' => "Urara's ☆ Long Shot Dash!", 'kind' => 'random', 'skills' => [200302], 'signal' => 'possible', 'note' => 'Long Shot can also come from teammate hints; the skill alone does not establish this event.'],
            ],
        ],
    ],

    'scenarios' => [
        'unity_cup' => [
            'source_url' => 'https://gametora.com/umamusume/unity-cup',
            'source_section' => 'Team Names; Team Races; S and S+ Team Ranks; Special Skills; Unity Cup reference',
            'events' => [
                ['key' => 'team-name', 'name' => 'Team name selection', 'kind' => 'milestone', 'turn' => 18, 'rule' => 'team_name', 'note' => 'Descriptive milestone label. The selected team name establishes selection, not a finals win.'],
                ['key' => 'round-1', 'name' => 'Preseason round 1', 'kind' => 'milestone', 'turn' => 24, 'rule' => 'round', 'round' => 1],
                ['key' => 'round-2', 'name' => 'Preseason round 2', 'kind' => 'milestone', 'turn' => 36, 'rule' => 'round', 'round' => 2],
                ['key' => 'round-3', 'name' => 'Preseason round 3', 'kind' => 'milestone', 'turn' => 48, 'rule' => 'round', 'round' => 3],
                ['key' => 'round-4', 'name' => 'Preseason round 4', 'kind' => 'milestone', 'turn' => 60, 'rule' => 'round', 'round' => 4],
                ['key' => 'rank-s', 'name' => 'Team Rank S reward', 'kind' => 'milestone', 'rule' => 'rank_s', 'skills' => [200461], 'note' => 'Descriptive milestone label for the automatic skill-hint event at Team Rank S.'],
                ['key' => 'rank-s-plus', 'name' => 'Team Rank S+ reward', 'kind' => 'conditional', 'rule' => 'rank_s_plus', 'skills' => [200461], 'note' => 'A Team Rank S snapshot does not establish that the S+ event happened.'],
                ['key' => 'burst', 'name' => 'Spirit Burst', 'kind' => 'milestone', 'rule' => 'burst', 'note' => 'Aggregate counter evidence does not identify individual turns or teammates.'],
                ['key' => 'extreme-burst', 'name' => 'Extreme Spirit Burst', 'kind' => 'milestone', 'rule' => 'extreme_burst', 'skills' => [210012, 210022, 210032, 210042, 210052], 'note' => 'The aggregate burst counter and received Ignited Spirit hints do not identify individual event dates or participants.'],
                ['key' => 'zenith', 'name' => 'Team Zenith Declares War', 'kind' => 'fixed', 'turn' => 70, 'note' => 'This event is scheduled for Senior Late November. Its reward depends on the burst count and team grades at that time.'],
                ['key' => 'final', 'name' => 'Team Zenith final', 'kind' => 'milestone', 'turn' => 72, 'note' => 'The finals result is unknown until recorded; the Blue Bloom reward requires a win.'],
                ['key' => 'team-reward', 'name' => 'Team-name skill reward', 'kind' => 'conditional', 'turn' => 72, 'skills' => [200741], 'note' => 'Blue Bloom can award Cooldown after a finals win. Selection alone does not grant the skill.'],
                ['key' => 'link-taiki', 'name' => 'Taiki Shuttle scenario-link encounter', 'kind' => 'random', 'note' => 'Source-described encounter; its exact Global event title is not captured.'],
                ['key' => 'link-rice', 'name' => 'Rice Shower scenario-link encounter', 'kind' => 'random', 'note' => 'Source-described encounter; its exact Global event title is not captured.'],
                ['key' => 'link-urara', 'name' => 'Haru Urara scenario-link encounter', 'kind' => 'random', 'note' => 'Source-described encounter; its exact Global event title is not captured.'],
                ['key' => 'link-fukukitaru', 'name' => 'Matikanefukukitaru scenario-link encounter', 'kind' => 'random', 'note' => 'Source-described encounter; its exact Global event title is not captured.'],
                ['key' => 'link-riko', 'name' => 'Riko Kashimoto scenario-link encounter', 'kind' => 'random', 'note' => 'Source-described encounter; its exact Global event title is not captured.'],
            ],
        ],
    ],
];
