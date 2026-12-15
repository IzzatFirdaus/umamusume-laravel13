<?php

declare(strict_types=1);

namespace App\Services\Advisor;

/** F-4. Reject forecast language in generated text, leaving recorded results intact. */
final class RaceOutcomeClaim
{
    /** Only generated prose is restricted. The deterministic reason and recorded facts stay intact. */
    public static function boundedExplanation(string $text): bool
    {
        return preg_match(
            '/\A(?:'
            .'(?:rest|recreation|a break) is (?:advised|recommended)(?: because energy is (?:low|below the advisory line))?'
            .'|(?:speed|stamina|power|guts|wit)(?: training)? (?:is (?:recommended|advised)|(?:is|closes) the largest deficit)'
            .'|wit(?: training)? is safe(?: at low energy)?(?: per Unity Cup rules)?'
            .'|not enough information to prefer one action'
            .')\.?\z/i',
            $text
        ) === 1;
    }

    public static function detected(string $text): bool
    {
        $text = preg_replace('/[\s\p{Z}]+/u', ' ', $text);
        if ($text === null) {
            return true;
        }

        foreach ([
            '/(?:\b(?:will|shall|should|would|could|might|may|going to|likely to|unlikely to|certain to|sure to|favou?red to|a lock to|expected to|guaranteed to)|[’\x27]ll)\b[^.!?;]{0,60}\b(?:win|lose|beat|prevail|triumph|victory|finish (?:in )?(?:first|second|third|last|[123](?:st|nd|rd))|take (?:the lead|first)|place in the top|make the podium)\b/iu',
            '/\b(?:guarantees?|ensures?|secures?|expect|predicts?) (?:an? |the |her )?(?:victory|win|loss|defeat|podium finish|first place)\b/iu',
            '/\b(?:victory|defeat|a win|first place) (?:is |seems )?(?:certain|guaranteed|assured|likely|inevitable|in the bag)\b/iu',
            '/\b(?:win(?:ning)? (?:probability|chance|odds)|(?:odds|chance|probability) of (?:winning|losing|victory))[^.!?;]{0,25}\d/iu',
            '/\d+(?:\.\d+)? ?% (?:chance|probability|odds) of (?:winning|losing|victory)\b/iu',
        ] as $pattern) {
            if (preg_match($pattern, $text) !== 0) {
                return true;
            }
        }

        return false;
    }
}
