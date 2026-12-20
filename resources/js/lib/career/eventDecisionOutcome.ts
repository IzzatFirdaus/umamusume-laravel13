/*
 * U6: the Event Decision's per-choice fields, settled by the write's outcome (tests/Unit/career-event-decision-outcome.test.mjs).
 *
 * Only a confirmed success clears the fields. A validation refusal proved nothing was stored, and an
 * unconfirmed transport/HTTP failure cannot tell whether the event was stored, so both keep every
 * value exactly as typed. A cleared draft sends an empty bond change on the next event rather than
 * reusing the previous number.
 */
export interface ChoiceDraft {
    choice_index: number | null;
    choice_label: string;
    support_card_name: string;
    origin_note: string;
    bond_delta: string | number | null;
}

export type ChoiceOutcome = 'confirmed' | 'refused' | 'unconfirmed';

export function settledChoiceDraft(draft: ChoiceDraft, outcome: ChoiceOutcome): ChoiceDraft {
    if (outcome !== 'confirmed') {
        return {
            choice_index: draft.choice_index,
            choice_label: draft.choice_label,
            support_card_name: draft.support_card_name,
            origin_note: draft.origin_note,
            bond_delta: draft.bond_delta,
        };
    }

    return {
        choice_index: null,
        choice_label: '',
        support_card_name: '',
        origin_note: '',
        bond_delta: '',
    };
}
