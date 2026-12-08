<?php

$lines = file(__DIR__.'/../resources/js/Pages/Master/Index.vue');
foreach ($lines as $i => $l) {
    if (stripos($l, 'TAB ') !== false || stripos($l, 'activeTab ===') !== false || stripos($l, 'MODAL') !== false) {
        echo ($i + 1).': '.trim($l)."\n";
    }
}
