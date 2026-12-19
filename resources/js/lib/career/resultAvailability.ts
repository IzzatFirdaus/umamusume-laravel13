/*
 * The one availability rule for the career Result screen (D11).
 *
 * A career's Result exists only once the run has ended: `Completed` and `Retired` are the two
 * terminal `RunStatus` values (`app/Enums/RunStatus.php`). The Timeline header link, the career
 * stepper, and the Result page itself all read this helper so the exits cannot disagree about
 * whether the Result is available. An absent status keeps the permissive default used by the
 * stepper: nothing is hidden when the caller did not say.
 */
export const careerHasEnded = (status: string | null | undefined): boolean =>
    status === 'Completed' || status === 'Retired';

export const careerResultAvailable = (status: string | null | undefined): boolean =>
    status === undefined || status === null || status === '' || careerHasEnded(status);

export const RESULT_UNAVAILABLE_REASON = 'Available when the career is completed';
