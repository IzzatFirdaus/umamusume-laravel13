// Synthetic records only. Published rows from config/scenarios.php (URA, Lv1),
// Mood effects from config/uma.php. No game calculation runs in the client.
const stats = ['Speed', 'Stamina', 'Power', 'Guts', 'Wit'];
const current = [417, 308, 352, 245, 296];
const base = '/training-runs/1';
const run = {
    id: 1, trainee: 'Fixture Trainer Academy Long Display Name', trainee_ja: null,
    scenario_label: 'URA Finale', status: 'Active', status_label: 'Active',
    notes: 'Review the recorded totals.', support_data_note: null, import_label: null,
    run_url: base, cockpit_url: base + '/cockpit', training_url: base + '/training',
    deck_url: base + '/deck', timeline_url: base + '/timeline', index_url: '/training-runs',
    skills_url: base + '/skills', result_url: base + '/result', settings_url: base + '/settings',
    confirm_delete_url: base + '/delete',
};
const moodEffectTable = {
    GREAT: { training: 20, running: 4 }, GOOD: { training: 10, running: 2 }, NORMAL: { training: 0, running: 0 },
    BAD: { training: -10, running: -2 }, AWFUL: { training: -20, running: -4 },
};
export function cockpit(mood = 'BAD') {
    const fresh = mood === null;
    const concert = mood === 'GOOD';
    const scenario_label = concert ? 'Our Grand Concert' : run.scenario_label;
    const turn = fresh ? 0 : 28;
    const year_label = fresh ? null : 'Classic Year';
    const energy = fresh ? null : 64;
    const skill_points = fresh ? null : 375;
    const fans = fresh ? null : 8200;
    return {
        run: { ...run, scenario_label }, careerPosition: null, hasImportedPosition: false,
        scenarioCountdown: null, gradeObjectives: [], advisor_revision: 'fixture',
        header: { scenario_label, year_label, month_label: fresh ? null : 'Late February',
            turn, logged_turns: turn, next_turn_to_play: turn + 1, total_turns: 72,
            energy, energy_text: fresh ? null : '64', mood, fans, skill_points },
        identity: { trainee_rarity: 3, potential_level: 2, card_title: null, growth_rate: null, fan_ladder: null, caps: byStat(() => ({ entered: null, scenario: 1200 })) },
        capComposition: { caps: {}, sparks: [], note: 'No recorded cap adjustments.' },
        state: { stats: stats.map((key, i) => ({ key, label: key, current: fresh ? null : current[i], target: i === 3 ? null : 800, cap: 1200 })),
            meta: [['energy', 'Energy', energy], ['mood', 'Mood', mood], ['fans', 'Fans', fans], ['skill_points', 'Skill Points', skill_points]]
                .map(([key, label, value]) => ({ key, label, value })), starting_stats: null },
        moodEffect: moodEffectTable.GREAT, moodEffectTable,
        actions: ['race', 'event'].map(key => ({ key, label: key, href: base + '/' + key + 's', recommended: false, note: '' })),
        team_url: null, scenario_detail_url: base + '/scenario', scenario: { finale_state: null },
        performance_input: concert, performance: { enabled: concert, types: ['Dance'], observations: [{ turn: 27, type: 'Dance', delta: 3 }] },
        advisor: { finale: null, decision: { priority: 'Training', recorded_action: null, why: [], alternatives: [], switch_if: [],
                refusal: fresh ? { reason: 'No recorded turn.', missing: ['Current stats'] } : null,
                recommended: fresh ? null : { action: 'Speed', action_url: run.training_url, benefit: ['Speed is below the recorded target.'], team_value: null },
                objectives: fresh ? [] : [{ label: 'Fixture spring race', state: 'upcoming', due_turn: 32, due_label: 'Turn 32',
                        consequence: null, source: 'Fixture', badge: 'confirmed', title: 'Synthetic objective', scope: 'shared' }] } },
        raceStrip: { shown: true, notice: null, run: [], this_turn: null,
            ahead: [{ id: 1, title: 'Fixture spring race', tier: null, year_label: 'Classic Year', turn: 32, goal: null }],
            absences: { goal: 'Goal not recorded' }, empty: { run: 'No race recorded.', this_turn: 'No race selected.', ahead: null },
            links: { decision_url: base + '/races', run_url: base } },
    };
}
const gains = ['+10 Speed, +5 Power, +2 SP', '+9 Stamina, +4 Guts, +2 SP', '+8 Power, +5 Stamina, +2 SP', null, '+9 Wit, +2 Speed, +4 SP'];
const energy = [-21, -19, -20, null, 5];
const byStat = fn => Object.fromEntries(stats.map((key, i) => [key, fn(i)]));
export const training = {
    run, careerPosition: null, currentStats: byStat(i => current[i]), stat_order: stats,
    deck: { recorded: true, slots: 6 }, energy: { state: 'exact', value: 64, band: null, label: '64' },
    advisor: { action: 'Speed', band: null, absence: null, reason: 'Speed is below the recorded target.' },
    options: stats.map((key, i) => ({
        key, energy_after: null, choice: 'training-' + key, current: current[i], cap: 1200, target: i === 3 ? null : 800,
        supports: i ? [] : [{ name: 'Fixture support', effects: [] }],
        published: { gains: gains[i] ? { level: 1, text: gains[i] } : null,
            gains_absence: gains[i] ? null : 'No facility level is recorded for this training on any turn this run has logged, so the published per-level table has no row to read; a Level-1 figure would state a level nobody entered.',
            cost: energy[i] === null ? null : { level: 1, value: energy[i] } }
    })),
    write: { action: base + '/turns', turn: 29, moods: Object.keys(moodEffectTable), previous: null,
        extra_choices: [{ value: 'rest', label: 'Rest', note: 'Record a rest.', recommended: false }],
        outcomes: {}, performance: { enabled: false, types: [] } },
    discipline_history: byStat(i => ({ attendance_count: [8, 5, 4, 0, 6][i],
        recorded_facility_levels: i === 3 ? [] : [1], historical_gain: null })),
};
