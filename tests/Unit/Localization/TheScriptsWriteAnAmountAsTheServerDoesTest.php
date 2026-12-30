<?php

namespace Tests\Unit\Localization;

use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;

/**
 * What a page counts by itself, a till's change, a day under a chart, the total of a pair, stands beside amounts the server wrote and is written as they are:
 * "1 234,50 €" in French, "1.234,50 €" in Italian. The scripts are run as the pages load them.
 */
final class TheScriptsWriteAnAmountAsTheServerDoesTest extends TestCase
{
    private const PANELS = __DIR__ . '/../../../public/assets/aura-panels/js/panels.js';

    private const SHOP = __DIR__ . '/../../../public/assets/aura/js/signature.js';

    private const A_PAGE = <<<'JS'
        const nothing = new Proxy(function () {}, { get: (_, name) => name === Symbol.toPrimitive ? () => "" : name === Symbol.iterator ? [][Symbol.iterator] : nothing, apply: () => nothing, set: () => true });
        const root = new Proxy({ lang: process.argv[2], dir: "ltr", dataset: {} }, { get: (own, name) => own[name] ?? nothing });
        global.document = new Proxy({ documentElement: root, getElementById: () => null, querySelector: () => null, querySelectorAll: () => [] }, { get: (own, name) => own[name] ?? nothing });
        global.window = global;
        Object.assign(global, { addEventListener() {}, matchMedia: () => nothing, getComputedStyle: () => nothing, MutationObserver: nothing, IntersectionObserver: nothing, ResizeObserver: nothing });
        const source = require("fs").readFileSync(process.argv[1], "utf8");
        JS;

    #[TestWith(['fr', "1\u{A0}234,50\u{A0}€|0,99\u{A0}€|1\u{A0}000\u{A0}000,00\u{A0}€|-1\u{A0}234,50\u{A0}€|0,00\u{A0}€"])]
    #[TestWith(['it', "1.234,50\u{A0}€|0,99\u{A0}€|1.000.000,00\u{A0}€|-1.234,50\u{A0}€|0,00\u{A0}€"])]
    #[TestWith(['en', '€1,234.50|€0.99|€1,000,000.00|€-1,234.50|€0.00'])]
    #[TestWith(['ar', '€1,234.50|€0.99|€1,000,000.00|€-1,234.50|€0.00'])]
    public function test_the_panels_write_an_amount(string $language, string $written): void
    {
        $this->assertSame($written, $this->inThePanels($language, '[1234.5, .99, 1000000, -1234.5, 0].map((sum) => panels.signed(panels.money(sum, 2), "€")).join("|")'));
    }

    #[TestWith(['fr', "1\u{A0}234,50\u{A0}€", "2\u{A0}469,00\u{A0}€"])]
    #[TestWith(['it', "1.234,50\u{A0}€", "2.469,00\u{A0}€"])]
    #[TestWith(['en', '€1,234.50', '€2,469.00'])]
    #[TestWith(['ar', 'KD 1,234.500', 'KD 2,469.000'])]
    public function test_the_panels_read_back_what_the_server_wrote(string $language, string $written, string $doubled): void
    {
        $told = json_encode($written, JSON_THROW_ON_ERROR);

        $this->assertSame('1234.5', $this->inThePanels($language, "String(panels.moneyIn({$told}).value)"));
        $this->assertSame($doubled, $this->inThePanels($language, "panels.like({$told}, 2469)"));
    }

    /** What is counted and what is typed keep the marks they have in every language. */
    #[TestWith(['fr'])]
    #[TestWith(['it'])]
    #[TestWith(['en'])]
    public function test_a_count_of_the_panels_is_no_amount(string $language): void
    {
        $this->assertSame('1,234', $this->inThePanels($language, 'panels.amount(1234, 0)'));
    }

    #[TestWith(['fr', "1\u{A0}234,50\u{A0}€", "|1\u{A0}234|,50|\u{A0}€", "2\u{A0}469,00"])]
    #[TestWith(['it', "1.234,50\u{A0}€", "|1.234|,50|\u{A0}€", '2.469,00'])]
    #[TestWith(['en', '€1,234.50', '€|1,234|.50|', '2,469.00'])]
    #[TestWith(['ar', '€1,234.50', '€|1,234|.50|', '2,469.00'])]
    public function test_the_shop_takes_a_price_apart_and_writes_another(string $language, string $written, string $parts, string $doubled): void
    {
        $told = json_encode($written, JSON_THROW_ON_ERROR);

        $this->assertSame($parts, $this->inTheShop($language, "AMOUNT.exec({$told}).slice(1).join('|')"));
        $this->assertSame($doubled, $this->inTheShop($language, 'written(2469, 2)'));
    }

    private function inThePanels(string $language, string $asked): string
    {
        return $this->answerOf(self::PANELS, $language, "new Function(source)(); const panels = window.auraPanels; process.stdout.write({$asked});");
    }

    /** The writing of the shop is not handed out to other scripts, so what it is made of is read from the script itself. */
    private function inTheShop(string $language, string $asked): string
    {
        return $this->answerOf(self::SHOP, $language, "const made = source.match(/^    const (?:MARKS|FIGURE|AMOUNT|written) = .*\$/gm).join('\\n'); process.stdout.write(new Function('root', made + '; return ' + " . json_encode($asked, JSON_THROW_ON_ERROR) . ')(root));');
    }

    private function answerOf(string $script, string $language, string $program): string
    {
        if ((new Process(['node', '--version']))->run() !== 0) {
            $this->markTestSkipped('node is not installed, so the script cannot be run.');
        }
        $page = new Process(['node', '-e', self::A_PAGE . "\n" . $program, $script, $language]);
        $page->mustRun();

        return $page->getOutput();
    }
}
