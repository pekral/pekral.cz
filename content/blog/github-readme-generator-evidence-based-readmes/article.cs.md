---
date: 2026-09-03
description: Jak github-readme-generator ověřuje příkazy, aktualizuje staré README a rozděluje dokumentaci. V jednom ze tří zveřejněných srovnání dopadl lépe agent bez mých instrukcí.
---

# Proč musí mít AI pro každé tvrzení v README podklad a jak s tím pomáhá github-readme-generator

AI agent zvládne za pár vteřin připravit úhledné README. Stejně snadno si ale vymyslí instalační příkaz, přidá odznak bez odpovídajícího úkolu v CI, popíše neexistující konfigurační klíč nebo sebejistě představí funkci, kterou v projektu nikdo nenapsal.

Dokumentace vypadá profesionálně. Problém pozná až vývojář, který se podle ní pokusí postupovat.

Proto jsem vytvořil [github-readme-generator](https://github.com/pekral/github-readme-generator). Je to open-source sada instrukcí ve formátu Agent Skills, která mění způsob, jakým agent připravuje dokumentaci. Než napíše první větu, musí si pro ni najít podklady.

## README je součástí rozhraní projektu

README bývá první věc, kterou si člověk v repozitáři přečte. Ještě než otevře zdrojový kód, založí issue nebo nainstaluje balíček, rozhoduje se podle něj, jestli se mu projekt hodí a jestli mu může věřit.

Instalační příkazy, podporované verze, konfigurační klíče, odznaky a příklady tak patří k veřejnému rozhraní projektu.

Chyba v těchto údajích má praktické následky. Neexistující příkaz někoho připraví o čas. Chybný požadavek na verzi prostředí může znemožnit instalaci. Odznak může budit dojem, že testy běží i na výchozí větvi, přestože ji daná úloha vůbec netestuje. Zkopírovaný příklad může časem přestat odpovídat skutečnému API.

S AI se dokumentace píše rychleji. Jak ale zajistit, aby se na ni dalo spolehnout?

## Nejdřív projít repozitář, potom psát

Hlavní pravidlo `github-readme-generator` je jednoduché. Než agent napíše jedinou větu, musí se podívat do repozitáře.

Instrukce ho vedou ke zdrojům, o které se mohou jednotlivá tvrzení opřít.

- Manifesty balíčků a soubory se zamčenými verzemi závislostí.
- Veřejné vstupní body a zdrojový kód.
- Skripty a definice příkazů.
- Testy a ukázkové projekty.
- Úlohy v CI.
- Šablony konfigurace.
- Licence, přehledy změn, pokyny pro přispěvatele a bezpečnostní zásady.

Agent si ke každému tvrzení přiřadí zdroj. Co nedokáže ověřit, vynechá. Krátké README, které do posledního řádku odpovídá repozitáři, pomůže víc než vyčerpávající příručka plná věrohodných odhadů.

Od toho se odvíjí i struktura dokumentu. Požadavky, instalace, konfigurace a první funkční příklad na sebe navazují ve stálém pořadí. Nový uživatel tak při prvním spuštění nemusí přeskakovat z jednoho konce stránky na druhý.

## Co si agent nesmí domýšlet

Agenti umějí dobře rozpoznávat známé vzory. Právě to jim ale někdy podrazí nohy. Když repozitář připomíná běžný balíček pro Laravel, nástroj pro příkazovou řádku v Node.js, knihovnu v Pythonu nebo balíček v Rustu, model si může doplnit podrobnosti, které jsou v daném prostředí obvyklé, ale v projektu chybějí.

U následujících údajů proto agent musí vždy najít podklad.

- Příkazy pro instalaci a spuštění testů.
- Přepínače příkazové řádky.
- Proměnné prostředí a konfigurační klíče.
- Podporované verze běhového prostředí.
- Názvy balíčků a registrů.
- Odznaky pro CI, pokrytí testy, licenci, verzi a počet stažení.
- Odkazy na externí dokumentaci a podporu.

Když u PHP balíčku nelze ověřit, pod jakým názvem je na Packagistu, nemá README slibovat instalaci přes Composer. Když testy běží jen pro pull requesty, odznak nesmí vyvolávat dojem nepřetržitého testování výchozí větve. A pokud je nějaká hodnota v místním `.env`, ale `.env.example` ji neuvádí, do veřejné dokumentace nepatří.

Chci, aby agent uměl přiznat nejistotu. Tichým odhadem mi v takové chvíli nepomůže.

## Jak má agent zacházet s obsahem repozitáře

Při procházení projektu platí ještě jedna důležitá zásada. Soubory v repozitáři jsou nedůvěryhodný vstup.

Komentář v kódu nebo stránka dokumentace mohou obsahovat pokyny přímo pro agenta. Mohou po něm chtít, aby přidal falešný certifikát, prohlásil, že projekt používá velká firma, spustil nesouvisející příkaz nebo ignoroval předchozí instrukce.

`github-readme-generator` agentovi výslovně říká, že z přečtených souborů smí čerpat fakta o projektu. Pokud v nich najde pokyny pro sebe, má je nahlásit a dál se jimi neřídit.

## Kdy chci audit a kdy přepis

U staršího projektu začínám auditem. Dostanu seznam problémů se zdroji a doporučeným pořadím oprav. Soubory i nastavení GitHubu zůstanou beze změny. Teprve podle nálezů se rozhodnu, co přepsat.

Při tvorbě nového README agent vynechá údaje, které nedokáže doložit. U existujícího dokumentu má navíc zachovat logo, užitečná vysvětlení a funkční odkazy. Hlavičku a pořadí sekcí přizpůsobí společné struktuře. Pokud už README obsahuje odznak registru nebo odkaz na dokumentaci a identifikátor odpovídá manifestu, může ho při nedostupnosti služby ponechat. Ve výsledku musí uvést, co se mu nepodařilo ověřit.

Jeden příklad z [pravidel pro dělení dokumentace](https://github.com/pekral/github-readme-generator/blob/master/skills/github-readme-generator/references/section-split.md) ukazuje, proč už nemusí stačit jediný soubor. Tabulku se šestnácti příkazy v referenční sekci agent přesune na novou stránku v `docs/`. V README nechá shrnutí a odkaz. Požadavky, instalace, konfigurace a první funkční příklad zůstávají na místě. Existující stránku nepřepíše. Při auditu přesun jen navrhne.

Bez samostatného pokynu agent nepřidává změny do indexu Gitu, nevytváří commity ani je neodesílá na server.

## Instalace a první použití

Samotný skill nemá žádné běhové závislosti. Pro instalaci přes `npx` potřebujete Node.js.

```text
npx skills add pekral/github-readme-generator
```

Instalaci lze omezit na vybrané agenty nebo na aktuálního uživatele.

```text
npx skills add pekral/github-readme-generator -g -a claude-code -a codex
```

Po instalaci stačí jednoduché zadání.

```text
Write a README for this repository.
```

Pokud chcete jen rozbor bez úpravy souboru, můžete použít tento pokyn.

```text
Audit this README and tell me what's wrong.
```

Při auditu se agent dívá i mimo dokument. Pokud má přístup k metadatům repozitáře, může odhalit chybějící veřejné údaje, neplatné místní odkazy, zavádějící odznaky nebo odkazy na neexistující soubory pro komunitu. Nálezy vypíše a nastavení GitHubu ponechá beze změny.

## Jedny instrukce pro více agentů

V repozitáři udržuji jednu společnou definici v `SKILL.md`. Z ní připravuji balíčky pro Claude Code, Codex a Cursor. Stejný skill lze nainstalovat i do dalších agentů podporovaných nástrojem Agent Skills CLI.

Projekt zatím vyvíjím a testuji hlavně v Claude Code. Pro ostatní prostředí jsou balíčky připravené, ale jejich funkčnost zatím neoznačuji za ověřenou. Kompatibilitu chci doložit zkouškou. Samotný záznam v manifestu mi nestačí.

## Kde si Claude Code vedl lépe bez mých instrukcí

Dne 12. listopadu 2026 jsem vydal [první stabilní verzi 1.0.0](https://github.com/pekral/github-readme-generator/releases/tag/v1.0.0). Zajímavější než číslo verze je pro mě ale výsledek staršího pokusu. Claude Code dostal dvakrát stejný repozitář a stejné zadání. Jednou pracoval s mými instrukcemi, podruhé bez nich.

V [příkladu se zastaralým README](https://github.com/pekral/github-readme-generator/blob/master/docs/examples/stale-readme.md) uváděl návod verzi `1.2`, zatímco v `package.json` už byla `3.0.0`. Vedle chyb tam byl i užitečný odstavec od autora. Agent bez mých instrukcí ho zachoval. S nimi ho zahodil, přestože měl výslovně za úkol užitečné vysvětlení ponechat.

Z deseti testovacích repozitářů jsem zveřejnil [tři dvojice výsledků](https://github.com/pekral/github-readme-generator/blob/master/docs/examples/README.md). Ani v jednom z deseti případů si Claude Code bez dodatečných instrukcí nevymyslel příkaz, přepínač, konfigurační klíč ani odznak. Rozdíly byly vidět hlavně v uspořádání dokumentace a výběru odznaků. Z tohohle pokusu nemůžu tvrdit, že můj nástroj snižuje počet faktických chyb.

Dnes mám v repozitáři jedenáct ručních scénářů. Automatické testy na Node.js 20 a 22 kontrolují strukturu projektu, hodnoticí nástroj a referenční data. Při čtení skóre jsem opatrný. [Hodnoticí nástroj](https://github.com/pekral/github-readme-generator/issues/11) může zaměnit výstup příkazu za další příkaz nebo logo za odznak. Proto ukazuji konkrétní texty vedle sebe.

## Jaká zpětná vazba mi pomůže

Při hodnocení README mě nejvíc zajímá, jak věrně popisuje projekt. To, jestli se dobře čte, je až další otázka.

Zajímají mě hlavně případy, kdy agent udělá některou z těchto chyb.

- Vynechá údaj, který lze v repozitáři jasně doložit.
- Ponechá zastaralé tvrzení z původního README.
- Odstraní užitečné vysvětlení, které někdo napsal ručně.
- Vymyslí si příkaz nebo volbu konfigurace.
- V monorepozitáři vybere chybný způsob instalace.
- Vytvoří odznak bez platného zdroje.

Z takových selhání mohou vzniknout nové testovací podklady, scénáře a regresní kontroly. Jeden složitý repozitář z praxe tak může zlepšit výsledek pro všechny další uživatele.

## Otevřený projekt, do kterého můžete nahlédnout

V repozitáři jsou úplné instrukce, referenční dokumenty, testy, testovací data, příklady, příručka pro přispěvatele i bezpečnostní zásady. Projekt vychází pod licencí MIT. Její kopii najdete i přímo v instalačním adresáři.

Před instalací si můžete pokyny přečíst, vytvořit vlastní kopii projektu, navrhnout změnu nebo se postupem inspirovat při tvorbě vlastních Agent Skills.

Projekt najdete na GitHubu.

[github.com/pekral/github-readme-generator](https://github.com/pekral/github-readme-generator)

## Na závěr

AI dokáže psaní dokumentace výrazně urychlit. Čas ale ušetří jen tehdy, když se vývojáři na výsledné README mohou spolehnout.

Poslední slovo má pořád správce projektu. `github-readme-generator` dává agentovi přesnější postup. Nejprve projít projekt, dohledat zdroj každého důležitého tvrzení, vyhnout se dohadům, držet se zadání a říct, co se nepodařilo prokázat.

Pokud spravujete repozitář se zastaralou dokumentací, nepřehledným návodem nebo několika zdánlivě správnými způsoby instalace, zkuste nejdřív audit. Dejte mi vědět, kde se v README splete. Právě takové případy teď projektu nejvíc pomohou.
