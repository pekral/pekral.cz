---
date: 2026-03-09
description: Jak v Cursoru používám Claude, Codex a vlastní instrukce k automatizaci code review, testování a refaktoringu a proč díky tomu zvládnu zhruba o polovinu víc práce.
---

# Jak mi AI v editoru Cursor zvýšila produktivitu o 50 %

Skoro každý měsíc se objeví nový nástroj, který má vývojářům urychlit psaní kódu, usnadnit analýzu projektu nebo převzít rutinu, kterou jsme ještě nedávno dělali ručně. Na výběr máme Copilot, Claude, Codex i ChatGPT. Mně každodenní práci s kódem nejvíc změnil editor Cursor.

Po několika měsících každodenního používání odhaduji, že zvládnu zhruba o polovinu víc práce. Framework, počítač i technologie mám pořád stejné. Změnilo se hlavně to, jak o práci s kódem přemýšlím a jak využívám AI přímo ve vývojovém prostředí.

## Co je Cursor

Cursor je vývojové prostředí postavené na Visual Studio Code. AI je v něm zapojená přímo do práce na projektu. Kromě chatu a generování kódu umí projekt prozkoumat, navrhnout změny a spolupracovat se mnou na řešení konkrétního problému.

Dokáže například analyzovat celý projekt, refaktorovat kód, vygenerovat testy, udělat code review, navrhnout architekturu nebo připravit pull request. Při tom všem má k dispozici souvislosti napříč projektem. Právě v tom vidím zásadní rozdíl oproti nástrojům, které pracují jen s jedním souborem nebo úryvkem kódu.

## Jak doopravdy vypadá den vývojáře

Vedle psaní nových funkcí trávím velkou část dne prací, která je méně vidět, ale pro kvalitu a stabilitu aplikace je zásadní. Procházím změny kolegů, hledám příčiny chyb, refaktoruji starší části systému, doplňuji testy, ověřuji opravy a připravuji pull requesty. Tohle se opakuje skoro každý den.

Bez téhle péče se projekt dlouhodobě neobejde. Zabere ale dost času a jednotlivé úkoly se často podobají. Právě tady mi Cursor dokáže velkou část práce výrazně urychlit.

## Nejčastěji používám Auto Mode

Jedna z funkcí, po které v Cursoru sahám nejčastěji, je Auto Mode. V jednom sledu nechám AI rozebrat problém, navrhnout řešení, upravit kód, vytvořit testy a připravit commit. Odpovědnost za výsledek mám pořád já. AI mi pomáhá urychlit jednotlivé části práce.

Za předplatné Cursoru platím kolem šedesáti dolarů měsíčně. Vzhledem k tomu, kolik času ušetřím a kolik práce díky němu zvládnu, mi to dává smysl.

## Claude, Codex a další modely

Cursor podporuje několik modelů včetně Claude a Codexu. Ty pokročilejší se hodí zejména na složitější analýzu kódu a rozsáhlejší refaktoring.

V předplatném je určitý objem kreditů pro prémiové modely. Při intenzivní práci se dají vyčerpat docela rychle. Pro tyhle případy mám připravené vlastní API tokeny, přes které může Cursor služby dál používat.

Běžné úpravy tak můžu nechat na základním modelu a pro náročnou analýzu nebo refaktoring sáhnout po Claude nebo Codexu. Podle úkolu si hlídám rychlost i cenu.

## Vlastní pravidla a postupy v Cursoru

Časem jsem zjistil, že největší přínos má pro mě kombinace modelu, pravidel a takzvaných skills. V nich mám popsané konkrétní pracovní postupy.

Začal jsem si proto psát vlastní pravidla a postupy pro code review, generování testů, optimalizaci SQL, bezpečnostní audity i vytváření pull requestů.

Pravidla jsem zveřejnil na GitHubu.

[https://github.com/pekral/cursor-rules](https://github.com/pekral/cursor-rules)

Co bych jinak musel AI pokaždé znovu vysvětlovat, popíšu jednou a používám napříč projekty.

## Příklad z praxe

Typickým příkladem je přepis testu z PHPUnit do syntaxe Pest. Když jsou takových testů desítky, ručně nad tím člověk stráví dost času.

Mně stačí krátké zadání.

```
@.cursor/skills/rewrite-tests-pest SubscriberDataVokativesTest::class
```

Cursor si test projde, přepíše ho do syntaxe Pest, upraví strukturu a zachová původní logiku. Já výsledek zkontroluji, případně doladím. Když změna nedává smysl, zahodím ji.

V tu chvíli se pro mě z experimentu s AI stal běžný pracovní nástroj.

## Automatizované code review a pull requesty

Cursor používám i při přípravě pull requestů. AI obvykle nejdřív projde změny, pak spustí kontroly podle mých pravidel a nakonec připraví návrh pull requestu.

Pull request vznikne, jen když projdou testy i kontroly kvality kódu a jsou splněná všechna další pravidla. Jakmile některá podmínka nevyjde, vytváření se zastaví.

AI mi tak pomáhá hlídat, aby změny v celém projektu splňovaly stejné nároky na kvalitu.

## Co se v mé práci změnilo

Po několika měsících vidím největší přínos v tom, že dělám mnohem méně rutinní práce, rychleji refaktoruji, mám lepší pokrytí testy a účinněji kontroluji změny.

Zbývá mi víc času na architekturu a problémy, které se týkají celého systému. Právě tam můžu projektu nejvíc prospět.

## AI jako dobrý sluha

Pořád platí jedno důležité pravidlo. Směr určuje vývojář. Když nerozumí architektuře systému nebo mu unikají souvislosti v aplikaci, AI ho nezachrání.

Když ale ví, co dělá, může s její pomocí zvládnout násobně víc práce a soustředit se na to, na čem při vývoji opravdu záleží.

## Na závěr

Cursor se stal mým hlavním nástrojem pro vývoj softwaru. Často ho přirovnávám k exoskeletu pro vývojáře. Práci pořád děláte sami, jen jí s menší námahou zvládnete mnohem víc.

Pokud vás zajímá, jak při vývoji používám Cursor a AI, podívejte se do mého repozitáře s pravidly.

[https://github.com/pekral/cursor-rules](https://github.com/pekral/cursor-rules)

Možná zjistíte, že i vy už některé věci nemusíte dělat ručně.
