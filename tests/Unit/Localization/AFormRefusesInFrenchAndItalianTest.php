<?php

namespace Tests\Unit\Localization;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

/** The two languages of the shop that the platform brings no sentences for: a rule or a field one of them forgot is refused in English. */
class AFormRefusesInFrenchAndItalianTest extends TestCase
{
    #[TestWith(['fr', ['Le champ adresse e-mail doit contenir une adresse e-mail valide.', 'La valeur du champ montant doit être d\'au moins 1.', 'Le champ type de code promo est obligatoire.']])]
    #[TestWith(['it', ['Il campo email deve contenere un indirizzo email valido.', 'Il valore del campo importo deve essere almeno 1.', 'Il campo tipo di coupon è obbligatorio.']])]
    public function test_the_sentence_and_the_name_of_the_field_are_the_readers(string $language, array $refusals): void
    {
        session()->start();
        session()->put('local', $language);
        translate('name');

        $this->assertSame($refusals, Validator::make(data: ['email' => 'no', 'amount' => 0], rules: ['email' => 'email', 'amount' => 'numeric|min:1', 'coupon_type' => 'required'])->errors()->all());
    }

    #[TestWith(['fr', 2, 'Le champ code promo est obligatoire. (et une autre erreur)'])]
    #[TestWith(['fr', 4, 'Le champ code promo est obligatoire. (et 3 autres erreurs)'])]
    #[TestWith(['it', 2, 'Il campo codice del coupon è obbligatorio. (e un altro errore)'])]
    #[TestWith(['it', 4, 'Il campo codice del coupon è obbligatorio. (e altri 3 errori)'])]
    public function test_the_one_sentence_an_app_shows_says_how_many_more_there_are(string $language, int $fields, string $sentence): void
    {
        app()->setLocale($language);
        $rules = array_fill_keys(array_slice(['coupon_code', 'medium', 'claim_type', 'until'], 0, $fields), 'required');

        $this->assertSame($sentence, (new ValidationException(Validator::make(data: [], rules: $rules)))->getMessage());
    }

    #[TestWith(['fr'])]
    #[TestWith(['it'])]
    public function test_every_rule_and_every_field_has_its_words_and_keeps_what_is_filled_in(string $language): void
    {
        $english = Arr::except(include base_path('vendor/laravel/framework/src/Illuminate/Translation/lang/en/validation.php'), ['custom', 'attributes']);
        $said = include resource_path("lang/{$language}/validation.php");
        $rules = Arr::dot(Arr::except($said, 'attributes'));

        $this->assertSame(array_keys(Arr::dot($english)), array_keys($rules));
        $this->assertSame(array_keys((include resource_path('lang/sa/validation.php'))['attributes']), array_keys($said['attributes']));
        foreach (Arr::dot($english) as $rule => $sentence) {
            $this->assertSame($this->filledIn($sentence), $this->filledIn($rules[$rule]), $rule);
            $this->assertDoesNotMatchRegularExpression($language === 'fr' ? '/ [:;!?](?![a-z])|\?|must|field/u' : '/ [;!?]|must|field/u', $rules[$rule], $rule);
        }
        foreach (['auth', 'pagination', 'passwords'] as $file) {
            $this->assertSame(array_keys(include resource_path("lang/en/{$file}.php")), array_keys(include resource_path("lang/{$language}/{$file}.php")), $file);
        }
    }

    /** @return list<string> */
    private function filledIn(string $sentence): array
    {
        preg_match_all('/:[a-z]+/', $sentence, $found);

        return array_values(array_unique(Arr::sort($found[0])));
    }
}
