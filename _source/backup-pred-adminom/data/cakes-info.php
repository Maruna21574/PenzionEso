<?php
/**
 * Orientačné údaje o zákuskoch PODĽA BEŽNEJ RECEPTÚRY – nie sú to údaje našej cukrárne.
 * Skutočné zloženie a alergény potvrdí cukrárka v administrácii (sekcia Zákusky).
 * názov => [chuť, zloženie, alergény]
 */
$zaklad = ['lepok', 'vajcia', 'mlieko', 'orechy'];
return [
    'Čokoládová roláda'          => ['Vláčna, čokoládová, s jemným maslovým krémom.', 'piškót (vajcia, cukor, pšeničná múka, kakao), maslový krém, čokoláda', array_merge($zaklad, ['soja'])],
    'Francúzska kocka'           => ['Jemná a krémová, s vanilkovou príchuťou.', 'piškót, vanilkový krém (mlieko, vajcia, maslo, cukor), pšeničná múka', $zaklad],
    'Guľka čokoládová'           => ['Výrazne kakaová, mäkká, s nádychom rumu.', 'piškótové drobky, kakao, maslo, cukor, čokoláda, rumová aróma, posyp', array_merge($zaklad, ['arasidy', 'soja', 'siricitany'])],
    'Haboš'                      => ['Ľahký, sladký, s nadýchanou penou.', 'lístkové alebo linecké cesto, snehová pena z bielkov, cukor, maslo', $zaklad],
    'Jahodová svieženka'         => ['Svieža, ovocná, ľahko krémová.', 'piškót, smotanový alebo tvarohový krém, jahody, želé, cukor', $zaklad],
    'Karamelový veterník'        => ['Jemné odpaľované cesto s karamelovým krémom a polevou.', 'odpaľované cesto (vajcia, maslo, pšeničná múka), karamelový krém, šľahačka, karamelová poleva', array_merge($zaklad, ['soja'])],
    'Kávové zrno'                => ['Chrumkavé pečivo s kávovou a kakaovou chuťou.', 'pšeničná múka, maslo, cukor, káva, kakao, krémová plnka, čokoláda', array_merge($zaklad, ['soja'])],
    'Kokosový trojhran'          => ['Sladký, kokosový, s čokoládovou polevou.', 'piškót, kokos, maslový krém, cukor, čokoládová poleva', array_merge($zaklad, ['soja', 'siricitany'])],
    'Laskonka'                   => ['Krehký sneh s orechmi a maslovým krémom.', 'bielky, cukor, mleté orechy, maslový krém', ['vajcia', 'mlieko', 'orechy', 'arasidy', 'lepok']],
    'Linecké pečivo'             => ['Krehké, maslové, spojené džemom.', 'pšeničná múka, maslo, cukor, vajcia, džem', array_merge($zaklad, ['siricitany'])],
    'Malinová kocka / rez'       => ['Sviežo kyslastá malina s jemným krémom.', 'piškót, smotanový krém, maliny, malinové želé, cukor', $zaklad],
    'Mandarinkový trasený koláč' => ['Vláčny, šťavnatý, s mandarínkami.', 'pšeničná múka, vajcia, cukor, olej alebo maslo, mlieko, mandarínky', $zaklad],
    'Medový krémeš'              => ['Medové pláty s jemným krémom.', 'medové pláty (pšeničná múka, med, vajcia, maslo), krém z mlieka a masla', $zaklad],
    'Oblíž prst'                 => ['Sýtejší krémový rez s čokoládou.', 'piškót alebo cesto, krém (maslo, mlieko, vajcia, cukor), čokoládová poleva', array_merge($zaklad, ['arasidy', 'soja'])],
    'Parížske rožky'             => ['Orechové rožky s parížskym čokoládovým krémom.', 'bielky, cukor, orechy, parížsky krém zo smotany a čokolády, čokoládová poleva', ['vajcia', 'mlieko', 'orechy', 'arasidy', 'soja', 'lepok']],
    'Parížska kocka'             => ['Plná čokoládová chuť a ľahký parížsky krém.', 'kakaový piškót, parížska šľahačka (smotana, čokoláda), čokoládová poleva', array_merge($zaklad, ['soja'])],
    'Punčové rezy'               => ['Vláčne, s punčovou arómou a ružovou polevou.', 'piškót, punčový sirup s rumovou arómou, džem, cukrová poleva', array_merge($zaklad, ['siricitany'])],
    'Špic likérový'              => ['Čokoládový špic s krémom a likérom. Obsahuje alkohol.', 'linecké cesto, likérový krém, maslo, čokoládová poleva, likér', array_merge($zaklad, ['soja', 'siricitany'])],
    'Torta čoko-rez (sacher)'    => ['Hutný čokoládový piškót s marhuľovým džemom.', 'čokoládový piškót (vajcia, maslo, pšeničná múka, čokoláda), marhuľový džem, čokoládová poleva', array_merge($zaklad, ['soja', 'siricitany'])],
    'Torta punčová rez'          => ['Punčová, sladká a šťavnatá.', 'piškót, punčový sirup, džem, ružová cukrová poleva', array_merge($zaklad, ['siricitany'])],
    'Torta havana rez'           => ['Orechovo-čokoládová s jemným krémom.', 'piškót s orechmi, čokoládový krém, maslo, čokoládová poleva', array_merge($zaklad, ['arasidy', 'soja'])],
    'Trenčianky'                 => ['Krehké zlepované pečivo s krémom.', 'pšeničná múka, maslo, cukor, vajcia, orechy, krémová plnka, čokoláda', array_merge($zaklad, ['arasidy', 'soja'])],
    'Vanilkový rožok'            => ['Krehký, orechovo-maslový, obalený vo vanilkovom cukre.', 'pšeničná múka, maslo, mleté orechy, vanilkový cukor', ['lepok', 'mlieko', 'orechy', 'vajcia']],
    'Venček vaječný'             => ['Odpaľovaný venček s vaječným krémom.', 'odpaľované cesto (vajcia, maslo, pšeničná múka), vaječný krém, mlieko, poleva', $zaklad],
    'Guľka zemiak'               => ['Mäkká kakaová hmota v tvare zemiaka.', 'piškótové drobky, maslo, kakao, cukor, rumová aróma, marcipán alebo kakaový obal', array_merge($zaklad, ['arasidy', 'soja', 'siricitany'])],
];
