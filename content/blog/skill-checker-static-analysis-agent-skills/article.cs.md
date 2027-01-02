---
date: 2026-12-30
description: Jak v Agent Skills odhalím chybný název, dohledám příčinu a ověřím opravu. Ukazuji i rozdíl mezi offline kontrolou, aktualizací nástroje a verzí v CI.
---

# Skill Checker přináší statickou analýzu do Agent Skills

V PHP projektech bych se při hledání chyb nechtěl spoléhat jen na code review. PHPStan, testy a další kontroly v CI mi dávají opakovatelnou zpětnou vazbu ještě předtím, než se změna dostane do hlavní větve. Když jsem začal častěji pracovat s instrukcemi pro AI agenty, chtěl jsem stejný princip použít i na ně.

V rámci Agentic Vibes jsem 26. prosince vydal první stabilní verzi nástroje [Skill Checker](https://github.com/agentic-vibes/skill-checker/releases/tag/0.1.0). Je to open-source nástroj pro příkazovou řádku, který kontroluje Agent Skills bez volání AI modelu.

## Proč si instrukce pro agenty zaslouží vlastní kontroly

Skill je sada instrukcí, které agentovi říkají, jak má přistoupit ke konkrétnímu úkolu. V souboru `SKILL.md` jsou metadata a samotné pokyny. Mohou v něm být i odkazy na další soubory nebo skripty.

I dobře napsaný postup může obsahovat nefunkční odkaz nebo nesrovnalost v metadatech. Když při revizi přemýšlím nad tím, jestli pokyny dávají smysl, drobnou chybu ve struktuře snadno přehlédnu. Čím víc takových postupů v projektu je, tím hůř se po každé změně ručně kontrolují všechny podrobnosti.

Skill Checker ověřuje metadata, prochází místní odkazy a upozorňuje na možné problémy ve skriptech i pokynech. Pracuje offline a kontrolované skripty nespouští. Hodí se tak jako další kontrola při vývoji, včetně projektů v PHP a Laravelu.

Podobný princip jsem popsal v článku o [github-readme-generator](/blog/github-readme-generator-evidence-based-readmes). Práci agenta se snáz důvěřuje, když se dají důležitá tvrzení ověřit přímo v repozitáři.

## Malá chyba na konkrétním příkladu

Představte si, že v adresáři `skills/composition-patterns/` máte skill s těmito metadaty.

```yaml
---
name: web-composition-patterns
description: Review a component composition change.
---
```

Název v metadatech se liší od názvu adresáře. Když se při čtení soustředíte na instrukce pod metadaty, rozdíl snadno přehlédnete. Pokud je název adresáře správný, stačí malá oprava.

```yaml
---
name: composition-patterns
description: Review a component composition change.
---
```

Obě varianty jsem vyzkoušel na [regresním příkladu z repozitáře](https://github.com/agentic-vibes/skill-checker/tree/0.1.0/testdata/regressions/composition-patterns). V obou případech jsem soubor uložil jako `skills/composition-patterns/SKILL.md`. S původním názvem kontrola skončila kódem `1`. Pravidlo `SPEC_NAME` ukázalo na druhý řádek, sedmý sloupec. Po opravě názvu prošel stejný soubor bez chyby a příkaz vrátil `0`.

## Jak spustit Skill Checker lokálně

Součástí [vydání 0.1.0](https://github.com/agentic-vibes/skill-checker/releases/tag/0.1.0) jsou instalační skript a předem sestavené archivy. Z příloh vydání si uložte `install-skill-checker.sh` do kořenového adresáře projektu. Před spuštěním si skript přečtěte. Instalátor ověří kontrolní součet archivu a verzi spustitelného souboru.

V projektu s adresářem `skills/` stačí pro první kontrolu tyto příkazy.

```sh
sh install-skill-checker.sh
./.tools/skill-checker --version
./.tools/skill-checker check skills/
```

Nejdřív se ve výstupu podívám na `complete`. Když je kontrola úplná a najde chybu, vezmu z výsledku její identifikátor (`fingerprint`). U mého příkladu začínal na `24be0cdb`. Pro vlastní soubor použijte hodnotu ze svého běhu.

```sh
./.tools/skill-checker explain 24be0cdb skills/
./.tools/skill-checker graph --format mermaid skills/
```

`explain` zopakuje kontrolu, proto mu předávám stejné cesty a volby. Tady mi ukázal skutečný název i očekávanou shodu s adresářem. Když měním sdílený soubor, přes `graph` si nechám vykreslit vazby mezi soubory a zjistím, kterých postupů se změna týká.

Výchozí profil `standard` selže při chybě. Bez konfigurace určuje každý zadaný adresář hranici kontroly. Projektová pravidla načtu výslovně přes `--config skill-checker.yaml`. Hranicí je pak adresář s tímto souborem.

## Zapojení do CI

Lokální kontrola pomůže, jen když ji člověk nezapomene spustit. V CI bych po instalaci konkrétní verze zvolil výstup pro GitHub a výslovně nastavil, od jaké závažnosti má kontrola selhat.

```sh
./.tools/skill-checker check --fail-on warning --format github skills/
```

Příkaz vytvoří anotace pro GitHub. Podle návratového kódu poznáte, jak kontrola dopadla.

- `0` znamená, že kontrola prošla.
- `1` znamená, že některý nález dosáhl nastavené hranice závažnosti.
- `2` znamená, že kontrola selhala nebo zůstala nedokončená.

Na třetím případu záleží. Pokud nástroj nedokázal dočíst vstupy, nemůže potvrdit, že jsou v pořádku. V CI musíme odlišit nedokončenou kontrolu od úspěšné kontroly bez nálezů. Pokud další postup vyžaduje úspěšnou kontrolu, musí ho zastavit jak závažný nález, tak nedokončený běh.

## Jak aktualizuji nástroj a co nechávám v CI

Samotná kontrola funguje offline. V [aktuální vývojové větvi](https://github.com/agentic-vibes/skill-checker/commit/dac00df7c29fb206e51df5b19a666652de6afa29) přibyly dva příkazy, které se výslovně připojují ke GitHubu. V balíčku `0.1.0` ještě nejsou. Podporu poznáte podle `update` ve výpisu `--help`.

```sh
./.tools/skill-checker update --check
./.tools/skill-checker update
```

První příkaz zjistí dostupnost nové stabilní verze a soubory nechá beze změny. Druhý při dostupné novější verzi stáhne balíček pro danou platformu, ověří SHA-256 a nahradí místní program. Nová verze se použije při příštím spuštění.

V týmu ukládám zkontrolovaný instalační skript do repozitáře. Až vyjde nová verze, projdu její skript, vyměním ho v projektu a spustím `sh install-skill-checker.sh --replace`. Takhle přejdu i ze starší verze bez `update`. Samotná místní aktualizace verzi v CI nezmění.

## Co statická analýza nedokáže prokázat

I ve správně strukturovaném souboru mohou být pokyny neurčité. Agent je může pochopit jinak, zvolit nevhodný postup nebo napsat chybný kód. Skill Checker nedokáže zaručit, že se agent zachová správně nebo že navržená změna bude bezpečná.

Statickou analýzu proto beru jako jednu součást péče o kvalitu. Pořád potřebujeme testy chování, bezpečnostní revize i lidskou kontrolu kódu. Síla statických kontrol je v tom, že úzkou skupinu problémů dokážou posuzovat pokaždé stejně, bez spotřeby tokenů a opakované ruční práce.

## Kam chci pokračovat

V Agentic Vibes chci přenášet osvědčené postupy z vývoje softwaru do tvorby a údržby AI agentů. Začínám u kontrol, které jsou opakovatelné a snadno pochopitelné. Tam, kde výsledek závisí na chování agenta, chci využít další způsoby testování.

Pokud si udržujete vlastní Agent Skills, zkuste na nich Skill Checker spustit. Přehlédnutá chyba i podezřelý nález se mohou stát užitečným regresním testem.

Zdrojový kód najdete pod licencí MIT na [github.com/agentic-vibes/skill-checker](https://github.com/agentic-vibes/skill-checker).

Na dvou krátkých příkladech si můžete vyzkoušet, [jak najít chybějící soubor v návodu](/cs/blog/skill-checker-missing-reference) a [proč Codex přeskočí celý soubor AGENTS.md](/cs/blog/codex-shadowed-instructions).
