<style>
    @page { margin-bottom: 26mm; footer: html_paper; }
    body { font-family: {{ \App\Services\Theme\AuraIdentity::ARABIC_ID }}; font-size: 10.5px; color: #371C4B; }
    table { border-collapse: collapse; }
    .paper-head td { vertical-align: middle; padding: 0 0 12px; border-bottom: 1.5px solid #BCA3CF; }
    .paper-title { font-size: 21px; font-weight: bold; color: #662D91; }
    .paper-mark { font-size: 15px; font-weight: bold; color: #662D91; }
    .paper-quiet { font-size: 10px; color: #705E7E; }
    .paper-answer { background-color: #662D91; color: #F5F3FA; margin-top: 16px; }
    .paper-answer td { padding: 14px 16px; vertical-align: top; }
    .paper-answer .paper-answer-says { padding-bottom: 0; font-size: 11px; }
    .paper-answer-name { font-size: 10px; color: #BCA3CF; }
    .paper-answer-figure { font-size: 17px; font-weight: bold; }
    .paper-answer-alone { font-size: 27px; font-weight: bold; }
    .paper-facts { background-color: #F5F3FA; margin-top: 16px; }
    .paper-facts th, .paper-facts td { padding: 7px 12px; vertical-align: top; }
    .paper-facts th { font-weight: normal; color: #705E7E; }
    .paper-facts td { font-weight: bold; }
    .paper-rows { margin-top: 16px; page-break-inside: avoid; }
    .paper-list { page-break-inside: auto; }
    .paper-rows thead th { background-color: #662D91; color: #F5F3FA; font-weight: bold; padding: 9px 12px; }
    .paper-rows tbody td { padding: 8px 12px; border-bottom: 1px solid #E7DEEE; }
    .paper-rows .paper-currency td { background-color: #F5F3FA; font-weight: bold; color: #662D91; }
    .paper-rows .paper-total td { border-top: 1.5px solid #662D91; border-bottom: none; font-size: 13px; font-weight: bold; color: #662D91; padding-top: 11px; }
</style>
