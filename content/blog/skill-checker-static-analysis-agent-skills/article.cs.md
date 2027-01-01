---
date: 2026-12-30
description: Skill Checker 0.1.0 kontroluje instrukce pro AI agenty lokálně i v CI, bez připojení k síti a se stejným výsledkem pro stejné vstupy. Ukážu, jak funguje, co odhalí a kde má své hranice.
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

Příklad pochází z [podkladů pro regresní testy](https://github.com/agentic-vibes/skill-checker/tree/0.1.0/testdata/regressions/composition-patterns). Najdete tam chybnou i opravenou variantu. Přesně takový test chci do projektu přidat při každém novém nálezu. Má být dost malý, aby se dal rychle pochopit, a dost konkrétní, aby zachytil návrat stejné chyby.

## Jak spustit Skill Checker lokálně

Součástí [vydání 0.1.0](https://github.com/agentic-vibes/skill-checker/releases/tag/0.1.0) jsou instalační skript a předem sestavené archivy. Z příloh vydání si uložte `install-skill-checker.sh` do kořenového adresáře projektu. Před spuštěním si skript přečtěte. Instalátor ověří kontrolní součet archivu a verzi spustitelného souboru.

V projektu s adresářem `skills/` stačí pro první kontrolu tyto příkazy.

```sh
sh install-skill-checker.sh
./.tools/skill-checker --version
./.tools/skill-checker check skills/
```

Po instalaci už pro kontrolu nepotřebujete přístup k síti. Samostatný konfigurační soubor je volitelný. Ve výchozím nastavení kontrola selže při nálezu chyby.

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

V [dokumentaci k verzi 0.1.0](https://github.com/agentic-vibes/skill-checker/blob/0.1.0/README.md) najdete dostupná nastavení i postup, jak nález prověřit, než začnete upravovat instrukce.

## Co statická analýza nedokáže prokázat

I ve správně strukturovaném souboru mohou být pokyny neurčité. Agent je může pochopit jinak, zvolit nevhodný postup nebo napsat chybný kód. Skill Checker nedokáže zaručit, že se agent zachová správně nebo že navržená změna bude bezpečná.

Statickou analýzu proto beru jako jednu součást péče o kvalitu. Pořád potřebujeme testy chování, bezpečnostní revize i lidskou kontrolu kódu. Síla statických kontrol je v tom, že úzkou skupinu problémů dokážou posuzovat pokaždé stejně, bez spotřeby tokenů a opakované ruční práce.

## Kam chci pokračovat

V Agentic Vibes chci přenášet osvědčené postupy z vývoje softwaru do tvorby a údržby AI agentů. Začínám u kontrol, které jsou opakovatelné a snadno pochopitelné. Tam, kde výsledek závisí na chování agenta, chci využít další způsoby testování.

Pokud si udržujete vlastní Agent Skills, zkuste na nich Skill Checker spustit. Přehlédnutá chyba i podezřelý nález se mohou stát užitečným regresním testem.

Zdrojový kód najdete pod licencí MIT na [github.com/agentic-vibes/skill-checker](https://github.com/agentic-vibes/skill-checker).
