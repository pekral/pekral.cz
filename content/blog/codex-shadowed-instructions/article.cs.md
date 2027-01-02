---
date: 2027-01-02
description: AI Instruction Checker ukáže, proč po přidání druhého souboru převezme profil Codexu z původních 24 bajtů instrukcí nulu.
---

# Proč může Codex přeskočit celý soubor AGENTS.md

Tým upraví pokyny k vydání nové verze v `AGENTS.md`. Kolega přidá do stejného adresáře vlastní pokyny v souboru `AGENTS.override.md`. Při revizi vidíte oba soubory. Se kterým z nich Codex začne pracovat?

AI asistent připravil pro tento pokus dva krátké soubory. Každý má včetně konce řádku přesně 24 bajtů. Podle celkové velikosti pokynů tedy změnu nepoznáte. Potřebujete porovnat cesty a počet bajtů, které se z jednotlivých souborů načtou.

## Přidejte jeden soubor a porovnejte oba výpisy

Spusťte [AI Instruction Checker 0.2.0](https://github.com/agentic-vibes/ai-instruction-checker/releases/tag/0.2.0) v prázdném dočasném adresáři. Příkaz musí být dostupný přes PATH. Nástroj simuluje výběr souborů přímo na disku. Žádného AI agenta přitom nespouští.

```bash
echo 'Read [notes](notes.md).' > AGENTS.md
ai-instruction-checker check . --profile all --format json
echo 'Read the release notes.' > AGENTS.override.md
ai-instruction-checker check . --profile all --format json
```

V prvním výpisu oba profily označily `AGENTS.md` jako `initial` a převzaly všech 24 bajtů. Seznam nálezů byl prázdný. Po přidání druhého souboru se objevilo varování `CODEX_SHADOWED`. Z druhého výpisu jsem vybral tyto údaje v původním pořadí.

```text
profile      path                status     included
codex        AGENTS.override.md  initial    24
codex        AGENTS.md           shadowed   0
claude-code  AGENTS.md           initial    24
```

## Co ověřit, než začnete přepisovat pokyny

Profil Codexu vybral jen nový soubor. Profil Claude Code dál počítal s původním. Při ruční revizi stačí porovnat obě věty. V nové verzi chybí odkaz na poznámky týmu. Pokud je povinný, spojte pokyny do jednoho souboru a kontrolu zopakujte. Pokud jde o záměrnou výjimku, zaznamenejte, kdo ji potřebuje.

Když se agent chová u každého vývojáře jinak, začal bych výběrem souborů. Tým se tak může vyhnout úpravám textu, který se k agentovi vůbec nedostane. Statická kontrola má ale své hranice. Pokus používá profily Codex 0.180.0-alpha.5.1 a Claude Code 2.1.352. Neověřuje nastavení běžícího agenta ani to, zda pokyny dodrží. I odkaz v původním souboru vede na chybějící dokument. [Ověření místních odkazů je samostatný krok](/cs/blog/skill-checker-missing-reference).

K dispozici je [README s licencí MIT](https://github.com/agentic-vibes/ai-instruction-checker/tree/0.2.0) a [pull request k vydání](https://github.com/agentic-vibes/ai-instruction-checker/pull/9). Podívejte se, [jak hledám příčiny chyb](/cs/skills), nebo [mi napište, co váš agent přeskočil](#contact).
