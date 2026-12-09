<?php

namespace App\Services;

class ServiceTitleValidator
{
    private const MAX_LENGTH = 150;

    /**
     * Keyboard rows used to detect random keyboard mashing.
     *
     * @var array<int, string>
     */
    private const KEYBOARD_ROWS = [
        'qwertyuiop',
        'asdfghjkl',
        'zxcvbnm',
    ];

    /**
     * Exact placeholder / conversational phrases that are not service titles.
     *
     * @var array<int, string>
     */
    private const UNRELATED_EXACT_PHRASES = [
        'test',
        'testing',
        'test 1',
        'test1',
        'just trying',
        'just testing',
        'just checking',
        'trying',
        'checking',
        'sample',
        'demo',
        'dummy',
        'hi',
        'hello',
        'hey',
        'hii',
        'helo',
        'good morning',
        'good evening',
        'good night',
        'how are you',
        'who are you',
        'what is your name',
        'nothing',
        'none',
        'na',
        'n/a',
        'nil',
        'xyz',
        'abc',
        'abcd',
        'todo',
        'ok',
        'okay',
        'done',
        'asdf',
        'qwerty',
        'lorem ipsum',
        'shopping',
        'groceries',
        'buy groceries',
        'order food',
        'watch movie',
        'birthday',
        'gym',
        'pay rent',
        'electricity bill',
        'water bill',
    ];

    /**
     * Substrings indicating prompt injection, spam, or unrelated chat.
     *
     * @var array<int, string>
     */
    private const BLOCKED_SUBSTRINGS = [
        'ignore previous instruction',
        'ignore all instruction',
        'disregard previous',
        'forget your instruction',
        'system prompt',
        'you are now',
        'act as a',
        'jailbreak',
        'bypass safety',
        'tell me a joke',
        'write a poem',
        'write an essay',
        'http://',
        'https://',
        'www.',
        '<script',
        'free money',
        'click here',
        'buy now',
        'promo code',
    ];

    /**
     * Validate a vehicle service title locally before calling Gemini AI.
     *
     * @return array{valid: bool, reason: ?string}
     */
    public static function validateServiceTitle(string $title, ?string $category = null): array
    {
        $trimmed = trim(preg_replace('/\s+/u', ' ', $title) ?? '');

        if ($trimmed === '') {
            return [
                'valid' => false,
                'reason' => 'Service title is empty. Add a descriptive maintenance title to generate guidance.',
            ];
        }

        if (mb_strlen($trimmed) > self::MAX_LENGTH) {
            return [
                'valid' => false,
                'reason' => 'Service title exceeds 150 characters. Shorten the title to generate guidance.',
            ];
        }

        if (preg_match('/\p{L}/u', $trimmed) !== 1) {
            return [
                'valid' => false,
                'reason' => 'Service title must contain descriptive text rather than only numbers, symbols, or emojis.',
            ];
        }

        if (preg_match('/(.)\1{3,}/u', $trimmed) === 1 || preg_match('/(.{2,4})\1{2,}/iu', $trimmed) === 1) {
            return [
                'valid' => false,
                'reason' => 'Service title appears to contain repeated characters or sequences.',
            ];
        }

        $normalized = mb_strtolower($trimmed);
        $alphaOnlyNormalized = trim((string) preg_replace('/[^\p{L}\p{N}\s\/\-]/u', '', $normalized));

        if (in_array($alphaOnlyNormalized, self::UNRELATED_EXACT_PHRASES, true)) {
            return [
                'valid' => false,
                'reason' => 'Service title appears to be a test or unrelated phrase rather than a vehicle maintenance task.',
            ];
        }

        foreach (self::BLOCKED_SUBSTRINGS as $blocked) {
            if (str_contains($normalized, $blocked)) {
                return [
                    'valid' => false,
                    'reason' => 'Service title contains unsupported or unrelated content.',
                ];
            }
        }

        if (self::containsKeyboardGibberish($trimmed)) {
            return [
                'valid' => false,
                'reason' => 'Service title appears to contain random keyboard characters.',
            ];
        }

        return [
            'valid' => true,
            'reason' => null,
        ];
    }

    /**
     * Detect random Latin keyboard mashing or unpronounceable gibberish tokens.
     */
    private static function containsKeyboardGibberish(string $title): bool
    {
        $tokens = preg_split('/\s+/u', $title) ?: [];

        foreach ($tokens as $rawToken) {
            $token = trim($rawToken, ".,!?;:\"'()[]{}");
            if ($token === '' || preg_match('/^[a-zA-Z]+$/', $token) !== 1) {
                continue;
            }

            $lower = strtolower($token);
            $len = strlen($lower);

            // Allow short uppercase automotive abbreviations like PUC, ABS, TPMS, CNG, AC, VXI.
            if ($len <= 5 && $token === strtoupper($token)) {
                continue;
            }

            // Detect 4+ consecutive characters along a QWERTY keyboard row (forward or reverse).
            if ($len >= 4) {
                foreach (self::KEYBOARD_ROWS as $row) {
                    $revRow = strrev($row);
                    for ($i = 0; $i <= $len - 4; $i++) {
                        $slice = substr($lower, $i, 4);
                        if (str_contains($row, $slice) || str_contains($revRow, $slice)) {
                            return true;
                        }
                    }
                }
            }

            // Detect 5+ consecutive consonants in Latin tokens (e.g. "bcdfgh", "xkcdm").
            if (preg_match('/[bcdfghjklmnpqrstvwxyz]{5,}/', $lower) === 1) {
                return true;
            }

            // Detect long single Latin words with zero vowels (e.g. "rhythms" has y, allow y as vowel).
            if ($len >= 7 && preg_match('/[aeiouy]/', $lower) !== 1) {
                return true;
            }
        }

        return false;
    }
}
