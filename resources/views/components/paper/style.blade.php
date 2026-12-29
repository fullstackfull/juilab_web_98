<style>
    @page { margin-bottom: 26mm; footer: html_paper; }
    body { font-family: {{ \App\Services\Theme\AuraIdentity::ARABIC_ID }}; font-size: 10.5px; color: #3B1C43; }
    table { border-collapse: collapse; }
    .paper-head td { vertical-align: middle; padding: 0 0 12px; border-bottom: 1.5px solid #CB9BE2; }
    .paper-title { font-size: 21px; font-weight: bold; color: #441C52; }
    .paper-mark { font-size: 15px; font-weight: bold; color: #441C52; }
    .paper-quiet { font-size: 10px; color: #6F5F7E; }
    .paper-answer { background-color: #441C52; color: #F7F7FA; margin-top: 16px; }
    .paper-answer td { padding: 14px 16px; vertical-align: top; }
    .paper-answer .paper-answer-says { padding-bottom: 0; font-size: 11px; }
    .paper-answer-name { font-size: 10px; color: #CB9BE2; }
    .paper-answer-figure { font-size: 17px; font-weight: bold; }
    .paper-answer-alone { font-size: 27px; font-weight: bold; }
    .paper-facts { background-color: #F7F7FA; margin-top: 16px; }
    .paper-facts th, .paper-facts td { padding: 7px 12px; vertical-align: top; }
    .paper-facts th { font-weight: normal; color: #6F5F7E; }
    .paper-facts td { font-weight: bold; }
    .paper-rows { margin-top: 16px; page-break-inside: avoid; }
    .paper-list { page-break-inside: auto; }
    .paper-rows thead th { background-color: #441C52; color: #F7F7FA; font-weight: bold; padding: 9px 12px; }
    .paper-rows tbody td { padding: 8px 12px; border-bottom: 1px solid #E2E0E7; }
    .paper-rows .paper-currency td { background-color: #F7F7FA; font-weight: bold; color: #441C52; }
    .paper-rows .paper-total td { border-top: 1.5px solid #441C52; border-bottom: none; font-size: 13px; font-weight: bold; color: #441C52; padding-top: 11px; }
</style>
