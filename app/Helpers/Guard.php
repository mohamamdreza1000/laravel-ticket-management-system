<?php

namespace App\Helpers;

use App\Models\User;
use App\Helpers\I18n;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class Guard
{
    public const string REGEX_PERSIAN_STRING_ONLY = '/^[آ-ی‌ ]*$/u';
    public const string REGEX_SAFE_PASSWORD = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).*$/';

    /**
     * Get safe ID attribute.
     */
    public static function getSafeId(string $input): string
    {
        return str_replace('_', '-', $input);
    }

    public static function sanitizePostContent(string $input): string
    {
        return preg_replace('/[\x00-\x09\x0B\x0C\x0E-\x1F\x7F]/u', '', $input);
    }

    /**
     * Show verification message to non-verified users.
     */
    public static function showVerificationMessage(Request $request, User $user): RedirectResponse
    {
        // for resending email verification purpose
        $request->session()->put('unverified_user_id', $user->id);

        return redirect()->route('home')->with(
            [
                'warning'           =>  __('you_must_first_verify_your_email_address'),
                'show_resend_form'  =>  true,
            ]
        );
    }

    /**
     * Write HTML attributes for inputs.
     */
    public static function writeHtmlAttributes(array $rules, string $fieldName, ?int $sequence = null): string
    {
        $required = false;
        $isFile = false;
        $isNumber = false;
        $output = '';
        $sequence = empty($sequence) === false ? '_' . $sequence : '';
        $output .= ' name="' . $fieldName . $sequence . '"';
        $output .= ' id="' . self::getSafeId($fieldName . $sequence) . '-input"';

        if (isset($rules[$fieldName]) === true) {
            if (in_array('required', $rules[$fieldName], true) === true) {
                $output .= ' required';
                $required = true;
            }

            foreach (['min', 'max', 'regex', 'mimes',] as $variable) {
                $$variable = array_values(
                    array_filter($rules[$fieldName], fn ($value) => str_starts_with($value, $variable . ':'))
                )[0] ?? null;
                $$variable = explode(':', $$variable)[1] ?? null;

                if (empty($$variable) === false) {
                    switch ($variable) {
                        case 'regex':
                            $output .= ' pattern="' . trim($$variable, '/u') . '"';

                            break;

                        case 'mimes':
                            $$variable = '.' . str_replace(',', ',.', $$variable);
                            $output .= ' accept="' . $$variable . '"';

                            break;

                        default:
                            if (in_array('image', $rules[$fieldName], true) === true) {
                                $output .= ' data-' . $variable . '="' . $$variable . '"';
                                $isFile = true;
                            } elseif (in_array('integer', $rules[$fieldName], true) === true) {
                                $output .= ' ' . $variable . '="' . $$variable . '"';
                                $isNumber = true;
                            } else {
                                $output .= ' ' . $variable . 'length="' . $$variable . '"';
                            }

                            break;
                    }
                }
            }
        }

        $title = '';
        $title .= $required === true ? __('required') . ' - ' : '';

        foreach (['min', 'max',] as $variable) {
            $title .= isset($$variable) === true ?
                    __($variable . 'imum') .
                    ': ' .
                    I18n::formatPersianNumber($$variable) . ' ' .
                    ($isFile === true ? __('kilobyte') : ($isNumber !== true ? __('characters') : '')) .
                    ' - ' :
                '';
        }

        $title .= isset($regex) === true ? __('has_special_pattern') . ' - ' : '';
        $title .= isset($mimes) === true ? __('supported_types') . ': ' . $mimes . ' - ' : '';

        $output .= empty($title) === false ? ' title="' . rtrim($title, ' - ') . '"' : '';

        return $output;
    }
}
