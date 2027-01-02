---
date: 2027-01-02
description: Šest řádků instrukcí odkazuje na poznámky, které v balíčku chybí. Vyzkoušejte si, proč ani úspěšná kontrola nestačí ke schválení vydání.
---

# Jak Skill Checker odhalil chybějící soubor před vydáním balíčku

Před vydáním balíčku má AI agent přečíst poznámky k nové verzi. V přehledu změn vypadá odkaz v pořádku. Co když ale někdo zapomněl poznámky přibalit?

Pro tenhle pokus připravil AI asistent šest řádků instrukcí a záměrně vynechal jediný soubor, na který odkazují. Chtěl jsem, aby tým mohl kontrolu opakovat při každé změně. Skill Checker ověří cestu přímo na disku. Kvůli tomu nemusím volat jazykový model ani vydávat balíček.

## Jeden odkaz a dvě kontroly

Do proměnné PATH přidejte adresář s nástrojem [Skill Checker 0.1.0](https://github.com/agentic-vibes/skill-checker/releases/tag/0.1.0). V prázdném dočasném adresáři spusťte následující příkazy. První kontrola záměrně skončí chybou. Pokud se shell zastaví, spusťte poslední dva příkazy zvlášť.

```bash
mkdir -p skills/demo
cat > skills/demo/SKILL.md <<'EOF'
---
name: demo
description: Check the release notes before publishing a package.
---
# Demo
Read [notes](notes.md).
EOF
skill-checker check skills/
echo 'Check version.' > skills/demo/notes.md
skill-checker check skills/
```

Při prvním běhu našel nástroj na řádku 6 v `skills/demo/SKILL.md` chybu `REF_MISSING`. Vypsal `Missing local resource. demo/notes.md`. Po doplnění souboru klesl počet chyb z jedné na nulu. Tohle je celý druhý výstup.

```json
{"complete":true,"summary":{"skills":1,"errors":0,"warnings":0,"info":0,"suppressed":0}}
```

## Schválili byste vydání?

Otevřete soubor, díky kterému kontrola prošla. Stojí v něm jen „Check version.“ Člověk při revizi musí ještě porovnat verzi se značkou vydání a posoudit, jestli se čtenář z poznámek dozví, co se změnilo. Kontrolou cesty projde i soubor s provizorním textem.

Týmu, který sdílí dovednosti mezi projekty, bych doporučil kontrolovat v CI přímo obsah sestaveného balíčku. Za obsah poznámek by měl odpovídat konkrétní člověk. Pokus pokrývá jeden relativní odkaz v umělém příkladu. Neříká nic o tom, jak často agent pokyny dodrží.

Podívejte se na [README a licenci MIT](https://github.com/agentic-vibes/skill-checker/tree/0.1.0), [implementaci kontroly](https://github.com/agentic-vibes/skill-checker/pull/2) a [další příklady ze Skill Checkeru](/cs/blog/skill-checker-static-analysis-agent-skills). Pokud vybíráte kontroly pro svůj tým, projděte si [můj postup](/cs/skills) nebo [mi napište](#contact).
